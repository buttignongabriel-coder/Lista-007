<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Livro
{
    public $titulo;
    public $autor;
    public $numeroPaginas;
    public $preco;

    public function exibir()
    {
        return $this->titulo . " de " . $this->autor .
            " | " . $this->numeroPaginas . " páginas | R$ " .
            number_format($this->preco, 2, ',', '.');
    }
}

$livro = new Livro();
$livro->titulo = "Dom Casmurro";
$livro->autor = "Machado de Assis";
$livro->numeroPaginas = 256;
$livro->preco = 39.90;

echo $livro->exibir();

?>
</body>
</html>