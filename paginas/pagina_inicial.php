<?php 
    require('../banco_dados/credentials.php');
    $conn = mysqli_connect($servername,$username,$password,$dbname);

    if(!$conn){
        die('problemas ao conectar com o banco de dados' . mysqli_connect_error());
    }

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $nome = mysqli_real_escape_string($conn,$_POST["form_cadastro_usuario"]);
        $email = mysqli_real_escape_string($conn,$_POST["form_cadastro_email"]);
        $senha = mysqli_real_escape_string($conn,$_POST["form_cadastro_senha"]);
    
        $sql = "insert into usuario (nome, email, senha) values ('$nome', '$email', '$senha');";
    
        if(!mysqli_query($conn,$sql)){
          die('problemas ao realizar cadastro' . mysqli_error($conn));
        } 
      
    }

    function verifica_campo($texto){
        $texto = trim($texto);
        $texto = stripslashes($texto);
        $texto = htmlspecialchars($texto);
        return $texto;
      }
      
      $usuario = "";
      $email = "";
      $senha = "";
      $erro = false;
      $erro_cadastro_usuario = "";
      $erro_cadastro_email = "";
      $erro_cadastro_senha = "";
      if($_SERVER['REQUEST_METHOD'] == "POST"){
        if (empty($_POST["form_cadastro_usuario"])) {
            $erro_cadastro_usuario = "O campo nome é obrigatório" . "<br>";
            $erro = true;
        } else {
            $nome = verifica_campo($_POST['form_cadastro_usuario']);
        }

        if (empty($_POST["form_cadastro_email"])) {
            $erro_cadastro_email = "O campo e-mail é obrigatório" . "<br>";
            $erro = true;
        } else {
            $email = verifica_campo($_POST['form_cadastro_email']);
        }
        
        if (empty($_POST["form_cadastro_senha"])) {
            $erro = true;
        } else {
            $email = verifica_campo($_POST['form_cadastro_senha']);
        }
      }

    $sql = "select * from usuario;";
    $result = mysqli_query($conn,$sql);

    if(!$result){
        die('problemas ao verificar cadastro' . mysqli_error($conn));
    }

  mysqli_close($conn);  
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
                
        <link type="text/css" rel="stylesheet" href="../css/estilo.css">
        
        <title>DuckType</title>
    </head>
    <body>
        <div class="titulo d-flex align-items-center" style="padding: 20px; padding-left: 80px;">
            <img src="imgs/duck.png" style="width: 50px; height: 50px; margin-right: 10px"/>
            <h1 class="display-6 w-50 h-10">ducktype</h1>
            <div class="container text-end">
                <button type="button" class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                <button type="button" class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#cadastroModal">Criar conta</button>
            </div>
        </div>

        <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="loginModalLabel">Faça seu login</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <span id="msg-erro-login"></span>
                            <div class="mb-3">
                                <label for="email" class="col-form-label">Nome de usuário ou e-mail:</label>
                                <input type="text" name="form_login_usuario" class="form-control" id="email" placeholder="Nome de usuário ou e-mail">
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="col-form-label">Senha:</label>
                                <input type="text" name="form_login_senha" class="form-control" id="senha" placeholder="Senha">
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-outline-custom btn-sm">Acessar</button>
                            </div>
                        </form>                  
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="cadastroModal" tabindex="-1" aria-labelledby="cadastroModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="cadastroModalLabel">Faça seu cadastro</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="POST">
                            <span id="msg-erro-cadastro"></span>
                            <div class="mb-3">
                                <label for="usuario" class="col-form-label">Nome de usuário:</label>
                                <input type="text" name="form_cadastro_usuario" class="form-control" id="usuario" placeholder="Nome de usuário" value="<?php echo $usuario ?>"> <br> <?php if($erro && !empty($erro_cadastro_usuario)) echo $erro_cadastro_usuario; ?>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="col-form-label">E-mail:</label>
                                <input type="text" id="email" name="form_cadastro_email" class="form-control" placeholder="name@example.com" value="<?php echo $email?>"> <br> <?php if($erro && !empty($erro_cadastro_email)) echo $erro_cadastro_email; ?>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="col-form-label">Verificar e-mail:</label>
                                <input type="text" name="form_cadastro_confirm_email" class="form-control" id="confirm_email" placeholder="name@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="col-form-label">Senha:</label>
                                <input type="text" name="form_cadastro_senha" class="form-control" id="senha" placeholder="Senha" value="<?php echo $senha ?>"> <br> <?php if($erro && !empty($erro_cadastro_senha)) echo $erro_cadastro_senha; ?>
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="col-form-label">Confirmar senha:</label>
                                <input type="text" name="form_cadastro_confirm_senha" class="form-control" id="confirm_senha" placeholder="Confirme sua senha">
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-outline-custom btn-sm">Acessar</button>
                            </div>
                        </form>                  
                    </div>
                </div>
            </div>
        </div>

        <div class="botao_jogar text-center">
            <div class="principal">
                <p>jogar</p>
            </div>
            <div>
            <div>
                <p class="jogar text-uppercase" style="color: orange; font-family: cursive; font-size: xx-large; width: 500px; height: 80px; margin-left: 520px; padding-top: 20px;"> pressione para jogar!</p>
            </div>
            <div>
                <button class="botao_jogo text-uppercase" type="button" style="background-color: white; font-family: cursive; font-size: xx-large; width: 200px; height: 80px; border: none; margin-bottom: 50vh;" onclick="window.location.href='jogo.html'">
                    <img class="alvo" src="imgs/alvopato.png" style="width: 100px; height: 100px;">
                </button> 
            </div>
            </div>
        </div>
     

        <footer class="footer text-center py-3 border-top navbar-fixed-bottom">
            <p>Desenvolvido por Maria Tereza Frank e Nathieli Leal &copy; 2023</p>
        </footer>
              
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
        <script src="../js/custom.js"></script>
    </body>
</html>
