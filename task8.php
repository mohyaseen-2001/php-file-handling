<?php
$counterFile = fopen(__DIR__ . '/counter.txt', 'c+');
if ($counterFile === false) { die('Could not open counter.txt.'); }
if (!flock($counterFile, LOCK_EX)) { fclose($counterFile); die('Could not lock counter.txt.'); }
$contents = trim(stream_get_contents($counterFile));
$count = ctype_digit($contents) ? (int) $contents : 0;
$count++;
rewind($counterFile);
ftruncate($counterFile, 0);
fwrite($counterFile, (string) $count);
fflush($counterFile);
flock($counterFile, LOCK_UN);
fclose($counterFile);
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 8</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 8: Visit counter</h1><p>This page has been opened <strong><?= $count ?></strong> times.</p><p>The file is locked while the number is read and updated.</p><a class="button" href="index.php">All tasks</a></section></main></body></html>
