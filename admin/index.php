<?php
declare(strict_types=1);

require_once __DIR__ . '/lib.php';

cfs_admin_send_headers();
cfs_admin_start_session();

$configLoaded    = cfs_admin_load_config();
$passConfigured  = $configLoaded && cfs_admin_is_password_configured();
$loginError      = '';
$dbError         = '';

$tab      = in_array($_GET['tab'] ?? 'posts', ['posts', 'comments'], true) ? (string)$_GET['tab'] : 'posts';
$status   = in_array($_GET['status'] ?? 'pending', ['pending', 'approved', 'all'], true) ? (string)$_GET['status'] : 'pending';
$category = trim((string)($_GET['category'] ?? ''));
$query    = trim((string)($_GET['q'] ?? ''));
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 25;

$allowedCategories = ['Semiconductor', 'Generative AI', 'Chip Design', 'Foundry', 'Careers', 'General'];
if (!in_array($category, $allowedCategories, true)) {
    $category = '';
}

$buildSelfUrl = static function (array $overrides = []) use ($tab, $status, $category, $query, $page): string {
    $params = array_merge([
        'tab'      => $tab,
        'status'   => $status,
        'category' => $category,
        'q'        => $query,
        'page'     => (string)$page,
    ], $overrides);
    $clean = [];
    foreach ($params as $k => $v) {
        if ($v !== '' && !($k === 'page' && (int)$v <= 1) && !($k === 'category' && $overrides === [] && $tab !== 'posts')) {
            $clean[$k] = $v;
        }
    }
    return '/admin/' . (empty($clean) ? '' : '?' . http_build_query($clean));
};

// Handle login / logout / moderation POST requests (PRG pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = (string)($_POST['action'] ?? '');
    $csrf       = (string)($_POST['csrf_token'] ?? '');

    if ($postAction === 'login') {
        if (!cfs_admin_verify_csrf($csrf)) {
            $loginError = 'Session expired. Please refresh the page and try again.';
        } else {
            $res = cfs_admin_attempt_login((string)($_POST['password'] ?? ''));
            if ($res['ok']) {
                cfs_admin_set_flash('ok', 'Logged in to moderation console.');
                header('Location: /admin/');
                exit;
            }
            $loginError = $res['error'];
        }
    } elseif ($postAction === 'logout') {
        if (cfs_admin_verify_csrf($csrf)) {
            cfs_admin_logout();
        }
        header('Location: /admin/');
        exit;
    } elseif (cfs_admin_is_logged_in()) {
        $retTab    = in_array($_POST['ret_tab'] ?? 'posts', ['posts', 'comments'], true) ? (string)$_POST['ret_tab'] : 'posts';
        $retStatus = in_array($_POST['ret_status'] ?? 'pending', ['pending', 'approved', 'all'], true) ? (string)$_POST['ret_status'] : 'pending';
        $retCat    = trim((string)($_POST['ret_category'] ?? ''));
        $retQ      = trim((string)($_POST['ret_q'] ?? ''));
        $retPage   = max(1, (int)($_POST['ret_page'] ?? 1));

        if (!cfs_admin_verify_csrf($csrf)) {
            cfs_admin_set_flash('err', 'Security token mismatch. Please try again.');
        } else {
            try {
                $pdo = cfs_admin_pdo();
                $res = cfs_admin_handle_action($pdo, $_POST);
                cfs_admin_set_flash($res['ok'] ? 'ok' : 'err', $res['message']);
            } catch (Throwable $e) {
                cfs_admin_set_flash('err', 'Database action failed: ' . $e->getMessage());
            }
        }

        $redirectUrl = $buildSelfUrl([
            'tab'      => $retTab,
            'status'   => $retStatus,
            'category' => $retTab === 'posts' ? $retCat : '',
            'q'        => $retQ,
            'page'     => (string)$retPage,
        ]);
        header('Location: ' . $redirectUrl);
        exit;
    } else {
        $loginError = 'Please sign in first.';
    }
}

$isLoggedIn = $passConfigured && cfs_admin_is_logged_in();
$csrfToken  = cfs_admin_csrf_token();
$flash      = cfs_admin_pop_flash();

$counts = [
    'posts_pending'     => 0,
    'posts_approved'    => 0,
    'comments_pending'  => 0,
    'comments_approved' => 0,
];
$items      = [];
$totalItems = 0;
$totalPages = 1;

