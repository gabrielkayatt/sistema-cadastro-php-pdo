<?php 
    session_start();
    include_once 'funcoes.php';
    verifica();
    nivel();
    include_once '../includes/cabecalho.php';
    include_once '../classes/Usuario.class.php';
?>

    <h5 class="alert theme-primary d-flex justify-content-between align-items-center">
        Cadastro de usuários

        <a href="logoff.php" class="btn-solid theme-danger btn-sm">
            <i class="fa-solid fa-right-from-bracket"></i> Sair
        </a>
    </h5>

    <a href="insere-usuario.php" class="btn-solid theme-success mb-3">
        <i class="fa-regular fa-file"></i> Novo usuário
    </a>

    <a href="logado.php" class="btn-solid theme-secondary mb-3 mx-3" style="float: right">
        <i class="fa-solid fa-angles-left"></i> Voltar
    </a>

    <table class="table table-bordered table-striped table-hover">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Login</th>
                    <th>Ações</th>
                </tr>
                <?php 
                    $query = "SELECT * FROM tab_usuarios";
                    // Quantidade de registros por página
                    $registros_por_pagina = 2;

                    $mostrar = new Usuario();
                    $novaQuery = $mostrar->paginacao($query, $registros_por_pagina);
                    $mostrar->mostraUsuariosAdmin($novaQuery);
                ?>
                <tr>
                    <td colspan="5">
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