<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Veiculo
{
    public $marca;
    public $modelo;
    public $ano;
    public $velocidadeAtual = 0.0;

    public function acelerar($incremento)
    {
        $this->velocidadeAtual += $incremento;

        echo "Acelerando: velocidade atual = {$this->velocidadeAtual} km/h <br>";
    }

    public function frear($decremento)
    {
        $this->velocidadeAtual -= $decremento;

        if ($this->velocidadeAtual < 0) {
            $this->velocidadeAtual = 0;
        }

        echo "Freando: velocidade atual = {$this->velocidadeAtual} km/h <br>";
    }
}

$carro = new Veiculo();

$carro->acelerar(40);
$carro->acelerar(40);
$carro->frear(20);
$carro->frear(100);

?>
</body>
</html>