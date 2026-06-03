<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Retangulo
{
    public $largura;
    public $altura;

    public function calcularArea()
    {
        return $this->largura * $this->altura;
    }

    public function calcularPerimetro()
    {
        return 2 * ($this->largura + $this->altura);
    }
}

$ret1 = new Retangulo();
$ret1->largura = 5;
$ret1->altura = 3;

$ret2 = new Retangulo();
$ret2->largura = 10;
$ret2->altura = 4.5;

echo "Retângulo 1: {$ret1->largura}cm x {$ret1->altura}cm | Área: "
    . $ret1->calcularArea() . " cm² | Perímetro: "
    . $ret1->calcularPerimetro() . " cm <br>";

echo "Retângulo 2: {$ret2->largura}cm x {$ret2->altura}cm | Área: "
    . $ret2->calcularArea() . " cm² | Perímetro: "
    . $ret2->calcularPerimetro() . " cm";

?>
</body>
</html>