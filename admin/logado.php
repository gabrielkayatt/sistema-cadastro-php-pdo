<?php 
    session_start();
    include_once 'funcoes.php';
    verifica();
    nivel();
    include_once '../includes/cabecalho.php';
?>

    <h5 class="alert theme-primary d-flex 
               justify-content-between 
               align-items-center">
        Olá, <?= $_SESSION['nome']; ?>, seja bem vindo(a) ao site!

        <a href="logoff.php" class="btn-solid theme-danger 
                                    btn-sm">
            <i class="fa-solid fa-right-from-bracket"></i> Sair
        </a>
    </h5>

    <div class="row row-cols-1 md:row-cols-2 g-5">
        <div class="col">
            <div class="card h-100">
            <img src="imagens/pessoas.jpg" class="card-img-top" alt="...">
            <div class="card-body">
                <h4 class="card-title">Cadastro de Pessoas</h4>
                <p class="card-text">
                    <a href="pessoas.php" class="btn-solid theme-primary">
                        Acessar
                    </a>
                </p>
            </div>
            </div>
        </div>


        <div class="col">
            <div class="card h-100">
            <img src="imagens/usuarios.jpg" class="card-img-top" alt="...">
            <div class="card-body">
                <h4 class="card-title">Cadastro de Usuários</h4>
                <p class="card-text">
                    <a href="usuarios.php" class="btn-solid theme-primary">
                        Acessar
                    </a>
                </p>
            </div>
            </div>
        </div>
    </div>

<?php 
    include_once '../includes/rodape.php';
?>