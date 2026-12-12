<?php
$file = fopen(__DIR__ . '/fruits.txt', 'r');
$fruitLines = [];
if ($file !== false) {
    while (($line = fgets($file)) !== false) {
        $fruit = trim($line);
        if ($fruit !== '') {
            $fruitLines[] = $fruit;
        }
    }
    fclose($file);
}
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 2</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 2: Read each line</h1><ul><?php foreach ($fruitLines as $fruit): ?><li><?= htmlspecialchars($fruit, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><a class="button" href="index.php">All tasks</a></section></main></body></html>
