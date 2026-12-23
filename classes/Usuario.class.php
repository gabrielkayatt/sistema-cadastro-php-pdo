<?php
    include_once 'Conexao.class.php';

    class Usuario{
        // Função para logar no sistema
        public function Logar($login, $senha){
            if(empty($login) || empty($senha)){
                return 'Preencha todos os campos!';
            }

            $sql = "SELECT * FROM tab_usuarios WHERE login = ?";
            $query = Conexao::getConexao()->prepare($sql);
            $query->bindValue(1, $login);
            $query->execute();
            $dados = $query->fetch(PDO::FETCH_ASSOC);

            if(!$dados){
                return 'Usuário não encontrado!';
            }

            if($dados['ativo'] != 1){
                return 'ATENÇÃO! Usuário bloqueado';
            }

            if(!password_verify($senha, $dados['senha'])){
                return 'Senha incorreta!';
            }

            session_start();
            $_SESSION['id_usuario'] = $dados['id_usuario'];
            $_SESSION['nome'] = $dados['nome'];
            $_SESSION['login'] = $dados['login'];
            $_SESSION['nivel'] = $dados['nivel'];

            if($dados['nivel'] == 0){
                header('Location: logado.php');
            }else{
                header('Location: pessoas.php');
            }
            exit;
        }






        // Calcula a quantidade de registro por página
        public function paginacao($query, $registros_por_pagina){
            $posicao_inicial = 0;
            if(isset($_GET['pagina_no'])){
                $posicao_inicial = ($_GET['pagina_no'] -1) * $registros_por_pagina;
            }
            $query2 = $query . " limit $posicao_inicial, $registros_por_pagina";
            return $query2;
        }






        // Método para mostrar os registros na tela inicial
        public function mostraUsuariosAdmin($query){
            $mostra = Conexao::getConexao()->prepare($query);
            $mostra->execute();

            // Verificar se há cadastros
            if($mostra->rowCount() <= 0){
                echo '
                <tr>
                    <td colspan="4">
                        <h5>Não há usuários cadastradas</h5>
                    </td>
                </tr>
                ';
            }else{
                while($linha = $mostra->fetch(PDO::FETCH_ASSOC)){
                    ?>
                    <tr>
                        <td>
                            <?= $linha['id_usuario']; ?>
                        </td>

                        <td>
                            <?= $linha['nome']; ?>
                        </td>

                        <td>
                            <?= $linha['email']; ?>
                        </td>

                        <td>
                            <?= $linha['login']; ?>
                        </td>

                        <td>
                            <a href="altera-usuario.php?id_usuario=<?= $linha['id_usuario']; ?>" class="btn-solid theme-primary">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <?php if($linha['ativo'] == 1){ ?>

                            <a href="desativa-usuario.php?id_usuario=<?= $linha['id_usuario']; ?>" class="btn-solid theme-danger" 
                            onclick="return confirm('Deseja excluir este usuário?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>

                            <?php }else{ ?>

                            <a href="ativa-usuario.php?id_usuario=<?= $linha['id_usuario']; ?>" class="btn-solid theme-success" 
                            onclick="return confirm('Deseja ativar este usuário?')">
                                <i class="fa-solid fa-check"></i>
                            </a>

                            <?php } ?>
                        </td>

                        
                    </tr>
                    <?php
                }
            }
        }



        // Método para criar os links de paginação
        public function link_paginacao($query, $registros_por_pagina){
            $self = $_SERVER['PHP_SELF'];
            $mostra = Conexao::getConexao()->prepare($query);
            $mostra->execute();
            $total_registros = $mostra->rowCount();
            if($total_registros > 0){
                echo '<ul class="pagination justify-content-center">';
                $total_de_paginas = ceil($total_registros / $registros_por_pagina);
                $pagina_atual = 1;
                if(isset($_GET['pagina_no'])){
                    $pagina_atual = $_GET['pagina_no'];
                }



                // Links Primeira e Voltar
                if($pagina_atual != 1){
                    $anterior = $pagina_atual - 1;
                    echo '
                    <li class="page-item"><a href="' . $self . '?pagina_no=1" class="page-link"><i class="fas fa-angle-double-left"></i></a></li>
                    ';

                    echo '
                    <li class="page-item"><a href="' . $self . '?pagina_no=' . $anterior . '" class="page-link"><i class="fas fa-angle-left"></i></a></li>
                    ';
                }else{
                    echo '
                    <li class="page-item disabled"><a href="#" class="page-link"><i class="fas fa-angle-double-left"></i></a></li>
                    ';

                    echo '
                    <li class="page-item disabled"><a href="#" class="page-link"><i class="fas fa-angle-left"></i></a></li>
                    ';
                }






                // Links das páginas centrais
                for($i = max(1, $pagina_atual - 1); 
                    $i <= min($pagina_atual + 1, $total_de_paginas); 
                    $i++){
                    if($i == $pagina_atual){
                        echo '
                        <li class="page-item active">
                        <a href="'.$self.'?pagina_no='.$i.'"
                           class="page-link">'.$i.'</a></li>
                        ';
                    }else{
                        echo '
                        <li class="page-item">
                        <a href="'.$self.'?pagina_no='.$i.'"
                           class="page-link">'.$i.'</a></li>
                        ';
                    }
                }





                // Links Próxima e Última
                if($pagina_atual != $total_de_paginas){
                    $proxima = $pagina_atual + 1;
                    echo '
                    <li class="page-item">
                        <a href="'.$self.'?pagina_no='.$proxima.'" 
                           class="page-link"><i class="fas fa-angle-right"></i>
                        </a>
                    </li>
                    ';

                    echo '
                    <li class="page-item">
                        <a href="'.$self.'?pagina_no='.$total_de_paginas.'" 
                           class="page-link"><i class="fas fa-angle-double-right"></i>
                        </a>
                    </li>
                    ';
                }else{
                    echo '
                    <li class="page-item disabled">
                        <a href="#" 
                           class="page-link"><i class="fas fa-angle-right"></i>
                        </a>
                    </li>
                    ';

                    echo '
                    <li class="page-item disabled">
                        <a href="#" 
                           class="page-link"><i class="fas fa-angle-double-right"></i>
                        </a>
                    </li>
                    ';
                }
                echo '</ul>';
            }
        }






        // Método para inserir um usuário
        public function insere($nome, $email, $login, $nivel){
            $sql = "SELECT * FROM tab_usuarios WHERE login = :login or email = :email";
            try{
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindValue(':login', $login);
                $query->bindValue(':email', $email);
                $query->execute();

                // Verifica se já existe o email cadastrado
                if($query->rowCount() > 0){
                    return 'E-mail ou Login já cadastrado!';
                }else{
                    $senha = password_hash('123', PASSWORD_BCRYPT);
                    $sql = "INSERT INTO tab_usuarios (nome, email, login, senha, nivel, ativo) VALUES (?,?,?,?,?,1)";
                    try{
                        $query = Conexao::getConexao()->prepare($sql);
                        $query->bindValue(1, $nome);
                        $query->bindValue(2, $email);
                        $query->bindValue(3, $login);
                        $query->bindValue(4, $senha);
                        $query->bindValue(5, $nivel);
                        $query->execute();

                        return 'Usuário cadastrado!';
                    }catch(PDOException $e){
                        echo $e->getMessage();
                    }
                }
            }catch(PDOException $e){
                echo $e->getMessage();
            }
        }







        // Método para buscar um usuário pelo ID
        public function buscaUsuario($id){
            $sql = "SELECT * FROM tab_usuarios WHERE id_usuario = :id_usuario";
            try{
                $query = Conexao::getConexao()->prepare($sql);
                $query->execute(array(':id_usuario' => $id));
                $linha = $query->fetch(PDO::FETCH_ASSOC);
                return $linha;

            }catch(PDOException $e){
                echo $e->getMessage();
            }
        }







        // Método para alterar um usuário
        public function altera($nome, $email, $login, $nivel, $id){
            $sql = "UPDATE tab_usuarios SET nome = :nome, 
                                            email = :email, 
                                            login = :login, 
                                            nivel = :nivel 
                    WHERE id_usuario = :id_usuario";
            try{
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindParam(':nome', $nome);
                $query->bindParam(':email', $email);
                $query->bindParam(':login', $login);
                $query->bindParam(':nivel', $nivel);
                $query->bindParam(':id_usuario', $id);
                $query->execute();
                return 'Usuário alterado com sucesso!';
                
            }catch(PDOException $e){
                echo $e->getMessage();
            }
        }






        // Método para ativar um usuário
        public function ativa($id_usuario){
            try{
                $sql = "UPDATE tab_usuarios 
                        SET ativo = 1 
                        WHERE id_usuario = :id_usuario";
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindValue(':id_usuario', $id_usuario);
                $query->execute();
                return true;
            }catch(PDOException $e){
                echo $e->getMessage();
                return false;
            }
        }






        // Método para desativar um usuário
        public function desativa($id_usuario){
            try{
                $sql = "UPDATE tab_usuarios 
                        SET ativo = 0 
                        WHERE id_usuario = :id_usuario";
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindValue(':id_usuario', $id_usuario);
                $query->execute();
                return true;
            }catch(PDOException $e){
                echo $e->getMessage();
                return false;
            }
        }





    }
?>