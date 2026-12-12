<?php
$fileName = __DIR__ . '/welcome.txt';
$file = fopen($fileName, 'w');

if ($file === false) {
    $message = 'Could not open the file. Check folder permissions.';
} else {
    fwrite($file, 'Welcome to PHP File Handling!');
    fclose($file);
    $message = 'welcome.txt was created, written, and closed.';
}

$savedText = is_file($fileName) ? file_get_contents($fileName) : '';
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 1</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 1: Write a file</h1><p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><pre><?= htmlspecialchars($savedText, ENT_QUOTES, 'UTF-8') ?></pre><a class="button" href="index.php">All tasks</a></section></main></body></html>
