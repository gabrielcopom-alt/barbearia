<?php include "conexao.php"; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<title>Clientes - Sistema dos Minimems</title>

<link rel="stylesheet" href="css/style.css">

<style>

body{
font-family: Arial;
background:#0f172a;
color:white;
margin:0;
padding:40px;
}

.container{
max-width:900px;
margin:auto;
}

h1{
margin-bottom:20px;
}

form{
background:#1e293b;
padding:20px;
border-radius:10px;
margin-bottom:30px;
}

input{
width:100%;
padding:10px;
margin-top:5px;
margin-bottom:15px;
border-radius:6px;
border:none;
}

button{
background:#22c55e;
color:white;
padding:12px;
border:none;
border-radius:6px;
cursor:pointer;
width:100%;
}

button:hover{
background:#16a34a;
}

table{
width:100%;
border-collapse:collapse;
background:#1e293b;
}

th,td{
padding:12px;
border-bottom:1px solid #334155;
text-align:left;
}

</style>

</head>

<body>

<div class="container">

<h1>Cadastro de Clientes</h1>

<form action="salvar_cliente.php" method="POST">

<label>Nome</label>
<input type="text" name="nome" required>

<label>CPF</label>
<input type="text" name="cpf" required>

<label>Telefone</label>
<input type="text" name="telefone">

<label>Email</label>
<input type="email" name="email">

<button type="submit">Cadastrar Cliente</button>

</form>

<h2>Clientes cadastrados</h2>

<table>

<tr>
<th>ID</th>
<th>Nome</th>
<th>CPF</th>
<th>Telefone</th>
<th>Email</th>
</tr>

<?php

$sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<tr>
<td>".$row['id_cliente']."</td>
<td>".$row['nome']."</td>
<td>".$row['cpf']."</td>
<td>".$row['telefone']."</td>
<td>".$row['email']."</td>
</tr>";

}

}

?>

</table>

</div>

</body>
</html>