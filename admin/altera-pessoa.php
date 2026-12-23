<?php 
    session_start();
    include_once 'funcoes.php';
    verifica();
    include_once '../includes/cabecalho.php';
    include_once '../classes/Pessoa.class.php';
    include_once '../classes/Image.class.php';
    $mensagem = '';
    $id = isset($_GET['id_pessoa']) ? $_GET['id_pessoa'] : '';
    $busca = new Pessoa();
    extract($busca->buscaPessoa($id));

    if(isset($_POST['alterar'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $fone = $_POST['fone'];
        $sexo = $_POST['sexo'] ?? '';
        $trocar = $_POST['trocar'];
        if($trocar == 'sim'){
            $foto = $_FILES['foto']['name'];

            if(empty($nome) || empty($email) || 
            empty($fone) || empty($sexo) || 
            empty($_FILES['foto']['name'])){
                echo '
                <script>
                    alert("Preencha todos os campos!");
                </script>
                ';
            }else{
                // Criar os caminhos para as imagens
                $img_grd = '../img-grd/'.$foto;
                $img_peq = '../img-peq/'.$foto;

                // Copia a imagem original para a pasta img-grd
                move_uploaded_file($_FILES['foto']['tmp_name'], $img_grd);

                // Instanciar o objeto de imagem
                $img = new Image();

                // Redimensionar a imagem
                $imgPointer = $img->prepareImage($img_grd);
                $img->prepareResize($imgPointer, 50, 50);
                $resultado = $img->createThumbNail($imgPointer, $img_peq);

                // Se tudo der certo
                if($resultado){
                    $envia = new Pessoa();
                    $mensagem = $envia->alteraComFoto($nome, $email, $fone, $sexo, $foto, $id);
                }
            }
        }else{
            if(empty($nome) || empty($email) || 
            empty($fone) || empty($sexo)){
                echo '
                <script>
                    alert("Preencha todos os campos!");
                </script>
                ';
            }else{
                $envia = new Pessoa();
                $mensagem = $envia->alteraSemFoto($nome, $email, $fone, $sexo, $id);
            }
        }
        
    }
?>

    <h5 class="alert theme-primary">
        <i class="fa-solid fa-pen"></i> Altera pessoa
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
                    class="form-control" autofocus 
                    value="<?= $nome; ?>">
            </div>

            <div class="md:col-6">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" 
                    class="form-control" 
                    value="<?= $email; ?>">
            </div>
        </div>




        <div class="row">
            <div class="md:col-6">
                <label for="fone">Fone</label>
                <input type="text" name="fone" id="fone" 
                    class="form-control" 
                    value="<?= $fone; ?>">
            </div>

            <div class="md:col-6">
                <label for="sexo" class="mb-3">Sexo</label><br>
                <input type="radio" name="sexo" 
                       id="masculino" value="masculino"
                       <?= ($sexo == 'masculino') ? 'checked' : ''; ?>> Masculino
                <input type="radio" name="sexo" 
                       id="feminino" value="feminino" 
                       <?= ($sexo == 'feminino') ? 'checked' : ''; ?>> Feminino
            </div>
        </div>

        <div class="row">
            <div class="md:col-6" id="campo-foto">
                <label for="foto">Foto</label>
                <input type="file" name="foto" id="foto"
                   class="form-control">
            </div>

            <div class="md:col-6">
                Foto atual: <img src="../img-peq/<?= $foto; ?>" alt="" width="50"> 
                Trocar foto? 
                <input type="radio" value="sim" name="trocar"checked> Sim 
                <input type="radio" value="não" name="trocar" > Não 
            </div>
        </div>
        

        <button type="submit" name="alterar" id="alterar" 
                class="btn-solid theme-primary mt-3">
            <i class="fa-solid fa-pen"></i> Alterar
        </button>

        <a href="pessoas.php" 
               class="btn-solid theme-secondary mt-3">
            <i class="fa-solid fa-angles-left"></i> Voltar
        </a>
    </form>

<?php 
    include_once '../includes/rodape.php';
?>