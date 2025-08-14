<?php
function ehPrimo($num) {
    if ($num < 2) return false;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) return false;
    }
    return true;
}

$primos = [];
$n = 21;
while (count($primos) < 5) {
    if (ehPrimo($n)) {
        $primos[] = $n;
    }
    $n++;
}

echo "Os 5 primeiros números primos maiores que 20 são: " . implode(", ", $primos) . "<br>";
?>

