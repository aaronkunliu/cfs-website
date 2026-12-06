<?php
function cfs_render_blog_comments(string $slug): void {
    require __DIR__ . '/../db_app_config.php';
    $comments = [];
    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME);
        $pdo = new PDO($dsn, APP_DB_USER, APP_DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $stmt = $pdo->prepare('SELECT name, comment, created_at FROM blog_comments WHERE slug = ? AND approved = 1 ORDER BY created_at DESC, id DESC');
        $stmt->execute([$slug]);
        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $comments = [];
    }
    $count = count($comments);
    ?>
    <section class="comments" id="comments">
        <h3>Comments<?= $count > 0 ? ' (' . $count . ')' : '' ?></h3>
        <?php if (isset($_GET['comment_submitted']) && $_GET['comment_submitted'] === '1'): ?>
            <p class="comment-notice" style="padding:10px 14px;border-radius:4px;background:#122414;border:1px solid #2b5a2f;color:#9ef0a6;margin-bottom:14px;">Thank you! Your comment has been submitted and is awaiting moderation.</p>
        <?php endif; ?>
        <?php if ($count === 0): ?>
            <p class="comments-empty">No comments yet. Be the first to share your thoughts.</p>
        <?php else: ?>
            <div class="comments-list">
                <?php foreach ($comments as $c): ?>
                    <div class="comment-item">
                        <div class="comment-head">
                            <span class="comment-name"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="comment-date"><?= htmlspecialchars(date('M j, Y', strtotime($c['created_at'])), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <p class="comment-body"><?= nl2br(htmlspecialchars($c['comment'], ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form class="comment-form" method="post" action="/blog-comment-submit.php">
            <input type="hidden" name="slug" value="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
            <label for="comment-name">Name</label>
            <input type="text" id="comment-name" name="name" maxlength="100" required>
            <label for="comment-text">Comment</label>
            <textarea id="comment-text" name="comment" rows="4" maxlength="3000" required></textarea>
            <button type="submit" class="btn btn-g">Post Comment</button>
        </form>
    </section>
    <?php
}
