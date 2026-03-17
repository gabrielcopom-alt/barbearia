<?php

include "conexao.php";

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];

$sql = "INSERT INTO clientes (nome, cpf, telefone, email)
VALUES ('$nome','$cpf','$telefone','$email')";

if($conn->query($sql) === TRUE){

header("Location: clientes.php");
exit;

}else{

echo "Erro: " . $conn->error;

}

?>