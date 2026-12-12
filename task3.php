<?php
$original = __DIR__ . '/config.txt';
$backup = __DIR__ . '/config.bak';
if (!file_exists($original)) {
    die('Error: config.txt does not exist.');
}
$renamed = rename($original, $backup);
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 3</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 3: Rename a file</h1><p class="<?= $renamed ? 'message' : 'error' ?>"><?= $renamed ? 'config.txt was renamed to config.bak.' : 'Could not rename the file.' ?></p><p>Refresh only after copying config.bak back to config.txt to run this example again.</p><a class="button" href="index.php">All tasks</a></section></main></body></html>
