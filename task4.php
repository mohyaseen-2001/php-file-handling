<?php
$guestbook = __DIR__ . '/guestbook.txt';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entry = trim($_POST['entry'] ?? '');
    if ($entry === '') {
        $message = 'Please write a message first.';
    } elseif (strlen($entry) > 1000) {
        $message = 'Keep the message under 1000 characters.';
    } else {
        $line = '[' . date('Y-m-d H:i:s') . '] ' . str_replace(["\r", "\n"], ' ', $entry) . PHP_EOL;
        $message = file_put_contents($guestbook, $line, FILE_APPEND | LOCK_EX) !== false ? 'Your entry was saved.' : 'Could not save your entry.';
    }
}
$entries = is_file($guestbook) ? file($guestbook, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 4</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 4: Guestbook</h1><?php if ($message !== ''): ?><p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?><form method="post"><label for="entry">Your message</label><textarea id="entry" name="entry" rows="4" maxlength="1000" required></textarea><button type="submit">Add entry</button></form><h2>Entries</h2><ul><?php foreach ($entries as $entry): ?><li><?= htmlspecialchars($entry, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><a class="button" href="index.php">All tasks</a></section></main></body></html>
