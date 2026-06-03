<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class Agenda
{
    public $nomeContato;
    public $telefone;
    public $email;
    public $favorito;

    public function exibirContato()
    {
        $status = $this->favorito ? "Sim" : "Não";

        return "Contato: {$this->nomeContato} | Tel: {$this->telefone} | Email: {$this->email} | Favorito: {$status}";
    }
}

$contato = new Agenda();
$contato->nomeContato = "Maria Souza";
$contato->telefone = "(11) 99999-9999";
$contato->email = "maria@email.com";
$contato->favorito = true;

echo $contato->exibirContato();

?>
</body>
</html>