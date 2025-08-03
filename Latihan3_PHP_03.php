<?php 
    #DeklarasiVariabel
    $a = 6; 
    $b = 3;

    #OperatorAritmatika
    echo "1. OPERATOR ARITMATIK <br>";
    $c = $a + $b;
    echo "{$c }<br>";
    echo "<br>";

    #OperatorPenugasan
    echo "2. OPERATOR PENUGASAN <br>";
    $a = $a + 10;
    $a += 15;
    echo $a;
    echo "<br>";
    echo "<br>";

    #OperatorIncrement
    echo "3. OPERATOR INCREMENT <br>";
    echo ++$c;
    echo $c++;
    echo --$c;
    echo $c--;
    echo "<br>";
    echo "<br>";

    #OperatorCompare
    echo "4. OPERATOR COMPARE <br>";
    var_dump($a == $b);
    echo "<br>";
    echo "<br>";

    #OperatorLogical
    echo "5. OPERATOR LOGICAL <br>";
    $nilai1 = 75;
    $nilai2 = 80;

    if ($nilai1 >= 70 && $nilai2 >= 70) {
        echo "Kedua nilai mencukupi untuk lulus.";
    } else {
        echo "Salah satu atau kedua nilai tidak mencukupi untuk lulus.";
    }
    echo "<br>";
    echo "<br>";

    #OperatorBitwise
    echo "6. OPERATOR BITWISE <br>";
    $x = 5; 
    $y = 3;
    // Bitwise AND
    $z = $x & $y; 
    echo "Bitwise & dari 5 dan 3 adalah {$z }<br>";
    echo "<br>";

    // Bitwise OR
    $z = $x | $y; 
    echo "Bitwise | dari 5 dan 3 adalah {$z }<br>";
    echo "<br>";

    // Bitwise XOR
    $z = $x ^ $y; 
    echo "Bitwise ^ dari 5 dan 3 adalah {$z }<br>";
    echo "<br>";
    
    // Ingkaran
    $z = ~$x; 
    echo "Bitwise ~ dari 5 adalah {$z }<br>";
    echo "<br>";

    // Bitwise Left shift 
    $y = 1; 
    $z = $x << $y; 
    echo "5 << 1 adalah {$z }<br>";
    echo "<br>";

    // Bitwise Right shift 
    $z = $x >> $y; 
    echo "5 >> 1 adalah {$z }<br>";
    echo "<br>";

    #OperatorTernary
    echo "7. OPERATOR TERNARY <br>";
    $j = 11;
    echo $j > 10 ? "Lebih besar dari 10" : "Kurang dari 10";
?> 