<?php

function formatPrice($price)
{
    return "Rs. " . $price;
}

function getProductsUnderPrice($products, $maxPrice)
{
    return array_filter($products, function ($item) use ($maxPrice) {
        return $item["price"] <= $maxPrice;
    });
}
?>