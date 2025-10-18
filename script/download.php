<?php

$url = 'https://stats.moe.gov.tw/files/detail/113/113_basej.ods';
$temp_file = __DIR__ . '/../file/temp';
$cmd = sprintf("curl -s -S -L %s -o %s", escapeshellarg($url), escapeshellarg($temp_file));
system($cmd, $ret);
$target_file = __DIR__ . "/../file/junior-high_113.ods";
rename($temp_file, $target_file);
