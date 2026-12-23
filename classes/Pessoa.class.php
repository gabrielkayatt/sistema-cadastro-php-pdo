<?php 
    include_once 'Conexao.class.php';

    class Pessoa{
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
        public function mostraPessoas($query){
            $mostra = Conexao::getConexao()->prepare($query);
            $mostra->execute();

            // Verificar se há cadastros
            if($mostra->rowCount() <= 0){
                echo '
                <tr>
                    <td colspan="6">
                        <h5>Não há pessoas cadastradas</h5>
                    </td>
                </tr>
                ';
            }else{
                while($linha = $mostra->fetch(PDO::FETCH_ASSOC)){
                    ?>
                    <tr>
                        <td>
                            <?= $linha['id_pessoa']; ?>
                        </td>

                        <td>
                            <?= $linha['nome']; ?>
                        </td>

                        <td>
                            <?= $linha['email']; ?>
                        </td>

                        <td>
                            <?= $linha['fone']; ?>
                        </td>

                        <td>
                            <?= $linha['sexo']; ?>
                        </td>

                        <td>
                            <img src="img-peq/<?= $linha['foto']; ?>" 
                                 data-imagem = "img-grd/<?= $linha['foto']; ?>"
                                 alt="Visualizar imagem" 
                                 width="50" 
                                 class="img-lightbox"
                                 onclick="abrirLightbox(this.dataset.imagem)"
                                 style="cursor: pointer;">    
                        </td>
                    </tr>
                    <?php
                }
            }
        }




        // Método para mostrar os registros na tela inicial
        public function mostraPessoasAdmin($query){
            $mostra = Conexao::getConexao()->prepare($query);
            $mostra->execute();

            // Verificar se há cadastros
            if($mostra->rowCount() <= 0){
                echo '
                <tr>
                    <td colspan="4">
                        <h5>Não há pessoas cadastradas</h5>
                    </td>
                </tr>
                ';
            }else{
                while($linha = $mostra->fetch(PDO::FETCH_ASSOC)){
                    ?>
                    <tr>
                        <td>
                            <?= $linha['id_pessoa']; ?>
                        </td>

                        <td>
                            <?= $linha['nome']; ?>
                        </td>

                        <td>
                            <?= $linha['email']; ?>
                        </td>

                        <td>
                            <a href="altera-pessoa.php?id_pessoa=<?= $linha['id_pessoa']; ?>" class="btn-solid theme-primary">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <?php if($linha['ativo'] == 1){ ?>

                            <a href="desativa-pessoa.php?id_pessoa=<?= $linha['id_pessoa']; ?>" class="btn-solid theme-danger" 
                            onclick="return confirm('Deseja excluir esta pessoa?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>

                            <?php }else{ ?>

                            <a href="ativa-pessoa.php?id_pessoa=<?= $linha['id_pessoa']; ?>" class="btn-solid theme-success" 
                            onclick="return confirm('Deseja ativar esta pessoa?')">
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


        // Método para ativar uma pessoa
        public function ativa($id_pessoa){
            try{
                $sql = "UPDATE tab_pessoas 
                        SET ativo = 1 
                        WHERE id_pessoa = :id_pessoa";
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindValue(':id_pessoa', $id_pessoa);
                $query->execute();
                return true;
            }catch(PDOException $e){
                echo $e->getMessage();
                return false;
            }
        }




        // Método para desativar uma pessoa
        public function desativa($id_pessoa){
            try{
                $sql = "UPDATE tab_pessoas 
                        SET ativo = 0 
                        WHERE id_pessoa = :id_pessoa";
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindValue(':id_pessoa', $id_pessoa);
                $query->execute();
                return true;
            }catch(PDOException $e){
                echo $e->getMessage();
                return false;
            }
        }





        // Método para inserir uma pessoa
        public function insere($nome, $email, $fone, $sexo, $foto){
            $sql = "SELECT * FROM tab_pessoas WHERE email = :email";
            try{
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindValue(':email', $email);
                $query->execute();

                // Verifica se já existe o email cadastrado
                if($query->rowCount() > 0){
                    return 'E-mail já cadastrado!';
                }else{
                    $sql = "INSERT INTO tab_pessoas (nome, email, fone, sexo, foto, ativo) VALUES (?,?,?,?,?,1)";
                    try{
                        $query = Conexao::getConexao()->prepare($sql);
                        $query->bindValue(1, $nome);
                        $query->bindValue(2, $email);
                        $query->bindValue(3, $fone);
                        $query->bindValue(4, $sexo);
                        $query->bindValue(5, $foto);
                        $query->execute();

                        return 'Pessoa cadastrada!';
                    }catch(PDOException $e){
                        echo $e->getMessage();
                    }
                }
            }catch(PDOException $e){
                echo $e->getMessage();
            }
        }



        // Método para buscar uma pessoa pelo ID
        public function buscaPessoa($id){
            $sql = "SELECT * FROM tab_pessoas WHERE id_pessoa = :id_pessoa";
            try{
                $query = Conexao::getConexao()->prepare($sql);
                $query->execute(array(':id_pessoa' => $id));
                $linha = $query->fetch(PDO::FETCH_ASSOC);
                return $linha;

            }catch(PDOException $e){
                echo $e->getMessage();
            }
        }




        // Método para alterar uma pessoa com foto
        public function alteraComFoto($nome, $email, $fone, $sexo, $foto, $id){
            $sql = "UPDATE tab_pessoas SET nome = :nome, 
                                           email = :email, 
                                           fone = :fone, 
                                           sexo = :sexo, 
                                           foto = :foto 
                    WHERE id_pessoa = :id_pessoa";
            try{
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindParam(':nome', $nome);
                $query->bindParam(':email', $email);
                $query->bindParam(':fone', $fone);
                $query->bindParam(':sexo', $sexo);
                $query->bindParam(':foto', $foto);
                $query->bindParam(':id_pessoa', $id);
                $query->execute();
                return 'Pessoa alterada com sucesso!';

            }catch(PDOException $e){
                echo $e->getMessage();
            }
        }








        // Método para alterar uma pessoa sem foto
        public function alteraSemFoto($nome, $email, $fone, $sexo, $id){
            $sql = "UPDATE tab_pessoas SET nome = :nome, 
                                           email = :email, 
                                           fone = :fone, 
                                           sexo = :sexo 
                    WHERE id_pessoa = :id_pessoa";
            try{
                $query = Conexao::getConexao()->prepare($sql);
                $query->bindParam(':nome', $nome);
                $query->bindParam(':email', $email);
                $query->bindParam(':fone', $fone);
                $query->bindParam(':sexo', $sexo);
                $query->bindParam(':id_pessoa', $id);
                $query->execute();
                return 'Pessoa alterada com sucesso!';
                
            }catch(PDOException $e){
                echo $e->getMessage();
            }
        }






        







    }