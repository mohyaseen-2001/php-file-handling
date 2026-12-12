<?php
$archive = __DIR__ . '/archives';
if (!is_dir($archive)) { mkdir($archive, 0755, true); }
$copied = [];
foreach (glob(__DIR__ . '/*.log') as $logFile) {
    if (copy($logFile, $archive . '/' . basename($logFile))) { $copied[] = basename($logFile); }
}
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 7</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 7: Archive log files</h1><?php if ($copied): ?><p class="message">Copied into archives/: <?= htmlspecialchars(implode(', ', $copied), ENT_QUOTES, 'UTF-8') ?></p><?php else: ?><p>No .log files were found in this folder.</p><?php endif; ?><a class="button" href="index.php">All tasks</a></section></main></body></html>
