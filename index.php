<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Week 2 - Advanced PHP</title>
</head>
<body>
<h1>Week 2 - Advanced PHP</h1>
<p>Full Stack Web Development - Week 2 Tutorial</p>

<?php
require_once __DIR__ . "/functions.php";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];
echo "<h2>Exercise 1: Categories</h2>";
echo "<ul>";
foreach ($categories as $category) {
    echo "<li>" . htmlspecialchars($category) . "</li>";
}
echo "</ul>";
?>

<?php
$product = [
    "name"  => "Wireless Mouse",
    "price" => 850,
    "stock" => 12,
];
echo "<h2>Exercise 2: Product</h2>";
echo "<p>Name: " . htmlspecialchars($product["name"]) . "</p>";
echo "<p>Price: " . htmlspecialchars(formatPrice($product["price"])) . "</p>";
echo "<p>Stock: " . htmlspecialchars((string)$product["stock"]) . "</p>";
?>

<?php
$products = [
    ["id" => 101, "name" => "Wireless Mouse",      "category" => "Accessories", "price" => 850,   "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable",         "category" => "Accessories", "price" => 350,   "stock" => 25],
    ["id" => 103, "name" => "Mechanical Keyboard", "category" => "Accessories", "price" => 4200,  "stock" => 6],
    ["id" => 104, "name" => "Bluetooth Speaker",   "category" => "Audio",       "price" => 2900,  "stock" => 0],
    ["id" => 105, "name" => "Laptop Stand",        "category" => "Laptops",     "price" => 1450,  "stock" => 9],
];
?>

<?php
echo "<h2>Exercise 4: All Products</h2>";
echo "<ul>";
foreach ($products as $item) {
    echo "<li>"
        . htmlspecialchars($item["name"])
        . " | Category: " . htmlspecialchars($item["category"])
        . " | Price: " . htmlspecialchars(formatPrice($item["price"]))
        . " | Stock: " . htmlspecialchars((string)$item["stock"])
        . "</li>";
}
echo "</ul>";
?>

<?php
$over500 = array_filter($products, function ($item) {
    return $item["price"] > 500;
});

echo "<h2>Exercise 5: Price Greater Than 500</h2>";
echo "<ul>";
foreach ($over500 as $item) {
    echo "<li>"
        . htmlspecialchars($item["name"])
        . " - " . htmlspecialchars(formatPrice($item["price"]))
        . "</li>";
}
echo "</ul>";
?>

<?php
$lowStock = array_filter($products, function ($item) {
    return $item["stock"] < 10;
});

echo "<h2>Exercise 6: Stock Below 10</h2>";
echo "<ul>";
foreach ($lowStock as $item) {
    echo "<li>"
        . htmlspecialchars($item["name"])
        . " - Stock: " . htmlspecialchars((string)$item["stock"])
        . "</li>";
}
echo "</ul>";
?>

<?php
$productNames = array_map(function ($item) {
    return $item["name"];
}, $products);

echo "<h2>Exercise 7: Product Names</h2>";
echo "<ul>";
foreach ($productNames as $name) {
    echo "<li>" . htmlspecialchars($name) . "</li>";
}
echo "</ul>";
?>

<?php
$formattedProducts = array_map(function ($item) {
    return $item["name"] . " - " . formatPrice($item["price"]);
}, $products);

echo "<h2>Exercise 8: Formatted Product Strings</h2>";
echo "<ul>";
foreach ($formattedProducts as $label) {
    echo "<li>" . htmlspecialchars($label) . "</li>";
}
echo "</ul>";
?>

<?php
$totalStockValue = array_reduce($products, function ($carry, $item) {
    return $carry + ($item["price"] * $item["stock"]);
}, 0);

echo "<h2>Exercise 9: Total Stock Value</h2>";
echo "<p>Total Value: " . htmlspecialchars(formatPrice($totalStockValue)) . "</p>";
?>

<?php
$inStockCount = array_reduce($products, function ($count, $item) {
    return $item["stock"] > 0 ? $count + 1 : $count;
}, 0);

echo "<h2>Exercise 10: Products With Stock Greater Than 0</h2>";
echo "<p>Count: " . htmlspecialchars((string)$inStockCount) . "</p>";
?>

<?php
$reversedProducts = array_reverse($products);

echo "<h2>Exercise 11: Reversed Catalogue</h2>";
echo "<p><strong>Original order:</strong> "
    . htmlspecialchars(implode(", ", array_column($products, "name")))
    . "</p>";
echo "<p><strong>Reversed order:</strong> "
    . htmlspecialchars(implode(", ", array_column($reversedProducts, "name")))
    . "</p>";
echo "<ul>";
foreach ($reversedProducts as $item) {
    echo "<li>"
        . htmlspecialchars($item["name"])
        . " - " . htmlspecialchars(formatPrice($item["price"]))
        . "</li>";
}
echo "</ul>";
?>

<?php
echo "<h2>Exercise 12: Formatted Single Product Price</h2>";
echo "<p>" . htmlspecialchars(formatPrice($product["price"])) . "</p>";

$under1000 = getProductsUnderPrice($products, 1000);

echo "<h2>Exercises 13–14: Products at or under Rs. 1000</h2>";
echo "<ul>";
foreach ($under1000 as $item) {
    echo "<li>"
        . htmlspecialchars($item["name"])
        . " - " . htmlspecialchars(formatPrice($item["price"]))
        . "</li>";
}
echo "</ul>";
?>
</body>
</html>