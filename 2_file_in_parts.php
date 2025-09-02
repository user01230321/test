<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h4>Początek</h4>
    <!-- dodanie zawartosci pliku data.php -->
     <?php

   // include("data.php");
   // include_once("data.php");
    //require("data.php");
    //require_once("data.php");

    require_once("function.php");
    show();
    showMessage("to jest komunikat od uzytkownika");
    sum(10, 20);

    include("data.php");
    generateList($fruits);
    echo "$info;<br>";
    echo "$fruits[1]";

    echo "<h4> Lista owocow (oryginalna )</h4>";
    generateList($fruits);

    echo "<h4>Lista owocow (posortowana niemalejaco)</h4>";
    sortArray($fruits,"asc");

    echo "<h4> Lista owocow (posortowana nierosnaco)</h4>";
    sortArray($fruits, "desc");

    ?>
</body>
</html>