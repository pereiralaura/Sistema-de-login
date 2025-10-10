<?php
//Mensagem
require_once 'includes/message.php';

//Header
require_once('includes/header.php');

//Conexão
require_once 'php_action/db_connect.php';

?>

<!-- Criação da tabela exibida -->
<div class="row">
    <div class="col s12 m6 push-m3">
        <h3 class="light">Clientes</h3>
        <table class="striped">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Sobrenome</th>
                    <th>Email</th>
                    <th>Idade</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //Consulta para trazer os dados do banco de dados
                $sql = "SELECT * FROM clientes";
                $resultado = mysqli_query($connect, $sql);

                if (mysqli_num_rows($resultado) > 0) {


                    //Enquanto $resultado receber dados, vai armazenar em um array e colocar na variável $dados
                    while ($dados = mysqli_fetch_array($resultado)) { ?>
                        <tr>
                            <td><?php echo $dados['nome']; ?></td>
                            <td><?php echo $dados['sobrenome']; ?></td>
                            <td><?php echo $dados['email']; ?></td>
                            <td><?php echo $dados['idade']; ?></td>
                            <td><a href="editar.php?id=<?php echo $dados['id']; ?>" class="btn-floating orange"> <i class="material-icons">edit</i></a></td>

                            <td><a href="#modal <?php echo $dados['id']; ?>" class="btn-floating red modal-trigger"> <i class="material-icons">delete</i></a></td>

                            <!-- Estrutura do modal deletar-->
                            <div id="modal <?php echo $dados['id']; ?>" class="modal">
                                <div class="modal-content">
                                    <h4>Opa!</h4>
                                    <p>Tem certeza que deseja deletar esse cliente?</p>
                                </div>
                                <div class="modal-footer">
                                    <!-- Deletar -->
                                    <form action="php_action/delete.php" method="POST">
                                        <input type="hidden" name="id" value="<?php echo $dados['id']; ?>">

                                        <button type="submit" name="btn-deletar" class="btn red">Sim, quero deletar</button>

                                        <a href="#!" class="modal-close waves-effect waves-green btn-flat">Cancelar</a>
                                    </form>
                                </div>
                            </div>

                        </tr>
                    <?php };
                    // Se não houver dados no banco de dados, vai atribuir "-" para cada campo da tabela 
                } else { ?>
                    <tr>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                <?php }; ?>

                <!-- Exibir em tabela os dados registrados no banco de dados -->

            </tbody>
        </table>
        <br>
        <a href="adicionar.php" class="btn">Adicionar cliente</a>
    </div>
</div>

<?php
//Footer
include_once('includes/footer.php');
?>