<?php
/*
 * Admin: contact form messages (FR15).
 *   messages.php              list, newest first, 20 per page
 *   messages.php?show=unread  only unread messages
 *   messages.php?id=7         read one message (marks it as read)
 * Changes (mark read/unread, delete) are POST forms with a CSRF token.
 */
require_once __DIR__ . '/includes/auth.php';

$show = (($_GET['show'] ?? '') === 'unread') ? 'unread' : 'all';

// ---------------------------------------------------------------------
// 1. Actions (POST): mark as read / unread, delete
// ---------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $back = 'messages.php' . ($show === 'unread' ? '?show=unread' : '');

    if (!csrf_check()) {
        set_flash('danger', 'Nothing was changed. Your session may have expired, please try again.');
        redirect($back);
    }

    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name FROM messages WHERE id = ?');
    $stmt->execute([$id]);
    $msg = $stmt->fetch();

    if (!$msg) {
        set_flash('warning', 'That message was already deleted.');
        redirect($back);
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
        $stmt->execute([$id]);
        set_flash('success', 'The message from "' . $msg['name'] . '" was deleted.');
    } elseif ($action === 'mark_unread' || $action === 'mark_read') {
        $stmt = $pdo->prepare('UPDATE messages SET is_read = ? WHERE id = ?');
        $stmt->execute([$action === 'mark_read' ? 1 : 0, $id]);
        set_flash('success', 'The message was marked as ' . ($action === 'mark_read' ? 'read.' : 'unread.'));
    }
    redirect($back);
}

// ---------------------------------------------------------------------
// 2. Read one message
// ---------------------------------------------------------------------
$message = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM messages WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $message = $stmt->fetch();

    if (!$message) {
        set_flash('warning', 'That message does not exist (it may have been deleted).');
        redirect('messages.php');
    }

    // Opening a message marks it as read.
    if (!$message['is_read']) {
        $stmt = $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = ?');
        $stmt->execute([$message['id']]);
        $message['is_read'] = 1;
    }
}

// ---------------------------------------------------------------------
// 3. List of messages (when not reading a single one)
// ---------------------------------------------------------------------
$messages = [];
if (!$message) {
    $where = $show === 'unread' ? 'WHERE is_read = 0' : '';

    $perPage = 20;
    $total = (int)$pdo->query("SELECT COUNT(*) FROM messages $where")->fetchColumn();
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
    $offset = ($page - 1) * $perPage;
    $pageParams = $show === 'unread' ? ['show' => 'unread'] : [];

    // $where is one of two fixed strings and $perPage/$offset are integers, so the SQL is safe.
    $messages = $pdo->query(
        "SELECT id, name, email, subject, message, is_read, created_at FROM messages
         $where ORDER BY created_at DESC, id DESC LIMIT $perPage OFFSET $offset"
    )->fetchAll();
}

$pageTitle = $message ? 'Message' : 'Messages';
// Included after the actions above, so the unread badge in the menu is up to date.
include __DIR__ . '/includes/admin-header.php';
?>

<?php if ($message): ?>
    <?php
    $subject = ($message['subject'] !== null && $message['subject'] !== '') ? $message['subject'] : '(no subject)';
    $replySubject = 'Re: ' . ($message['subject'] ?: 'Your message');
    ?>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="messages.php">Messages</a></li>
            <li class="breadcrumb-item active" aria-current="page">Read</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body p-4">
            <h1 class="h4 mb-3"><?= e($subject) ?></h1>
            <dl class="row small mb-4">
                <dt class="col-sm-2 text-muted fw-normal">From</dt>
                <dd class="col-sm-10 mb-1"><?= e($message['name']) ?>
                    &lt;<a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a>&gt;</dd>
                <dt class="col-sm-2 text-muted fw-normal">Received</dt>
                <dd class="col-sm-10 mb-0"><?= e(date('M d, Y g:i A', strtotime($message['created_at']))) ?></dd>
            </dl>

            <!-- e() first, then nl2br(): the text is shown exactly as typed, never as HTML (TC12) -->
            <div class="border rounded-3 p-3 bg-light text-break mb-4"><?= nl2br(e($message['message'])) ?></div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary"
                   href="mailto:<?= e($message['email']) ?>?subject=<?= e(rawurlencode($replySubject)) ?>">Reply by e-mail</a>

                <form method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                    <input type="hidden" name="action" value="mark_unread">
                    <button type="submit" class="btn btn-outline-primary">Mark as unread</button>
                </form>

                <form method="post" class="d-inline" data-confirm="Delete this message? This cannot be undone.">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="btn btn-outline-danger">Delete</button>
                </form>

                <a href="messages.php" class="btn btn-link ms-auto">&larr; Back to messages</a>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Messages <span class="text-muted fs-6">(<?= $total ?>)</span></h1>
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link<?= $show === 'all' ? ' active' : '' ?>" href="messages.php">All</a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?= $show === 'unread' ? ' active' : '' ?>" href="messages.php?show=unread">
                    Unread <?php if ($unreadCount > 0): ?><span class="badge rounded-pill text-bg-warning"><?= $unreadCount ?></span><?php endif; ?>
                </a>
            </li>
        </ul>
    </div>

    <div class="card">
        <?php if ($messages): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">From</th>
                            <th scope="col">Subject</th>
                            <th scope="col" class="d-none d-md-table-cell">Received</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr<?= $msg['is_read'] ? '' : ' class="fw-semibold"' ?>>
                                <td>
                                    <?= e($msg['name']) ?>
                                    <?php if (!$msg['is_read']): ?>
                                        <span class="badge text-bg-warning">New</span>
                                    <?php endif; ?>
                                    <div class="small text-muted fw-normal text-break"><?= e($msg['email']) ?></div>
                                </td>
                                <td>
                                    <a href="messages.php?id=<?= (int)$msg['id'] ?>" class="text-decoration-none">
                                        <?= ($msg['subject'] !== null && $msg['subject'] !== '') ? e($msg['subject']) : '<span class="text-muted">(no subject)</span>' ?>
                                    </a>
                                    <div class="small text-muted fw-normal"><?= e(excerpt($msg['message'], 80)) ?></div>
                                </td>
                                <td class="d-none d-md-table-cell text-nowrap small fw-normal">
                                    <?= e(date('M d, Y g:i A', strtotime($msg['created_at']))) ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="messages.php?id=<?= (int)$msg['id'] ?>" class="btn btn-sm btn-outline-primary">Open</a>
                                    <form method="post" class="d-inline" data-confirm="Delete this message? This cannot be undone.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$msg['id'] ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($show === 'unread'): ?>
            <div class="card-body text-center text-muted py-5">
                No unread messages. <a href="messages.php">Show all messages</a>.
            </div>
        <?php else: ?>
            <div class="card-body text-center text-muted py-5">
                No messages yet. Messages sent with the contact form will appear here.
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/includes/pagination.php'; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
