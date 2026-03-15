<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Simples</title>
</head>
<body>
    <h1>Operador aritmético</h1>
    <?php
         $n1 = 10;
         $n2 = 2;
         $total = $n1+$n2;
         echo "Somando " . $total . "<br/>";
         echo "Subtração: " . $n1-$n2 . "<br/>";
         echo "Multiplicação: " . $n1*$n2 . "<br/>";
         echo "Divisão: " . $n1/$n2 . "<br/>";
         echo "resto da divisão: " . $n1 % $n2 . "<br/>";
         echo "10% da N1: " . $n1 * 0.10;
    ?> 
</body>
</html>