<?php
    include('../php/conexao.php'); 
    $usuario = $senha = "";
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

        <link rel="stylesheet" href="../css/logincadastro.css">

        <link rel="icon" href="../imgs/duck.png" type="image/x-icon">
        <title>ducktype</title>
    </head>
    <body>
        <div class="d-flex align-items-center" style="padding: 20px; padding-left: 80px;">
            <button class="botao_inicial" type="button" onclick="window.location.href='pagina_inicial.php'">
                <img src="../imgs/duck.png" style="width: 50px; height: 50px; margin-right: 10px"/>
            </button>
            <h1 class="display-6 w-100">
                <span class="nome green">duck</span><span class="nome orange">type</span>
            </h1>
        </div>

        <div class="form_login_bgd">
            <form id="form_login" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <p class="dica">Faça seu login</p>
                <hr class="linha">
                <div class="mb-3 <?php if(!empty($erro_usuario)){echo "has-error";}?>">
                    <label for="usuario" class="form_titulo col-form-label">
                        Nome de usuário ou e-mail:
                    </label>
                    <br>
                    <input required type="text" name="form_login_usuario" class="input form-control" id="email" placeholder="Nome de usuário ou e-mail" value="<?php echo $usuario ?>">
                    <div id="erro_usuario"></div>
                    <?php if (!empty($erro_usuario)): ?>
                    <span class="help-block"><?php echo $erro_usuario ?></span>
                    <?php endIf; ?>
                </div>
                            
                <div class="mb-3 <?php if(!empty($erro_senha)){echo "has-error";}?>">
                    <label for="senha" class="form_titulo col-form-label">Senha:</label>
                    <br>
                    <input required type="text" name="form_login_senha" class="input form-control" id="senha" placeholder="Senha" value="<?php echo $senha ?>">
                    <div id="erro_login_senha"></div>
                    <?php if (!empty($erro_senha)): ?>
                    <span class="help-block"><?php echo $erro_senha ?></span>
                    <?php endIf; ?>
                </div>
                            
                <div class="mb-3">
                    <button type="submit" class="acessar btn btn-outline-custom btn-sm">Acessar</button>
                </div>
            </form> 
        </div>
    </body>
</html>

<!--combinar input com bd, true=login autorizado senao erro_login_senha ok-->
