<?php
declare(strict_types=1);

const CFS_CONSENT_VERSION = 'cfs-inquiry-v1';
const CFS_RATE_WINDOW_SECONDS = 3600;
const CFS_RATE_LIMIT = 5;
const CFS_INQUIRY_NOTIFY_TO = 'support@chipfoundryservices.com';

function cfs_inquiry_fields(): array {
    return [
        'name', 'business_email', 'company', 'role', 'segment',
        'problem_category', 'problem_summary', 'timeline', 'engagement_range',
        'consent',
    ];
}

function cfs_allowed_values(): array {
    return [
        'segment' => ['fabless-startup', 'equipment-supplier', 'fab-process', 'ai-chip', 'investor', 'industrial'],
        'problem_category' => ['architecture', 'process', 'manufacturing', 'simulation', 'supplier', 'diligence', 'infrastructure'],
        'timeline' => ['exploring', 'over-90-days', '31-90-days', '30-days'],
        'engagement_range' => ['not-set', 'under-7500', '10000-30000', '25000-plus'],
    ];
}

function cfs_clean_scalar(mixed $value): string {
    return is_string($value) ? trim($value) : '';
}

function cfs_validate_inquiry(array $input): array {
    $errors = [];
    $data = [];
    $limits = [
        'name' => 100, 'business_email' => 160, 'company' => 160, 'role' => 120,
        'problem_summary' => 1200,
    ];
    foreach (cfs_inquiry_fields() as $field) {
        $data[$field] = $field === 'consent' ? (($input[$field] ?? '') === '1') : cfs_clean_scalar($input[$field] ?? null);
    }
    foreach ($limits as $field => $max) {
        if ($data[$field] === '' || strlen($data[$field]) > $max) {
            $errors[$field] = "Enter a value no longer than {$max} characters.";
        }
    }
    if (!filter_var($data['business_email'], FILTER_VALIDATE_EMAIL)) {
        $errors['business_email'] = 'Enter a valid business email.';
    }
    foreach (cfs_allowed_values() as $field => $allowed) {
        if (!in_array($data[$field], $allowed, true)) {
            $errors[$field] = 'Choose a listed option.';
        }
    }
    if (!$data['consent']) {
        $errors['consent'] = 'Consent is required.';
    }
    if (preg_match('/\b(confidential|proprietary|trade[- ]secret|netlist|schematic|gds|process recipe|credential|api key|password|export[- ]controlled|itar|ear)\b/i', $data['problem_summary'])) {
        $errors['problem_summary'] = 'Do not include confidential, proprietary, export-controlled or personally sensitive information. Submit a high-level summary only.';
    }
    return ['data' => $data, 'errors' => $errors];
}

function cfs_csrf_valid(string $expected, string $provided): bool {
    return $expected !== '' && $provided !== '' && hash_equals($expected, $provided);
}

function cfs_duplicate_key(array $data): string {
    return hash('sha256', strtolower($data['business_email']) . '|' . strtolower($data['company']) . '|' . hash('sha256', $data['problem_summary']));
}

/**
 * Open an authenticated PostgreSQL database connection via PDO pgsql.
 * Configuration is strictly server-side through environment variables or
 * fixed system parameters -- never derived from caller/client input.
 */
function cfs_open_inquiry_pg(
    ?string $overrideHost = null,
    ?int $overridePort = null,
    ?string $overrideDb = null,
    ?string $overrideUser = null,
    ?string $overridePass = null
): PDO {
    $host = $overrideHost ?? (getenv('CFS_INQUIRY_PG_HOST') ?: '127.0.0.1');
    $port = $overridePort ?? (int)(getenv('CFS_INQUIRY_PG_PORT') ?: 5432);
    $dbname = $overrideDb ?? (getenv('CFS_INQUIRY_PG_DB') ?: 'cfs_inquiries');
    $user = $overrideUser ?? (getenv('CFS_INQUIRY_PG_USER') ?: 'cfs_inquiry_app');
    $password = $overridePass ?? (getenv('CFS_INQUIRY_PG_PASSWORD') ?: '');

    if ($password === '') {
        throw new RuntimeException('Inquiry database credentials are not configured.');
    }

    // Reject non-loopback / non-private hosts to enforce tunnel architecture
    if ($host !== '127.0.0.1' && $host !== 'localhost' && !str_starts_with($host, '172.26.')) {
        throw new RuntimeException('Inquiry database host must be local loopback or private network.');
    }

    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;', $host, $port, $dbname);
    return new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 3,
    ]);
}

/**
 * Backwards-compatible alias for cfs_open_inquiry_pg().
 */
function cfs_open_inquiry_db(mixed ...$args): PDO {
    return cfs_open_inquiry_pg();
}

/**
 * Atomic check-and-increment rate limiting using PostgreSQL upsert.
 * A single INSERT ... ON CONFLICT DO UPDATE ... RETURNING statement
 * guarantees atomicity under high concurrency with zero race conditions.
 */
function cfs_rate_allowed(PDO $db, string $bucket, int $now): bool {
    $start = $now - ($now % CFS_RATE_WINDOW_SECONDS);
    $sql = 'INSERT INTO rate_limits (bucket_key, window_start, request_count, updated_at)
            VALUES (:bucket, :start, 1, NOW())
            ON CONFLICT (bucket_key, window_start)
            DO UPDATE SET request_count = rate_limits.request_count + 1, updated_at = NOW()
            RETURNING request_count';
    $stmt = $db->prepare($sql);
    $stmt->execute([':bucket' => $bucket, ':start' => $start]);
    $count = (int)$stmt->fetchColumn();
    return $count <= CFS_RATE_LIMIT;
}

