<?php
for ($i = 7; $i <= 70; $i += 7) {
  echo $i, ' ';
}
echo PHP_EOL;

$sum = 0; $n = 1;
while ($sum <= 100) {
  $sum += $n;
  $n++;
}
echo "First n where sum>100 is $n, sum=$sum\n";

$count = 0;
do {
  $count++;
} while ($count < 1);
echo "do...while ran $count time(s)\n";

$cart = ['pen'=>1.2, 'notebook'=>2.5, 'bag'=>12.0, 'gum'=>0.5];
$subtotal = 0.0;
foreach ($cart as $item=>$price) {
  if ($price < 1.0) continue;
  $subtotal += $price;
}
echo "Subtotal (skip < 1): $subtotal\n";

for ($i = 1; $i <= 30; $i++) {
  if ($i === 13) continue;
  $out = '';
  if ($i % 3 === 0) $out .= 'Fizz';
  if ($i % 5 === 0) $out .= 'Buzz';
  echo $out !== '' ? $out : $i, PHP_EOL;
}

echo "\n<!doctype html>\n<html><head><meta charset='utf-8'><title>Loops — Multiplication Table</title>
<style>table,td,th{border:1px solid #888;border-collapse:collapse;padding:4px}</style></head><body>\n";
echo "<h2>10x10 Multiplication Table</h2>\n<table>\n";
for ($r = 1; $r <= 10; $r++) {
  echo "<tr>";
  for ($c = 1; $c <= 10; $c++) {
    echo "<td>" . ($r * $c) . "</td>";
  }
  echo "</tr>\n";
}
echo "</table>\n</body></html>\n";
?>