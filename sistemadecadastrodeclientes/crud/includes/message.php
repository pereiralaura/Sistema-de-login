<?php

session_start();

// Valida se existir a sessão mensagem ele vai exibir a mensagem
if (isset($_SESSION['mensagem'])) { ?>

    <!-- Mensagem usando o 'toast' do 'materialize' -->
    <script>
        window.onload = function() {
            M.toast({
                html: '<?php echo $_SESSION['mensagem']; ?>'
            })
        }
    </script>

<?php
}

//Destroi a sessão
session_unset();
?>