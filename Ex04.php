<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Funcionario
{
    public $nome;
    public $cargo;
    public $salario;

    public function exibir()
    {
        return "Nome: {$this->nome} | Cargo: {$this->cargo} | Salário: R$ "
            . number_format($this->salario, 2, ',', '.');
    }
}

$funcionario = new Funcionario();
$funcionario->nome = "Carlos Silva";
$funcionario->cargo = "Programador";
$funcionario->salario = 4500;

echo $funcionario->exibir();

?>
</body>
</html>