<?php
$message = '';
$directory = realpath(__DIR__ . '/downloads');
if ($directory === false) {
    die('Downloads folder is missing.');
}

if (isset($_GET['file'])) {
    $name = (string) $_GET['file'];
    if ($name === '' || basename($name) !== $name || str_contains($name, "\\") || str_contains($name, '..')) {
        $message = 'Invalid file name.';
    } else {
        $target = realpath($directory . DIRECTORY_SEPARATOR . $name);
        if ($target === false || !str_starts_with($target, $directory . DIRECTORY_SEPARATOR) || !is_file($target)) {
            $message = 'File was not found inside downloads/.';
        } elseif (unlink($target)) {
            $message = 'File deleted.';
        } else {
            $message = 'Could not delete this file.';
        }
    }
}

$files = array_filter(scandir($directory), function ($name) use ($directory) {
    return $name !== '.' && $name !== '..' && is_file($directory . DIRECTORY_SEPARATOR . $name);
});
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 9: Safe delete</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 9: Safe delete</h1><p>Only files inside the downloads folder can be deleted.</p><?php if ($message !== ''): ?><p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?><ul><?php foreach ($files as $name): ?><li><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?> — <a href="?file=<?= rawurlencode($name) ?>" onclick="return confirm('Delete this file?')">Delete</a></li><?php endforeach; ?></ul><a class="button" href="index.php">All tasks</a></section></main></body></html>
