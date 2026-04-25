<?php
  echo "<h2> Sử dụng 'for' in ra các số lẻ từ 0 đến 100. </h2>";
  for ($i = 1; $i <= 100; ++$i) {
    if ($i % 2 != 0) {
      echo $i . " ";
    }
  }

  echo "<h2> Sử dụng 'while' in ra các số lẻ từ 0 đến 100. </h2>";
  $a = 0;
  while ($a <= 100) {
    ++$a;
    if ($a % 2 != 0) {
      echo $a ." ";
    }
  }
?>