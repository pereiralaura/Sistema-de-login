<?php
//Inicia a sessão
session_start();


//Requisição do arquivo que faz conexão com o banco de dados
require_once 'db_connect.php';

//Se existe na variável o botão cadastrar então vai executar:
if (isset($_POST['btn-cadastrar'])) {

    //Pega os dados do formulário e atribui para as variáveis.
    //Protege antes contra ataques de SQL e passa a conexão que está sendo usada como parametro para entender como fazer o escape correto)
    $nome = mysqli_escape_string($connect, $_POST['nome']);
    $sobrenome = mysqli_escape_string($connect, $_POST['sobrenome']);
    $email = mysqli_escape_string($connect, $_POST['email']);
    $idade = mysqli_escape_string($connect, $_POST['idade']);

    //Insere os dados na tabela clientes do banco de dados
    $sql = "INSERT INTO clientes (nome, sobrenome, email, idade) VALUES ('$nome', '$sobrenome', '$email', '$idade')";

    //Verifica se a requisição foi executada e direciona para a página 'index'. Se for true, passa uma mensagem de sucesso. Caso contrário, passa uma mensagem de erro.
    if (mysqli_query($connect, $sql)) {
        $_SESSION['mensagem'] = "Cadastrado com sucesso!";
        header('Location: ../index.php');
    } else {
        $_SESSION['mensagem'] = "Erro ao cadastrar";
        header('Location: ../index.php');
    }
}
