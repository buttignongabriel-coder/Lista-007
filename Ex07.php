<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Temperatura
{
    public $celsius;

    public function paraFahrenheit()
    {
        return ($this->celsius * 9 / 5) + 32;
    }

    public function paraKelvin()
    {
        return $this->celsius + 273.15;
    }
}

$temp1 = new Temperatura();
$temp1->celsius = 0;

$temp2 = new Temperatura();
$temp2->celsius = 100;

$temp3 = new Temperatura();
$temp3->celsius = -40;

echo number_format($temp1->celsius, 2) . "°C = "
    . number_format($temp1->paraFahrenheit(), 2)
    . "°F = "
    . number_format($temp1->paraKelvin(), 2) . "K<br>";

echo number_format($temp2->celsius, 2) . "°C = "
    . number_format($temp2->paraFahrenheit(), 2)
    . "°F = "
    . number_format($temp2->paraKelvin(), 2) . "K<br>";

echo number_format($temp3->celsius, 2) . "°C = "
    . number_format($temp3->paraFahrenheit(), 2)
    . "°F = "
    . number_format($temp3->paraKelvin(), 2) . "K";

?>
</body>
</html>