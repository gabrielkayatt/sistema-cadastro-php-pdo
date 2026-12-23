<?php
    class Conexao{
        // Armazena a instância única da conexão com o BD,
        // propriedade estática
        private static $connect;
        // Método estático público, usado para obter uma conexão
        // com o BD
        public static function getConexao(){
            // Verifica se a propriedade estática ainda não foi
            // inicializada
            if(!isset(self::$connect)){
                // Criando uma instância da classe PDO
                self::$connect = new PDO(
                    'mysql:host=localhost;dbname=cadastro;charset=utf8mb4',
                    'seu_usuario',
                    'sua_senha');
                // Retorna a instância da conexão
                return self::$connect;
            }else{
                return self::$connect;
            }
        }
    }
