<?php 
    session_start();
    include_once 'funcoes.php';
    verifica();
    nivel();
    include_once '../classes/Usuario.class.php';
    $id_usuario = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : null;
    $ativa = new Usuario();
    $ativa->ativa($id_usuario);
    header('Location: usuarios.php');
?>