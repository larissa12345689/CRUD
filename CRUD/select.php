<?php
$id_user = $_POST["id"];
$query = $conexao ->prepare("SELECT * FROM pessoa WHERE ID = $id_user");

$query ->bindValue(':nome',$nome);

$query ->execute();







?>