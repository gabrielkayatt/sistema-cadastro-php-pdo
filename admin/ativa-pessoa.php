<?php 
    session_start();
    include_once 'funcoes.php';
    verifica();
    include_once '../classes/Pessoa.class.php';
    $id_pessoa = isset($_GET['id_pessoa']) ? $_GET['id_pessoa'] : null;
    $ativa = new Pessoa();
    $ativa->ativa($id_pessoa);
    header('Location: pessoas.php');
?>