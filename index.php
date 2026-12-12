<?php
function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
$tasks = [
  'task1.php' => '1. Create and write a text file',
  'task2.php' => '2. Read a file line by line',
  'task3.php' => '3. Check and rename a file',
  'task4.php' => '4. Guestbook: append a visitor entry',
  'task5.php' => '5. Validate and upload an image',
  'task6.php' => '6. Read CSV and build a table',
  'task7.php' => '7. Copy log files into an archive',
  'task8.php' => '8. Safe visit counter with flock()',
  'delete.php' => '9. Safely delete a file from downloads',
];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PHP File Handling Lab</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container"><header><p class="eyebrow">PHP PRACTICE</p><h1>File Handling Lab</h1><p>Nine small examples for reading, writing, uploading, copying, and safely deleting files.</p></header><section class="task-grid">
<?php foreach ($tasks as $file => $label): ?><a class="task-link" href="<?= e($file) ?>"><span><?= e($label) ?></span><b aria-hidden="true">→</b></a><?php endforeach; ?>
</section><p class="note">Run this project through PHP/Apache, for example <code>http://localhost/php-file-handling/</code>.</p></main></body></html>
