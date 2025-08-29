<?php

$productNames = ["Smartphone X1", "Wireless Earbuds", "Smartwatch Pro", "4K Action Camera"];
$productPrices = [699.99, 129.99, 249.99, 349.99];


echo "Here are the products we offer: " . implode(", ", $productNames) . "." . PHP_EOL;


echo "The price of the first product (" . $productNames[0] . ") is $" . number_format($productPrices[0], 2) . "." . PHP_EOL;
echo "The price of the last product (" . $productNames[count($productPrices) - 1] . ") is $" . number_format($productPrices[count($productPrices) - 1], 2) . "." . PHP_EOL;

echo PHP_EOL;


$detailedProduct = [
    "name" => "Smartwatch Pro",
    "price" => 249.99,
    "brand" => "GadgetGrove",
    "inStock" => true,
    "description" => "A sleek smartwatch with fitness tracking and notifications."
];


echo "Product Details:" . PHP_EOL;
echo "Name: " . $detailedProduct["name"] . PHP_EOL;
echo "Price: $" . number_format($detailedProduct["price"], 2) . PHP_EOL;
echo "Brand: " . $detailedProduct["brand"] . PHP_EOL;
echo "Availability: " . ($detailedProduct["inStock"] ? "In stock and ready to ship!" : "Currently out of stock.") . PHP_EOL;
echo "Description: " . $detailedProduct["description"] . PHP_EOL;


$detailedProduct["warranty"] = "2 years limited warranty";
echo "Warranty Info: " . $detailedProduct["warranty"] . PHP_EOL;

echo PHP_EOL;


$fullCatalog = [
    [
        "id" => 101,
        "name" => "Smartphone X1",
        "price" => 699.99,
        "inStock" => true
    ],
    [
        "id" => 102,
        "name" => "Wireless Earbuds",
        "price" => 129.99,
        "inStock" => false
    ],
    [
        "id" => 103,
        "name" => "Smartwatch Pro",
        "price" => 249.99,
        "inStock" => true
    ],
    [
        "id" => 104,
        "name" => "4K Action Camera",
        "price" => 349.99,
        "inStock" => true
    ]
];


echo "Our full product catalog includes:" . PHP_EOL;
foreach ($fullCatalog as $product) {
    $availability = $product["inStock"] ? "Available now" : "Currently unavailable";
    echo "- " . $product["name"] . " priced at $" . number_format($product["price"], 2) . " (" . $availability . ")" . PHP_EOL;
}
?>
