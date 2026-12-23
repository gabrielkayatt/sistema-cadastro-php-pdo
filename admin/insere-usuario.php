<?php 
    session_start();
    include_once 'funcoes.php';
    verifica();
    nivel();
    include_once '../includes/cabecalho.php';
    include_once '../classes/Usuario.class.php';
    include_once '../classes/Image.class.php';
    $mensagem = '';

    if(isset($_POST['salvar'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $login = $_POST['login'];
        $nivel = $_POST['nivel'];

        if(empty($nome) || empty($email) || 
           empty($login) || $nivel == 'selecione'){
            echo '
            <script>
                alert("Preencha todos os campos!");
            </script>
            ';
        }else{
            $envia = new Usuario();
            $mensagem = $envia->insere($nome, $email, $login, $nivel);
        }
    }
?>

    <h5 class="alert theme-primary">
        <i class="fa-solid fa-user"></i> Insere usuário
    </h5>
    
    <?php if(!empty($mensagem)){ ?>
        <div class="alert theme-secondary mt-3">
            <i class="fa-solid fa-circle-exclamation"></i> 
                <?= $mensagem; ?>
        </div>
    <?php } ?>   
    

    <form name="form1" id="form1" style="clear: both;" method="post"
          enctype="multipart/form-data">
        <div class="row">
            <div class="md:col-6">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" 
                    class="form-control" autofocus>
            </div>

            <div class="md:col-6">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" 
                    class="form-control">
            </div>
        </div>




        <div class="row">
            <div class="md:col-6">
                <label for="login">Login</label>
                <input type="text" name="login" id="login" 
                    class="form-control">
            </div>

            <div class="md:col-6">
                <label for="nivel">Nível do usuário</label>
                <select name="nivel" id="nivel" class="form-control">
                    <option value="selecione">Selecione</option>
                    <option value="0">Administrador</option>
                    <option value="1">Usuário comum</option>
                </select>
            </div>
        </div>

        <button type="submit" name="salvar" id="salvar" 
                class="btn-solid theme-primary mt-3">
            <i class="fa-solid fa-floppy-disk"></i> Salvar
        </button>

        <a href="usuarios.php" 
               class="btn-solid theme-secondary mt-3">
            <i class="fa-solid fa-angles-left"></i> Voltar
        </a>
    </form>

<?php 
    include_once '../includes/rodape.php';
?>