<?php 
    $buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Anggur"];

    for ($i=0; $i<5; $i++){
        $nomor = $i + 1; 
        echo $nomor . ". " . $buah[$i] . "<br>";
    }
?>