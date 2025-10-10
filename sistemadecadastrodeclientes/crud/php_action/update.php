<?php
//Inicia a sessão
session_start();

//Requisição do arquivo que faz conexão com o banco de dados
require_once 'db_connect.php';

//Função para limpar os dados
function clear($input)
{
    global $connect;
    // Para se proteger contra ataques de SQL Injection
    $var = mysqli_escape_string($connect, $input);
    // Para se proteger de ataques XSS (Cross Site Scripting)
    $var = htmlspecialchars($var);
    return $var;
}

//Se existe na variável o botão editar então vai executar:
if (isset($_POST['btn-editar'])) {

    //Pega os dados do formulário e atribui para as variáveis.
    //Usa a função 'clear' para proteger de ataques
    $nome = clear($_POST['nome']);
    $sobrenome = clear($_POST['sobrenome']);
    $email = clear($_POST['email']);
    $idade = clear($_POST['idade']);

    $id = clear($_POST['id']);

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
