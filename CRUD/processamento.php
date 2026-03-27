<?php
require_once "conexao.php";

$nome = $_POST["nome"];
$query = $conexao ->prepare("INSERT INTO pessoa (nome) VALUES (:nome)");

$query ->bindValue(':nome',$nome);

$query ->execute();






?>