<?php 
    session_start();
    include_once 'funcoes.php';
    verifica();
    include_once '../includes/cabecalho.php';
    include_once '../classes/Pessoa.class.php';
?>

    <h5 class="alert theme-primary d-flex justify-content-between align-items-center">
        Cadastro de pessoas

        <a href="logoff.php" class="btn-solid theme-danger btn-sm">
            <i class="fa-solid fa-right-from-bracket"></i> Sair
        </a>
    </h5>

    <a href="insere-pessoa.php" class="btn-solid theme-success mb-3">
        <i class="fa-regular fa-file"></i> Nova pessoa
    </a>

    <?php 
        if($_SESSION['nivel'] == 0){
    ?>
    <a href="logado.php" class="btn-solid theme-secondary mb-3 mx-3" style="float: right">
        <i class="fa-solid fa-angles-left"></i> Voltar
    </a>
    <?php
        }
    ?>

    <table class="table table-bordered table-striped table-hover">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
                <?php 
                    $query = "SELECT * FROM tab_pessoas where ";
                    // Quantidade de registros por página
                    $registros_por_pagina = 2;

                    $mostrar = new Pessoa();
                    $novaQuery = $mostrar->paginacao($query, $registros_por_pagina);
                    $mostrar->mostraPessoasAdmin($novaQuery);
                ?>
                <tr>
                    <td colspan="4">
                        <div class="text-center">
                            <?php 
                            $mostrar->link_paginacao($query, $registros_por_pagina);
                            ?>
                        </div>
                    </td>
                </tr>
            </table>

<?php 
    include_once '../includes/rodape.php';
?>