/**
 * Atomically store an inquiry and audit event in PostgreSQL using an explicit transaction.
 */
function cfs_store_inquiry(PDO $db, array $data, string $now, ?string $sessionId = null): int {
    $duplicate = cfs_duplicate_key($data);
    $db->beginTransaction();
    try {
        $stmt = $db->prepare(
            'INSERT INTO inquiries
            (created_at, updated_at, name, business_email, company, role, segment, problem_category,
             problem_summary, timeline, engagement_range, consent_version, consent_at, data_classification,
             retention_until, duplicate_key, request_session_id)
             VALUES (:created, :updated, :name, :email, :company, :role, :segment, :category,
             :summary, :timeline, :range, :consent_version, :consent_at, :classification,
             :retention_until, :duplicate_key, :session_id)
             RETURNING id'
        );
        $stmt->execute([
            ':created' => $now, ':updated' => $now, ':name' => $data['name'],
            ':email' => $data['business_email'], ':company' => $data['company'], ':role' => $data['role'],
            ':segment' => $data['segment'], ':category' => $data['problem_category'],
            ':summary' => $data['problem_summary'], ':timeline' => $data['timeline'],
            ':range' => $data['engagement_range'], ':consent_version' => CFS_CONSENT_VERSION,
            ':consent_at' => $now, ':classification' => 'non-confidential-summary',
            ':retention_until' => gmdate('c', strtotime($now) + 90 * 86400),
            ':duplicate_key' => $duplicate,
            ':session_id' => $sessionId ?? '',
        ]);
        $id = (int)$stmt->fetchColumn();

        $event = $db->prepare(
            'INSERT INTO inquiry_events (inquiry_id, event_at, event_type, actor, metadata_json)
             VALUES (:id, :at, :type, :actor, :metadata)'
        );
        $event->execute([
            ':id' => $id,
            ':at' => $now,
            ':type' => 'created',
            ':actor' => 'public-form',
            ':metadata' => '{}',
        ]);

        $db->commit();
        return $id;
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $error;
    }
}

/**
 * Notify a human via email that a new assessment inquiry has been stored.
 * Uses the same Gmail SMTP relay already configured for donate.php.
 *
 * Called ONLY after the HTTP response has already been sent to the browser
 * (fastcgi_finish_request() in inquiry.php): a slow or unreachable SMTP
 * connection must never be able to delay or break the response the user
 * sees, since the inquiry is already safely persisted by that point.
 * A short explicit Timeout bounds the SMTP call even in the background.
 */
function cfs_notify_inquiry_by_email(array $data, int $id): void {
    $mail = null;
    try {
        $dbConfigPath = __DIR__ . '/../../../db_app_config.php';
        if (is_file($dbConfigPath)) {
            require_once $dbConfigPath;
        }
        require_once '/opt/bitnami/nginx/html/vendor/autoload.php';

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'chipfoundryservices@gmail.com';
        $mail->Password   = defined('CFS_SMTP_PASS') ? CFS_SMTP_PASS : (getenv('CFS_SMTP_PASSWORD') ?: '');
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->Timeout    = 10;
        $mail->SMTPKeepAlive = false;

        $mail->setFrom('chipfoundryservices@gmail.com', 'Chip Foundry Services Inquiry Form');
        $mail->addAddress(CFS_INQUIRY_NOTIFY_TO, 'Support');
        if (filter_var($data['business_email'], FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($data['business_email'], $data['name'] !== '' ? $data['name'] : $data['business_email']);
        }

        $mail->isHTML(false);
        $mail->Subject = 'New Technical Assessment Inquiry #' . $id . ' - ' . $data['company'];
        $body  = "A new non-confidential assessment inquiry was submitted on chipfoundryservices.com.\n\n";
        $body .= "Inquiry ID: {$id}\n";
        $body .= "Name: {$data['name']}\n";
        $body .= "Business email: {$data['business_email']}\n";
        $body .= "Company: {$data['company']}\n";
        $body .= "Role: {$data['role']}\n";
        $body .= "Segment: {$data['segment']}\n";
        $body .= "Problem category: {$data['problem_category']}\n";
        $body .= "Timeline: {$data['timeline']}\n";
        $body .= "Engagement range: {$data['engagement_range']}\n\n";
        $body .= "Problem summary:\n{$data['problem_summary']}\n\n";
        $body .= "Reply directly to this email to reach the inquirer at {$data['business_email']}.\n";
        $mail->Body = $body;

        $mail->send();
    } catch (\Throwable $error) {
        $message = ($mail !== null && $error instanceof \PHPMailer\PHPMailer\Exception)
            ? $mail->ErrorInfo
            : $error->getMessage();
        error_log('CFS inquiry notification email failed for inquiry #' . $id . ': ' . $message);
        @file_put_contents(
            '/opt/bitnami/nginx/html/commercial/business-model-v1/backend/inquiry_mail_errors.log',
            gmdate('c') . " - inquiry #{$id} - {$message}\n",
            FILE_APPEND
        );
    }
}
