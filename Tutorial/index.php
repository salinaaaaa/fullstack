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
 	   	// Exercise 1
echo "<h2>Exercise 1</h2>";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];

foreach ($categories as $category) {
    echo $category . "<br>";
}
 	// Exercise 2
echo "<h2>Exercise 2</h2>";

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Name: " . $product["name"] . "<br>";
echo "Price: Rs. " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"] . "<br>";

// Exercise 3
echo "<h2>Exercise 3</h2>";

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Laptop Bag", "category"=>"Accessories", "price"=>1200, "stock"=>8],
    ["id"=>104, "name"=>"Bluetooth Speaker", "category"=>"Audio", "price"=>2500, "stock"=>5],
    ["id"=>105, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>15]
];

echo "Catalogue created with 5 products.<br>";
   	 // Your remaining PHP code will go here. ?> 
 	   	</body>
 	   	 </html>