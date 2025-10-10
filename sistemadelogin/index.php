<?php
//Conexão
require_once 'db_connect.php';

//Sessão
session_start();

//Se existir o índice 'btn-entrar' na varíavel 'POST', pega as informações que o usuário digitou e valida
if (isset($_POST['btn-entrar'])) {
    $erros = array();
    $login = mysqli_escape_string($connect, $_POST['login']);
    $senha = mysqli_escape_string($connect, $_POST['senha']);

    // Se o login ou a senha estiver vazios, atribuir ao array 'Erros'
    // Se não, verifica se o que foi registrado existe na base de dados
    if (empty($login) or empty($senha)) {
        $erros[] = "<li> O campo login/senha precisa ser preenchido </li>";
    } else {
        $sql = "SELECT login FROM usuarios WHERE login = '$login'";
        $resultado = mysqli_query($connect, $sql);

        // Se o resultado for maior que 0, valida se 'login' e 'senha' conferem com o do bnc de dados;
        if (mysqli_num_rows($resultado) > 0) {
            $senha = md5($senha); //criptografa a senha

            $sql = "SELECT * FROM usuarios  WHERE login = '$login' AND senha = '$senha'";
            $resultado = mysqli_query($connect, $sql);

            // Se o resultado for igual a 1, converte o 'resultado' feito no bnc de dados em array e atribui a 'dados', inicia uma sessão e direciona o usuário para uma página;
            if (mysqli_num_rows($resultado) == 1) {
                $dados = mysqli_fetch_array($resultado);
                mysqli_close($connect);
                $_SESSION['logado'] = true;
                $_SESSION['id_usuario'] = $dados['id'];
                header('Location: home.php');
            } else {
                $erros[] = "<li> Usuário e senha não conferem";
            }
        } else {
            $erros[] = "<li> Usuário inexistente </li>";
        }
    };
}
?>

<!-- Formulário de login-->
<html>

<head>
    <title>Login</title>
    <meta charset="utf-8">
</head>

<body>
    <h1> Login </h1>
    <?php
    // Se a variável 'erros' não estiver vazia, exibe cada erro;
    if (!empty($erros)) {
        foreach ($erros as $erro) {
            echo $erro;
        }
    }
    ?>
    <hr>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        Login: <input type="text" name="login"><br>
        Senha: <input type="password" name="senha"><br>
        <button type="submit" name="btn-entrar"> Entrar </button>
    </form>
</body>

</html>