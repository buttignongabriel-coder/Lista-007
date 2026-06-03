<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Circulo
{
    public $raio;

    public function calcularArea()
    {
        return pi() * pow($this->raio, 2);
    }

    public function calcularCircunferencia()
    {
        return 2 * pi() * $this->raio;
    }
}

$circulo1 = new Circulo();
$circulo1->raio = 5;

$circulo2 = new Circulo();
$circulo2->raio = 3;

echo "Círculo 1: Raio = " . number_format($circulo1->raio, 2) .
    " cm | Área = " . number_format($circulo1->calcularArea(), 2) .
    " cm² | Circunferência = " .
    number_format($circulo1->calcularCircunferencia(), 2) . " cm <br>";

echo "Círculo 2: Raio = " . number_format($circulo2->raio, 2) .
    " cm | Área = " . number_format($circulo2->calcularArea(), 2) .
    " cm² | Circunferência = " .
    number_format($circulo2->calcularCircunferencia(), 2) . " cm";

?>
</body>
</html>