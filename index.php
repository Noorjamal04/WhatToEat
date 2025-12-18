<!DOCTYPE html>
<html lang="fi">
<head>
    
    <title>WhatToEat</title>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" type="text/css" href="css/wte.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/jpg" href="logo.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.css" />
<link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@200&display=swap" rel="stylesheet" />

</head>
<body>

<nav>
<?php
  require_once("funktiot/funktiot.php");
?>
<?php
    //Palvelimen suorittamaa koodia, ei lähetettä selaimeen!
    //Arvotaan minkä trenni suositellaan
    $recipeNro = rand(1,16);
    echo("<h1>Let's eat: " . recipeKuvaus($recipeNro) ." </h1>");

    //Kuvat tideoston nimi 
    $recipeKuva = "pics/recipe$recipeNro.jpg";
?>
<p>
<img class="recipe" src="<?php echo($recipeKuva);?>" alt="<?php echo($recipeNro);?>" />
<center><input type=button value="Generate" onClick="history.go()" class="fill"></center>
</p>
<hr>
<img src="logo.png" alt="logo" id="logoImg">
</nav>

<footer>
<?php
    
    include("footer2.php");

?>
</footer>
  

</body>
</html>

