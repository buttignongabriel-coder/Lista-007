<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Filme
{
    public $titulo;
    public $genero;
    public $duracaoMinutos;
    public $notaAvaliacao;

    public function exibir()
    {
        return "Título: {$this->titulo} | Gênero: {$this->genero} | Duração: "
            . $this->duracaoMinutos . "min | Nota: "
            . $this->notaAvaliacao;
    }
}

$filme1 = new Filme();
$filme1->titulo = "Interestelar";
$filme1->genero = "Ficção Científica";
$filme1->duracaoMinutos = 169;
$filme1->notaAvaliacao = 9.5;

$filme2 = new Filme();
$filme2->titulo = "O Poderoso Chefão";
$filme2->genero = "Drama";
$filme2->duracaoMinutos = 175;
$filme2->notaAvaliacao = 9.2;

$filme3 = new Filme();
$filme3->titulo = "Toy Story";
$filme3->genero = "Animação";
$filme3->duracaoMinutos = 141;
$filme3->notaAvaliacao = 8.3;

echo $filme1->exibir() . "<br>";
echo $filme2->exibir() . "<br>";
echo $filme3->exibir();

?>
</body>
</html>