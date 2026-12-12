<?php
$file = fopen(__DIR__ . '/employees.csv', 'r');
$headers = fgetcsv($file);
$rows = [];
while (($row = fgetcsv($file)) !== false) { $rows[] = $row; }
fclose($file);
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 6</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 6: Read CSV</h1><table><thead><tr><?php foreach ($headers as $header): ?><th><?= htmlspecialchars($header, ENT_QUOTES, 'UTF-8') ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><?php foreach ($row as $cell): ?><td><?= htmlspecialchars($cell, ENT_QUOTES, 'UTF-8') ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table><a class="button" href="index.php">All tasks</a></section></main></body></html>
