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
        <title>Jogo de digitacao</title>
    </head>
    <body class="bg-dark" style="padding-bottom: 100px;">
        <div class="titulo d-flex align-items-center text-uppercase" style="padding: 20px; padding-left: 80px;">
            <img src="imgs/keyboard icon.png" style="width: 50px; height: 50px; margin-right: 10px"/>
            <h1 class="display-6 w-50 h-10">jogo de digitação</h1>
            <div class="container text-end">
                <button type="button" class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#loginModal">Acessar</button>
                <button type="button" class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#cadastroModal">Criar conta</button>
            </div>
        </div>

        <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content bg-dark">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5 text-white" id="loginModalLabel">Faça seu login</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <span id="msg-erro-login"></span>
                            <div class="mb-3">
                                <label for="email" class="col-form-label text-white">Nome de usuário ou e-mail:</label>
                                <input type="text" name="form_login_usuario" class="form-control" id="email" placeholder="Nome de usuário ou e-mail">
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="col-form-label text-white">Senha:</label>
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
                <div class="modal-content bg-dark">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5 text-white" id="cadastroModalLabel">Faça seu cadastro</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="POST">
                            <span id="msg-erro-cadastro"></span>
                            <div class="mb-3">
                                <label for="usuario" class="col-form-label text-white">Nome de usuário:</label>
                                <input type="text" name="form_cadastro_usuario" class="form-control" id="usuario" placeholder="Nome de usuário">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="col-form-label text-white">E-mail:</label>
                                <input type="text" name="form_cadastro_email" class="form-control" id="email" placeholder="name@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="col-form-label text-white">Verificar e-mail:</label>
                                <input type="text" name="form_cadastro_confirm_email" class="form-control" id="confirm_email" placeholder="name@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="col-form-label text-white">Senha:</label>
                                <input type="text" name="form_cadastro_senha" class="form-control" id="senha" placeholder="Senha">
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="col-form-label text-white">Confirmar senha:</label>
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
        
        <footer class="footer text-center py-3 border-top navbar-fixed-bottom">
            <p>Desenvolvido por Maria Tereza Frank e Nathieli Leal &copy; 2023</p>
        </footer>
              
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
        <script src="../js/custom.js"></script>
    </body>
</html>
