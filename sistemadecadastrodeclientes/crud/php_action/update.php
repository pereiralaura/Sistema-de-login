<?php
//Inicia a sessão
session_start();


//Requisição do arquivo que faz conexão com o banco de dados
require_once 'db_connect.php';

//Se existe na variável o botão editar então vai executar:
if (isset($_POST['btn-editar'])) {

    //Pega os dados do formulário e atribui para as variáveis.
    //Protege antes contra ataques de SQL e passa a conexão que está sendo usada como parametro para entender como fazer o escape correto)
    $nome = mysqli_escape_string($connect, $_POST['nome']);
    $sobrenome = mysqli_escape_string($connect, $_POST['sobrenome']);
    $email = mysqli_escape_string($connect, $_POST['email']);
    $idade = mysqli_escape_string($connect, $_POST['idade']);

    $id = mysqli_escape_string($connect, $_POST['id']);

    //Atualiza os dados e atribui a variável '$sql'
    $sql = "UPDATE clientes SET nome = '$nome', sobrenome = '$sobrenome', email = '$email', idade = '$idade' WHERE id = '$id'";

    //Verifica se a requisição foi executada e direciona para a página 'index'. Se for true, passa uma mensagem de sucesso. Caso contrário, passa uma mensagem de erro.
    if (mysqli_query($connect, $sql)) {
        $_SESSION['mensagem'] = "Atualizado com sucesso!";
        header('Location: ../index.php');
    } else {
        $_SESSION['mensagem'] = "Erro ao atualizar";
        header('Location: ../index.php');
    }
}
