<?php 
    function verifica(){
        if(!isset($_SESSION['id_usuario'])){
            header('Location: ./');
        }
    }

    function nivel(){
        if($_SESSION['nivel'] != 0){
            header('Location: pessoas.php');
        }
    }
?>