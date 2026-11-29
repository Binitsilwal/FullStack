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
       $categories = ["laptops ","phones","Accessories","audio"];
       echo"<ol>";
       foreach($categories as $category){
       	echo "<li>$category</li>";

       }
     echo"</ol>";
     ?>

     <?  $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ]; ?>


    <h1 style="color:blue">Sample Product</h1>
    <h2><?=$product["name"]?></h2>
    <h2><?=$product["price"]?></h2>
    <h2><?=$product["stock"]?></h2>
    ?>
</body>
</html>

