<?php
function show(){
    echo "Funkcja w PHP";
}
$msg = "tresc";
function showMessage($msg){
    echo "<p>$msg</p>";
}
    $a = 2;
    $b = 6;
 function sum($a, $b){
    
    $x = $a + $b;
    echo "Suma liczb wynosi $x";
 }
 function generateList($array){
echo "<ul>";
foreach($array as $fruits)  { 
    echo "<li>$fruits</li>";
 }
 echo "</ul";
}


function sortArray($array, $order){
    if ($order == "asc")
        sort($array); // sortowanie niemalejace
    elseif ($order == "desc")
        rsort($array); // sortowanie nierosnące
}

echo "<ul>";
foreach($array as $fruits){
    echo "<li>$fruits</li>";
}
echo "</ul>"
?>