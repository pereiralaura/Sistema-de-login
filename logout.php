<?php
// Encerra a sessão

session_start();
session_unset();
session_destroy();

//Direciona o usuário para a página de login
header('Location: index.php');
