<?php

//Conexão com o banco de dados
$servername = "host.docker.internal";
$username = "root";
$password = "dev";
$db_name = "crud";

$connect = mysqli_connect($servername, $username, $password, $db_name);
//setar a codificação de caracteres para utf8
mysqli_set_charset($connect, "utf8");

//Verificação de conexão
if (mysqli_connect_error()) {
    echo "Erro na conexão: " . mysqli_connect_error();
}
