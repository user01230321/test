<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $firstname = "Janusz";
    $lastname = "Nowak";

    echo "Imie:$firstname<br>";
    echo "Nazwisko:$lastname<br>";

    echo <<< DATA
        Imię: $firstname<br>
        nazwisko: $lastname
        <hr>
    DATA;

    // echo phpinfo();

    //nowdoc
    ?>
</body>
</html>