<?php
// Conexão com banco de dados
$servername = "host.docker.internal";
$username = "root";
$password = "dev";
$db_name = "sistemalogin";

$connect = mysqli_connect($servername, $username, $password, $db_name);

// Se a conexão com o banco de dados falhar
if (mysqli_connect_error()) {
    echo "Falha na conexão: " . mysqli_connect_error();
}