if ($isLoggedIn) {
    try {
        $pdo    = cfs_admin_pdo();
        $counts = cfs_admin_counts($pdo);

        if ($tab === 'posts') {
            $filter = cfs_admin_build_filter(
                $status,
                $query,
                ['title', 'slug', 'author_name', 'excerpt', 'body'],
                $category
            );
            $cntSt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts {$filter['where']}");
            $cntSt->execute($filter['params']);
            $totalItems = (int)$cntSt->fetchColumn();
            $totalPages = max(1, (int)ceil($totalItems / $perPage));
            $page       = min($page, $totalPages);
            $offset     = ($page - 1) * $perPage;

            $sql = "SELECT id, slug, title, category, author_name, excerpt, body, approved, created_at
                    FROM blog_posts {$filter['where']}
                    ORDER BY approved ASC, created_at DESC, id DESC
                    LIMIT {$perPage} OFFSET {$offset}";
            $st = $pdo->prepare($sql);
            $st->execute($filter['params']);
            $items = $st->fetchAll();
        } else {
            $filter = cfs_admin_build_filter(
                $status,
                $query,
                ['slug', 'name', 'comment']
            );
            $cntSt = $pdo->prepare("SELECT COUNT(*) FROM blog_comments {$filter['where']}");
            $cntSt->execute($filter['params']);
            $totalItems = (int)$cntSt->fetchColumn();
            $totalPages = max(1, (int)ceil($totalItems / $perPage));
            $page       = min($page, $totalPages);
            $offset     = ($page - 1) * $perPage;

            $sql = "SELECT id, slug, name, comment, approved, created_at
                    FROM blog_comments {$filter['where']}
                    ORDER BY approved ASC, created_at DESC, id DESC
                    LIMIT {$perPage} OFFSET {$offset}";
            $st = $pdo->prepare($sql);
            $st->execute($filter['params']);
            $items = $st->fetchAll();
        }
    } catch (Throwable $e) {
        $dbError = 'Database error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>CFS 内容审核后台 | Blog &amp; Comments Moderation</title>
<link rel="icon" href="/assets/cfs-favicon.svg" type="image/svg+xml">
<style>
:root{
  --bg:#0a0a0a;
  --panel:#131313;
  --panel-2:#191919;
  --border:#2a2a2a;
  --g:#76b900;
  --g2:#8fd400;
  --text:#f0f0f0;
  --muted:#9b9b9b;
  --amber:#f59e0b;
  --amber-bg:rgba(245,158,11,.14);
  --green-bg:rgba(118,185,0,.14);
  --red:#ef4444;
  --red-bg:rgba(239,68,68,.14);
  --font:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"PingFang SC","Microsoft YaHei",sans-serif;
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--text);font-family:var(--font);line-height:1.55}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font-family:inherit}
.wrap{max-width:1200px;margin:0 auto;padding:0 20px}
.topbar{background:#000;border-bottom:1px solid #222;position:sticky;top:0;z-index:40}
.topbar-in{display:flex;align-items:center;justify-content:space-between;gap:16px;min-height:62px;flex-wrap:wrap;padding:8px 0}
.brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:16px}
.brand img{width:28px;height:28px}
.brand .tag{font-size:11px;font-weight:700;padding:3px 8px;background:var(--green-bg);color:var(--g2);border:1px solid rgba(118,185,0,.35);border-radius:4px;letter-spacing:.04em}
.top-actions{display:flex;align-items:center;gap:10px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 14px;border-radius:5px;font-size:13.5px;font-weight:600;border:1px solid var(--border);background:var(--panel-2);color:var(--text);cursor:pointer;transition:.15s}
.btn:hover{border-color:#555;background:#222}
.btn-g{background:var(--g);border-color:var(--g);color:#000}
.btn-g:hover{background:var(--g2);border-color:var(--g2)}
.btn-warn{background:var(--amber-bg);border-color:rgba(245,158,11,.4);color:#fbbf24}
.btn-warn:hover{background:rgba(245,158,11,.24)}
.btn-danger{background:var(--red-bg);border-color:rgba(239,68,68,.4);color:#fca5a5}
.btn-danger:hover{background:rgba(239,68,68,.25)}
.btn-sm{padding:6px 11px;font-size:12.5px}

.main{padding:26px 0 64px}
.flash{padding:12px 16px;border-radius:6px;margin-bottom:20px;font-size:14px;border:1px solid}
.flash.ok{background:#122414;border-color:#2b5a2f;color:#9ef0a6}
.flash.err{background:#2a1414;border-color:#5a2424;color:#ff9b9b}

.auth-box{max-width:460px;margin:56px auto;background:var(--panel);border:1px solid var(--border);border-radius:8px;padding:28px}
.auth-box h1{margin:0 0 8px;font-size:22px}
.auth-box p{margin:0 0 18px;color:var(--muted);font-size:14px}
.field{margin-bottom:16px}
.field label{display:block;font-size:13px;font-weight:600;color:#ddd;margin-bottom:6px}
.input,.select,.textarea{width:100%;background:#0d0d0d;border:1px solid var(--border);color:var(--text);border-radius:5px;padding:10px 12px;font-size:14px}
.input:focus,.select:focus,.textarea:focus{outline:none;border-color:var(--g)}
.code-pre{background:#090909;border:1px solid #262626;padding:12px;border-radius:5px;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12.5px;overflow-x:auto;color:#d8f99a;white-space:pre-wrap;word-break:break-all}

.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px}
.stat{background:var(--panel);border:1px solid var(--border);border-radius:7px;padding:16px 18px;display:block;transition:.15s}
.stat:hover{border-color:#444}
.stat.highlight{border-color:rgba(245,158,11,.45)}
.stat-label{font-size:12.5px;color:var(--muted);margin-bottom:6px}
.stat-num{font-size:28px;font-weight:800;line-height:1.1}
.stat-num.amber{color:#fbbf24}
.stat-num.green{color:var(--g2)}

.tabs{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;border-bottom:1px solid var(--border);padding-bottom:14px;margin-bottom:18px}
.tab-group{display:flex;gap:8px;flex-wrap:wrap}
.tab{padding:9px 15px;border-radius:5px;font-size:14px;font-weight:600;border:1px solid var(--border);background:var(--panel);color:var(--muted)}
.tab.active{background:var(--g);border-color:var(--g);color:#000}
.pill-count{display:inline-block;margin-left:6px;padding:1px 7px;border-radius:99px;font-size:11.5px;background:rgba(255,255,255,.12);color:inherit}
.tab.active .pill-count{background:rgba(0,0,0,.22);color:#000}

.toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px;background:var(--panel);border:1px solid var(--border);border-radius:7px;padding:12px 14px}
.filters{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.filter-pill{padding:6px 12px;border-radius:99px;font-size:13px;font-weight:600;border:1px solid var(--border);color:var(--muted);background:#0f0f0f}
.filter-pill.active{border-color:var(--g);color:var(--g2);background:var(--green-bg)}
.search-form{display:flex;align-items:center;gap:8px;flex-wrap:wrap;flex:1;justify-content:flex-end}
.search-form .input{width:230px;padding:7px 11px;font-size:13.5px}
.search-form .select{width:auto;padding:7px 11px;font-size:13.5px}

.bulk-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px;padding:10px 14px;background:#101010;border:1px solid #242424;border-radius:6px;font-size:13.5px}
.bulk-left{display:flex;align-items:center;gap:12px}
.bulk-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}

.list{display:flex;flex-direction:column;gap:14px}
.card{background:var(--panel);border:1px solid var(--border);border-radius:7px;padding:18px}
.card.pending{border-left:4px solid var(--amber)}
.card.approved{border-left:4px solid var(--g)}
.card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;flex-wrap:wrap}
.card-title-row{display:flex;align-items:flex-start;gap:10px;flex:1;min-width:240px}
.card-title-row input[type=checkbox]{margin-top:5px;width:16px;height:16px;accent-color:var(--g);cursor:pointer}
.card h3{margin:0 0 6px;font-size:18px;line-height:1.3}
.meta{display:flex;flex-wrap:wrap;gap:8px 14px;font-size:12.5px;color:var(--muted);align-items:center}
.badge{display:inline-flex;align-items:center;padding:2px 8px;border-radius:4px;font-size:11.5px;font-weight:700}
.badge-pending{background:var(--amber-bg);color:#fbbf24;border:1px solid rgba(245,158,11,.35)}
.badge-approved{background:var(--green-bg);color:var(--g2);border:1px solid rgba(118,185,0,.35)}
.badge-cat{background:#1f1f1f;color:#ddd;border:1px solid #333}
.excerpt{margin:12px 0;color:#d2d2d2;font-size:14.5px;background:#0e0e0e;border:1px solid #222;border-radius:5px;padding:10px 12px}
.comment-box{margin:12px 0;color:#e4e4e4;font-size:14.5px;background:#0e0e0e;border:1px solid #222;border-radius:5px;padding:12px 14px;line-height:1.65;word-break:break-word}
.card-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.card-actions form{display:inline-block;margin:0}
.body-details{margin-top:10px}
.body-details summary{cursor:pointer;color:var(--g2);font-size:13.5px;font-weight:600;user-select:none}
.body-preview{margin-top:10px;padding:14px;background:#0b0b0b;border:1px solid #232323;border-radius:5px;max-height:360px;overflow-y:auto;font-size:14px;color:#d6d6d6;line-height:1.7}
.body-preview p{margin:0 0 12px}
.body-preview p:last-child{margin-bottom:0}

.empty{text-align:center;padding:48px 20px;background:var(--panel);border:1px dashed #2e2e2e;border-radius:8px;color:var(--muted)}
.pager{display:flex;justify-content:center;gap:8px;margin-top:22px;flex-wrap:wrap}

dialog{background:var(--panel);color:var(--text);border:1px solid #383838;border-radius:8px;padding:0;max-width:740px;width:calc(100% - 24px)}
dialog::backdrop{background:rgba(0,0,0,.75)}
.dlg-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border)}
.dlg-head h2{margin:0;font-size:17px}
.dlg-body{padding:18px}
.dlg-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 18px;border-top:1px solid var(--border)}

@media (max-width:900px){
  .stats{grid-template-columns:repeat(2,1fr)}
  .search-form{justify-content:flex-start}
  .search-form .input{width:100%}
}
@media (max-width:520px){
  .stats{grid-template-columns:1fr}
}
</style>
</head>
<body>
<header class="topbar">
  <div class="wrap topbar-in">
    <div class="brand">
      <img src="/assets/cfs-mark-dark.svg" alt="">
      <span>Chip Foundry Services</span>
      <span class="tag">MODERATION</span>
    </div>
    <div class="top-actions">
      <a class="btn btn-sm" href="/blog.php" target="_blank" rel="noopener">查看线上 Blog ↗</a>
      <?php if ($isLoggedIn): ?>
        <form method="post" action="/admin/" style="margin:0">
          <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
          <input type="hidden" name="action" value="logout">
          <button type="submit" class="btn btn-sm">退出登录</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="wrap main">
  <?php if ($flash): ?>
    <div class="flash <?= $flash['type'] === 'ok' ? 'ok' : 'err' ?>"><?= cfs_h($flash['message']) ?></div>
  <?php endif; ?>
  <?php if ($dbError !== ''): ?>
    <div class="flash err"><?= cfs_h($dbError) ?></div>
  <?php endif; ?>

  <?php if (!$configLoaded): ?>
    <div class="auth-box">
      <h1>缺少配置文件</h1>
      <p>服务器或本地目录中未找到 <code>db_app_config.php</code>。请先复制 <code>db_app_config.php.example</code> 为 <code>db_app_config.php</code> 并填写数据库与后台密码哈希。</p>
    </div>
  <?php elseif (!$passConfigured): ?>
    <div class="auth-box" style="max-width:640px">
      <h1>需要设置管理员密码哈希</h1>
      <p>出于安全考虑，后台默认拒绝登录（fail-closed），未在 <code>db_app_config.php</code> 配置 <code>CFS_ADMIN_PASS_HASH</code> 前无法进入审核页面。</p>
      <p>请在服务器上运行以下命令生成密码哈希，并将输出的一行写入 <code>/opt/bitnami/nginx/html/db_app_config.php</code>：</p>
      <div class="code-pre">php -r "echo \"define('CFS_ADMIN_PASS_HASH', '\" . password_hash('你的强密码', PASSWORD_DEFAULT) . \"');\n\";"</div>
    </div>
  <?php elseif (!$isLoggedIn): ?>
    <div class="auth-box">
      <h1>Blog &amp; Comments 审核登录</h1>
      <p>请输入管理员密码进入文章与评论可视化审批后台。</p>
      <?php if ($loginError !== ''): ?>
        <div class="flash err"><?= cfs_h($loginError) ?></div>
      <?php endif; ?>
      <form method="post" action="/admin/">
        <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
        <input type="hidden" name="action" value="login">
        <div class="field">
          <label for="admin-pass">管理员密码</label>
          <input class="input" type="password" id="admin-pass" name="password" required autofocus autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-g" style="width:100%">登录审核后台</button>
      </form>
    </div>
  <?php else: ?>
    <section class="stats" aria-label="审核概览">
      <a class="stat <?= $counts['posts_pending'] > 0 ? 'highlight' : '' ?>" href="<?= cfs_h($buildSelfUrl(['tab' => 'posts', 'status' => 'pending', 'page' => '1'])) ?>">
        <div class="stat-label">待审核文章 (Pending Posts)</div>
        <div class="stat-num amber"><?= $counts['posts_pending'] ?></div>
      </a>
      <a class="stat" href="<?= cfs_h($buildSelfUrl(['tab' => 'posts', 'status' => 'approved', 'page' => '1'])) ?>">
        <div class="stat-label">已发布文章 (Approved Posts)</div>
        <div class="stat-num green"><?= $counts['posts_approved'] ?></div>
      </a>
      <a class="stat <?= $counts['comments_pending'] > 0 ? 'highlight' : '' ?>" href="<?= cfs_h($buildSelfUrl(['tab' => 'comments', 'status' => 'pending', 'category' => '', 'page' => '1'])) ?>">
        <div class="stat-label">待审核评论 (Pending Comments)</div>
        <div class="stat-num amber"><?= $counts['comments_pending'] ?></div>
      </a>
      <a class="stat" href="<?= cfs_h($buildSelfUrl(['tab' => 'comments', 'status' => 'approved', 'category' => '', 'page' => '1'])) ?>">
        <div class="stat-label">已通过评论 (Approved Comments)</div>
        <div class="stat-num green"><?= $counts['comments_approved'] ?></div>
      </a>
    </section>

    <div class="tabs">
      <div class="tab-group">
        <a class="tab <?= $tab === 'posts' ? 'active' : '' ?>" href="<?= cfs_h($buildSelfUrl(['tab' => 'posts', 'status' => $status, 'page' => '1'])) ?>">
          文章审核 Posts
          <span class="pill-count"><?= $counts['posts_pending'] ?> 待审</span>
        </a>
        <a class="tab <?= $tab === 'comments' ? 'active' : '' ?>" href="<?= cfs_h($buildSelfUrl(['tab' => 'comments', 'status' => $status, 'category' => '', 'page' => '1'])) ?>">
          评论审核 Comments
          <span class="pill-count"><?= $counts['comments_pending'] ?> 待审</span>
        </a>
      </div>
      <div style="font-size:13px;color:var(--muted)">共匹配 <strong style="color:var(--text)"><?= $totalItems ?></strong> 条记录</div>
    </div>

    <div class="toolbar">
      <div class="filters">
        <?php foreach (['pending' => '待审核', 'approved' => '已发布', 'all' => '全部'] as $stKey => $stLabel): ?>
          <a class="filter-pill <?= $status === $stKey ? 'active' : '' ?>"
             href="<?= cfs_h($buildSelfUrl(['status' => $stKey, 'page' => '1'])) ?>"><?= $stLabel ?></a>
        <?php endforeach; ?>
      </div>
      <form class="search-form" method="get" action="/admin/">
        <input type="hidden" name="tab" value="<?= cfs_h($tab) ?>">
        <input type="hidden" name="status" value="<?= cfs_h($status) ?>">
        <?php if ($tab === 'posts'): ?>
          <select class="select" name="category" aria-label="按分类筛选">
            <option value="">全部分类</option>
            <?php foreach ($allowedCategories as $cat): ?>
              <option value="<?= cfs_h($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= cfs_h($cat) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
        <input class="input" type="search" name="q" value="<?= cfs_h($query) ?>" placeholder="搜索标题、作者、slug 或内容...">
        <button type="submit" class="btn btn-sm">筛选</button>
        <?php if ($query !== '' || $category !== ''): ?>
          <a class="btn btn-sm" href="<?= cfs_h($buildSelfUrl(['q' => '', 'category' => '', 'page' => '1'])) ?>">重置</a>
        <?php endif; ?>
      </form>
    </div>

    <?php if (!empty($items)): ?>
      <form id="bulk-form" method="post" action="/admin/">
        <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
        <input type="hidden" name="ret_tab" value="<?= cfs_h($tab) ?>">
        <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
        <input type="hidden" name="ret_category" value="<?= cfs_h($category) ?>">
        <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
        <input type="hidden" name="ret_page" value="<?= (string)$page ?>">
      </form>
      <div class="bulk-bar">
        <label class="bulk-left" style="cursor:pointer">
          <input type="checkbox" id="select-all" style="width:16px;height:16px;accent-color:var(--g)">
          <span>全选本页 (<span id="selected-count">0</span> 已选)</span>
        </label>
        <div class="bulk-actions">
          <?php $prefix = $tab === 'posts' ? 'bulk_posts_' : 'bulk_comments_'; ?>
          <button type="submit" form="bulk-form" name="action" value="<?= $prefix ?>approve" class="btn btn-sm btn-g">批量通过</button>
          <button type="submit" form="bulk-form" name="action" value="<?= $prefix ?>unapprove" class="btn btn-sm btn-warn">批量撤回待审</button>
          <button type="submit" form="bulk-form" name="action" value="<?= $prefix ?>delete" class="btn btn-sm btn-danger" onclick="return confirmBulkDelete()">批量删除</button>
        </div>
      </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
      <div class="empty">
        <p style="font-size:16px;margin:0 0 6px;color:#ddd">当前筛选条件下没有记录</p>
        <p style="margin:0;font-size:13.5px">你可以切换上方「待审核 / 已发布 / 全部」或清空搜索关键词。</p>
      </div>
    <?php elseif ($tab === 'posts'): ?>
      <div class="list">
        <?php foreach ($items as $post):
          $id         = (int)$post['id'];
          $isApproved = (int)$post['approved'] === 1;
          $wordCount  = str_word_count((string)$post['body']);
          $charCount  = mb_strlen((string)$post['body']);
          $postUrl    = '/blog-post.php?slug=' . rawurlencode((string)$post['slug']);
        ?>
          <article class="card <?= $isApproved ? 'approved' : 'pending' ?>">
            <script type="application/json" id="post-json-<?= $id ?>"><?= json_encode([
                'id'          => $id,
                'title'       => (string)$post['title'],
                'category'    => (string)$post['category'],
                'author_name' => (string)$post['author_name'],
                'excerpt'     => (string)$post['excerpt'],
                'body'        => (string)$post['body'],
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>

            <div class="card-head">
              <div class="card-title-row">
                <input type="checkbox" class="row-check" form="bulk-form" name="ids[]" value="<?= $id ?>" aria-label="选择文章 #<?= $id ?>">
                <div>
                  <h3><?= cfs_h((string)$post['title']) ?></h3>
                  <div class="meta">
                    <span class="badge <?= $isApproved ? 'badge-approved' : 'badge-pending' ?>"><?= $isApproved ? '已发布' : '待审核' ?></span>
                    <span class="badge badge-cat"><?= cfs_h((string)$post['category']) ?></span>
                    <span>ID #<?= $id ?></span>
                    <span>作者：<?= cfs_h((string)$post['author_name']) ?></span>
                    <span>Slug：<code><?= cfs_h((string)$post['slug']) ?></code></span>
                    <span><?= cfs_h((string)$post['created_at']) ?></span>
                    <span><?= $charCount ?> 字符 / ~<?= $wordCount ?> 词</span>
                  </div>
                </div>
              </div>

              <div class="card-actions">
                <?php if (!$isApproved): ?>
                  <form method="post" action="/admin/">
                    <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
                    <input type="hidden" name="action" value="post_approve">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="ret_tab" value="posts">
                    <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
                    <input type="hidden" name="ret_category" value="<?= cfs_h($category) ?>">
                    <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
                    <input type="hidden" name="ret_page" value="<?= (string)$page ?>">
                    <button type="submit" class="btn btn-sm btn-g">通过并发布</button>
                  </form>
                <?php else: ?>
                  <a class="btn btn-sm" href="<?= cfs_h($postUrl) ?>" target="_blank" rel="noopener">查看线上 ↗</a>
                  <form method="post" action="/admin/">
                    <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
                    <input type="hidden" name="action" value="post_unapprove">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="ret_tab" value="posts">
                    <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
                    <input type="hidden" name="ret_category" value="<?= cfs_h($category) ?>">
                    <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
                    <input type="hidden" name="ret_page" value="<?= (string)$page ?>">
                    <button type="submit" class="btn btn-sm btn-warn">撤回待审</button>
                  </form>
                <?php endif; ?>

                <button type="button" class="btn btn-sm" onclick="openEditModal(<?= $id ?>)">编辑内容</button>

                <form method="post" action="/admin/" onsubmit="return confirm('确认永久删除文章 #<?= $id ?>？此操作不可恢复。')">
                  <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
                  <input type="hidden" name="action" value="post_delete">
                  <input type="hidden" name="id" value="<?= $id ?>">
                  <input type="hidden" name="ret_tab" value="posts">
                  <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
                  <input type="hidden" name="ret_category" value="<?= cfs_h($category) ?>">
                  <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
                  <input type="hidden" name="ret_page" value="<?= (string)$page ?>">
                  <button type="submit" class="btn btn-sm btn-danger">删除</button>
                </form>
              </div>
            </div>

            <div class="excerpt"><strong>摘要：</strong><?= cfs_h((string)$post['excerpt']) ?></div>

            <details class="body-details">
              <summary>展开正文全文预览</summary>
              <div class="body-preview">
                <?php foreach (preg_split('/\n\s*\n/', trim((string)$post['body'])) ?: [] as $para): ?>
                  <p><?= nl2br(cfs_h(trim($para))) ?></p>
                <?php endforeach; ?>
              </div>
            </details>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="list">
        <?php foreach ($items as $c):
          $id         = (int)$c['id'];
          $isApproved = (int)$c['approved'] === 1;
          $targetUrl  = cfs_admin_target_url((string)$c['slug']) . '#comments';
        ?>
          <article class="card <?= $isApproved ? 'approved' : 'pending' ?>">
            <div class="card-head">
              <div class="card-title-row">
                <input type="checkbox" class="row-check" form="bulk-form" name="ids[]" value="<?= $id ?>" aria-label="选择评论 #<?= $id ?>">
                <div>
                  <div class="meta">
                    <span class="badge <?= $isApproved ? 'badge-approved' : 'badge-pending' ?>"><?= $isApproved ? '已通过' : '待审核' ?></span>
                    <span>ID #<?= $id ?></span>
                    <span>评论人：<strong style="color:var(--text)"><?= cfs_h((string)$c['name']) ?></strong></span>
                    <span>所属文章：<a href="<?= cfs_h($targetUrl) ?>" target="_blank" rel="noopener" style="color:var(--g2);text-decoration:underline"><code><?= cfs_h((string)$c['slug']) ?></code> ↗</a></span>
                    <span><?= cfs_h((string)$c['created_at']) ?></span>
                  </div>
                </div>
              </div>

              <div class="card-actions">
                <?php if (!$isApproved): ?>
                  <form method="post" action="/admin/">
                    <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
                    <input type="hidden" name="action" value="comment_approve">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="ret_tab" value="comments">
                    <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
                    <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
                    <input type="hidden" name="ret_page" value="<?= (string)$page ?>">
                    <button type="submit" class="btn btn-sm btn-g">通过显示</button>
                  </form>
                <?php else: ?>
                  <form method="post" action="/admin/">
                    <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
                    <input type="hidden" name="action" value="comment_unapprove">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="ret_tab" value="comments">
                    <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
                    <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
                    <input type="hidden" name="ret_page" value="<?= (string)$page ?>">
                    <button type="submit" class="btn btn-sm btn-warn">隐藏撤回</button>
                  </form>
                <?php endif; ?>

                <form method="post" action="/admin/" onsubmit="return confirm('确认永久删除评论 #<?= $id ?>？')">
                  <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
                  <input type="hidden" name="action" value="comment_delete">
                  <input type="hidden" name="id" value="<?= $id ?>">
                  <input type="hidden" name="ret_tab" value="comments">
                  <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
                  <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
                  <input type="hidden" name="ret_page" value="<?= (string)$page ?>">
                  <button type="submit" class="btn btn-sm btn-danger">删除</button>
                </form>
              </div>
            </div>

            <div class="comment-box"><?= nl2br(cfs_h((string)$c['comment'])) ?></div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
      <nav class="pager" aria-label="分页">
        <?php if ($page > 1): ?>
          <a class="btn btn-sm" href="<?= cfs_h($buildSelfUrl(['page' => (string)($page - 1)])) ?>">← 上一页</a>
        <?php endif; ?>
        <span class="btn btn-sm" style="cursor:default">第 <?= $page ?> / <?= $totalPages ?> 页</span>
        <?php if ($page < $totalPages): ?>
          <a class="btn btn-sm" href="<?= cfs_h($buildSelfUrl(['page' => (string)($page + 1)])) ?>">下一页 →</a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>

    <dialog id="edit-dialog">
      <form method="post" action="/admin/">
        <input type="hidden" name="csrf_token" value="<?= cfs_h($csrfToken) ?>">
        <input type="hidden" name="action" value="post_edit">
        <input type="hidden" name="id" id="edit-id">
        <input type="hidden" name="ret_tab" value="posts">
        <input type="hidden" name="ret_status" value="<?= cfs_h($status) ?>">
        <input type="hidden" name="ret_category" value="<?= cfs_h($category) ?>">
        <input type="hidden" name="ret_q" value="<?= cfs_h($query) ?>">
        <input type="hidden" name="ret_page" value="<?= (string)$page ?>">

        <div class="dlg-head">
          <h2 id="edit-dialog-title">编辑文章</h2>
          <button type="button" class="btn btn-sm" onclick="document.getElementById('edit-dialog').close()">关闭</button>
        </div>
        <div class="dlg-body">
          <div class="field">
            <label for="edit-title">标题</label>
            <input class="input" type="text" id="edit-title" name="title" maxlength="200" required>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="field">
              <label for="edit-category">分类</label>
              <select class="select" id="edit-category" name="category">
                <?php foreach ($allowedCategories as $cat): ?>
                  <option value="<?= cfs_h($cat) ?>"><?= cfs_h($cat) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label for="edit-author">作者</label>
              <input class="input" type="text" id="edit-author" name="author_name" maxlength="100" required>
            </div>
          </div>
          <div class="field">
            <label for="edit-excerpt">摘要</label>
            <input class="input" type="text" id="edit-excerpt" name="excerpt" maxlength="300" required>
          </div>
          <div class="field" style="margin-bottom:0">
            <label for="edit-body">正文（空行分段，纯文本）</label>
            <textarea class="textarea" id="edit-body" name="body" rows="12" maxlength="20000" required></textarea>
          </div>
        </div>
        <div class="dlg-foot">
          <button type="button" class="btn" onclick="document.getElementById('edit-dialog').close()">取消</button>
          <button type="submit" class="btn btn-g">保存修改</button>
        </div>
      </form>
    </dialog>
  <?php endif; ?>
</main>

<script>
(function () {
  const selectAll = document.getElementById('select-all');
  const checks = Array.from(document.querySelectorAll('.row-check'));
  const counter = document.getElementById('selected-count');

  function updateCount() {
    if (!counter) return;
    counter.textContent = String(checks.filter((c) => c.checked).length);
  }

  if (selectAll) {
    selectAll.addEventListener('change', () => {
      checks.forEach((c) => { c.checked = selectAll.checked; });
      updateCount();
    });
  }
  checks.forEach((c) => c.addEventListener('change', updateCount));

  window.confirmBulkDelete = function () {
    const n = checks.filter((c) => c.checked).length;
    if (n === 0) {
      alert('请先勾选需要操作的条目。');
      return false;
    }
    return confirm('确认永久删除选中的 ' + n + ' 条记录？此操作不可恢复。');
  };

  window.openEditModal = function (id) {
    const el = document.getElementById('post-json-' + id);
    const dlg = document.getElementById('edit-dialog');
    if (!el || !dlg) return;
    const data = JSON.parse(el.textContent || '{}');
    document.getElementById('edit-dialog-title').textContent = '编辑文章 #' + data.id;
    document.getElementById('edit-id').value = String(data.id || '');
    document.getElementById('edit-title').value = data.title || '';
    document.getElementById('edit-category').value = data.category || 'General';
    document.getElementById('edit-author').value = data.author_name || '';
    document.getElementById('edit-excerpt').value = data.excerpt || '';
    document.getElementById('edit-body').value = data.body || '';
    dlg.showModal();
  };
})();
</script>
</body>
</html>
