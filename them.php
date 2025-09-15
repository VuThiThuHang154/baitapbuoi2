<?php
//slide 43
// Bài 1: Xuất ra chuỗi "Hello World!"
  echo "Hello World!";
  echo "<hr>";

// Bài 2: Xác định số phần tử của chuỗi tên
  $name = "NguyenPhuDuc"; 
  echo "Chuỗi tên là: $name <br>";
  echo "Số ký tự trong chuỗi: " . strlen($name);
  echo "<hr>";

// Bài 3: Tính lập phương của một số nguyên
  $number = 5; 
  $cube = $number * $number * $number;
  echo "Số nguyên: $number <br>";
  echo "Lập phương: $cube";
  echo "<hr>";

// Bài 4: Đảo ngược một chuỗi
  $str = "Hello World!";
  $reversed = strrev($str);
  echo "Chuỗi ban đầu: $str <br>";
  echo "Chuỗi đảo ngược: $reversed";
?>
