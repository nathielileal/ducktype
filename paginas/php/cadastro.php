<?php
    //require('php/conexao.php'); 
    $email = $senha = $nome ="";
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
    <div id="blocao">
        <div class="d-flex align-items-center" style="padding: 20px; padding-left: 80px;">
            <button class="botao_inicial" type="button" onclick="window.location.href='pagina_inicial.php'">
                <img src="../imgs/duck.png" style="width: 50px; height: 50px; margin-right: 10px"/>
            </button>
            <h1 class="display-6 w-100">
                <span class="nome green">duck</span><span class="nome orange">type</span>
            </h1>
        </div>

        <div class="form_cadastro_bgd">
            <form id="form_cadastro" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <p class="dica">Faça seu cadastro</p>
                <hr class="linha">
                <span id="msg-erro-cadastro"></span>
                
                <div class="mb-2 <?php if(!empty($erro_nome)){echo "has-error";}?>">
                    <label for="nome" class="form_titulo col-form-label">Nome de usuário:</label>
                    <input required type="text" class="input form-control" id="nome" name="form_cadastro_nome" placeholder="Nome de usuário" value="<?php echo $nome ?>">
                    <div id="erro_nome">

                    </div>
                    <?php if (!empty($erro_nome)): ?>
                        <span class="help-block"><?php echo $erro_nome ?></span>
                    <?php endIf; ?>
                </div>
                
                <div class="mb-3 <?php if(!empty($erro_email)){echo "has-error";}?>">
                    <label for="email" class="form_titulo col-form-label">E-mail:</label>
                    <input required type="text" id="email" class="input form-control" name="form_cadastro_email" placeholder="name@example.com" value="<?php echo $email?>"> 
                    <div id="erro_email">

                    </div>
                    <?php if (!empty($erro_email)): ?>
                        <span class="help-block"><?php echo $erro_email ?></span>
                    <?php endIf; ?>
                </div>
                
                <div class="mb-3 <?php if(!empty($erro_senha)){echo "has-error";}?>">
                    <label for="senha" class="form_titulo col-form-label">Senha:</label>
                    <input required type="text" id="senha" name="form_cadastro_senha" class="form-control" placeholder="Senha" value="<?php echo $senha ?>"> 
                    <div id="erro_senha">

                    </div>
                    <?php if (!empty($erro_senha)): ?>
                        <span class="help-block"><?php echo $erro_senha ?></span>
                    <?php endIf; ?>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="acessar btn btn-outline-custom btn-sm">Acessar</button>
                </div>
            </form> 
        </div>


</div>        
    </body>
</html>