<?php
    for ($i = 1; $i <= 100; $i++){
        if ($i % 3 == 0 && $i % 5 == 0){
           echo "BUM PRÁSK";
           
        }
        else if($i % 3 == 0){
            echo "BUM";
            
        }
        else if($i % 5 == 0){
            echo "PRÁSK";
            
        } 
        else{
            echo $i;
            
        }
        echo "<br>";
            
    }

    $zvirata = ["kocka", "pes", "morce", "veverka", "sova", "sykora", "mys", "zaba"];
    foreach ($zvirata as $zvire){
        if (strlen($zvire) > 5) {
            echo strtoupper($zvire);
        }
        else {
            echo $zvire;
        }
        echo "<br>";
    }

    $jmeno = "Marek";
    $vek = "16";
    echo "Ahoj, jmenuji se $jmeno a je mi $vek let.";
    echo "<br>";

    echo rand(1, 6);
    echo "<br>";

    $podmet = ["Morče ", "Křeček ", "Sova ", "Kočka ", "Myš "];
    $prisudek = ["jí ", "vidí ", "nese ", "hází ", "koulí "];
    $predmet = ["míč.", "jablko.", "batoh.", "obraz.", "balón."];
    echo $podmet[rand(0, 4)],"b ", $prisudek[rand(0, 4)], $predmet[rand(0, 4)];
    
?>