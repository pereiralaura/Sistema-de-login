<?php
//Inicia a sessão
session_start();


//Requisição do arquivo que faz conexão com o banco de dados
require_once 'db_connect.php';

//Se existe na variável o botão deletar então vai executar:
if (isset($_POST['btn-deletar'])) {

    //Pega o 'Id' e atribui para a variável '$id'.
    //Protege antes contra ataques de SQL e passa a conexão que está sendo usada como parametro para entender como fazer o escape correto)
    $id = mysqli_escape_string($connect, $_POST['id']);

    //Deleta os dados e atribui a variável '$sql'
    $sql = "DELETE FROM clientes WHERE id = '$id'";

    //Verifica se a requisição foi executada e direciona para a página 'index'. Se for true, passa uma mensagem de sucesso. Caso contrário, passa uma mensagem de erro.
    if (mysqli_query($connect, $sql)) {
        $_SESSION['mensagem'] = "Deletado com sucesso!";
        header('Location: ../index.php');
    } else {
        $_SESSION['mensagem'] = "Erro ao deletar";
        header('Location: ../index.php');
    }
}
