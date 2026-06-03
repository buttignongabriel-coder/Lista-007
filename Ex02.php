<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Aluno
{
    public $nome;
    public $matricula;
    public $nota1;
    public $nota2;

    public function calcularMedia()
    {
        return ($this->nota1 + $this->nota2) / 2;
    }
}

$aluno1 = new Aluno();
$aluno1->nome = "Lucas Mendes";
$aluno1->matricula = "2025001";
$aluno1->nota1 = 8;
$aluno1->nota2 = 8;

$aluno2 = new Aluno();
$aluno2->nome = "Fernanda Lima";
$aluno2->matricula = "2025002";
$aluno2->nota1 = 5;
$aluno2->nota2 = 4;

echo "Aluno: {$aluno1->nome} | Média: " . $aluno1->calcularMedia() . "<br>";
echo "Aluno: {$aluno2->nome} | Média: " . $aluno2->calcularMedia();

?>
</body>
</html>