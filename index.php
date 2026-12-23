<?php 
    include_once 'classes/Pessoa.class.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD com BD</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>

    <!-- Font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- CSS personalizado -->
    <style>
        #lightbox{
            display: flex;
            position: fixed;
            z-index: 999;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        #lightbox.ativo{
            opacity: 1;
            visibility: visible;
        }
        #imagem-ampliada{
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }
        .fechar{
            position: absolute;
            top: 15px;
            right: 30px;
            color: white;
            font-size: 40px;
            cursor: pointer;
        }
    </style>

</head>
<body>
    <main class="container mt-3">
        <h3 class="alert theme-primary">
            Sistema de cadastro de pessoas
        </h3>
        <div>
            <table class="table table-bordered table-striped table-hover">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Fone</th>
                    <th>Sexo</th>
                    <th>Foto</th>
                </tr>
                <?php 
                    $query = "SELECT * FROM tab_pessoas WHERE ativo = 1";
                    // Quantidade de registros por página
                    $registros_por_pagina = 2;

                    $mostrar = new Pessoa();
                    $novaQuery = $mostrar->paginacao($query, $registros_por_pagina);
                    $mostrar->mostraPessoas($novaQuery);
                ?>
                <tr>
                    <td colspan="6">
                        <div class="text-center">
                            <?php 
                            $mostrar->link_paginacao($query, $registros_por_pagina);
                            ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </main>

    <div id="lightbox" onclick="fecharLightbox()">
        <span class="fechar">&times;</span>
        <img id="imagem-ampliada">
    </div>

    <script>
        function abrirLightbox(imagem){
            document.getElementById('imagem-ampliada').src = imagem;
            document.getElementById('lightbox').classList.add('ativo');
        }

        function fecharLightbox(){
            document.getElementById('lightbox').classList.remove('ativo');
        }
    </script>
</body>
</html>