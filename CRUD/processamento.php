<?php
include "conexao.php";

$nome = $_POST["nome"];


$conexao->bindValue(":nome", "$nome");

$conexao->execute();
?>