<?php

$lines = file(__DIR__ . '/input.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

function partOne(array $lines): int {
  $counts = array_count_values($lines);
  arsort($counts);
  $ids = array_keys($counts);

  return $ids[0] * $ids[1] * $ids[2];
}

function partTwo(array $lines) {
  $counts = array_count_values($lines);
  asort($counts);
  $ids = array_keys($counts);

  return $ids[0] * $ids[1] * $ids[2];
}

$part = $argv[1] ?? '1';
echo ($part === '2' ? partTwo($lines) : partOne($lines)) . PHP_EOL;
