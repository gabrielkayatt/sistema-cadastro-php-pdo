<?php
    include_once '../classes/Usuario.class.php';
    include_once '../includes/cabecalho.php';
    $erro = '';
    if(isset($_POST['submit'])){
        $login = $_POST['login'];
        $senha = $_POST['senha'];
        $loga = new Usuario();
        $erro = $loga->Logar($login, $senha);
    }
?>

        <div class="md:col-4 mx-auto border shadow p-5">
            <h3 class="alert theme-info">
                Acesso ao sistema
            </h3>
            <form name="form1" id="form1" method="post">
                <label for="login">Login</label>
                <input type="text" name="login"  autofocus
                       class="form-control">

                <label for="senha">Senha</label>
                <input type="password" name="senha"  
                       class="form-control">

                <button type="submit" name="submit" 
                        class="btn-solid theme-primary mt-3">
                    Entrar
                </button>

                <a href="../" class="btn-solid theme-secondary mt-3">
                    Voltar
                </a>

                <?php if(!empty($erro)){ ?>
                <div class="alert theme-secondary mt-3">
                    <i class="fa-solid fa-circle-exclamation"></i> 
                        <?= $erro; ?>
                </div>
                <?php } ?>
            </form>
        </div>
    
<?php 
    include_once '../includes/rodape.php';
?>