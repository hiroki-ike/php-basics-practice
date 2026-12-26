<?php
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2 ;
$tax_rate = 0.1;

$sub_total = $price * $quantity;
$tax_amount = $sub_total * $tax_rate;
$total = $sub_total + $tax_amount;

echo "商品名: " . $product_name . "<br>";
echo "単価: " . $price . "円<br>";
echo "数量: " . $quantity . "<br>";
echo "小計: " . $sub_total . "円<br>";
echo "消費税(10%): " . $tax_amount . "円<br>";
echo "合計金額: " . $total . "円<br>";

