<?php 
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario_logado = $_SESSION['usuario'];
    echo "alo, $usuario_logado!";
} else {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="icon" href="../imgs/duck.png" type="image/x-icon">
        <title>ducktype</title>

        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

        <link rel="stylesheet" href="../css/ligas.css">
    </head>
    <body>

        <div class="container-titulo d-flex align-items-center" >
            <button class="botao_inicial" type="button" onclick="window.location.href='home.php'">
                <img class="titulo-icon" src="../imgs/duck.png" />
            </button>
            <h1 class="display-6 w-100">
                <span class="nome green">duck</span><span class="nome orange">type</span>
            </h1>
        </div>

        <div class="conteudo">
            <div class="container-lista">
                <p class="dica">Entre em uma liga</p>
                <hr class="linha">
                <div class="lista">
                    <div class="liga">
                        <div class="conteudo-liga">
                        <div class="informacoes">
                            <p class="nome-liga">ducktype</p>
                            <div class="qtde-jogadores">
                                <p class="jogadores">Jogadores:</p>
                                <p class="qtde">10/12</p>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <button type="submit" class="entrar btn btn-outline-custom">Entrar</button>
                        </div>
                        </div>
                    </div>
                    <div class="liga">
                        <div class="conteudo-liga">
                        <div class="informacoes">
                            <p class="nome-liga">ducktype</p>
                            <div class="qtde-jogadores">
                                <p class="jogadores">Jogadores:</p>
                                <p class="qtde">10/12</p>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <button type="submit" class="entrar btn btn-outline-custom">Entrar</button>
                        </div>
                        </div>
                    </div>
                    <div class="liga">
                        <div class="conteudo-liga">
                        <div class="informacoes">
                            <p class="nome-liga">ducktype</p>
                            <div class="qtde-jogadores">
                                <p class="jogadores">Jogadores:</p>
                                <p class="qtde">10/12</p>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <button type="submit" class="entrar btn btn-outline-custom">Entrar</button>
                        </div>
                        </div>
                    </div>
                    <div class="liga">
                        <div class="conteudo-liga">
                        <div class="informacoes">
                            <p class="nome-liga">ducktype</p>
                            <div class="qtde-jogadores">
                                <p class="jogadores">Jogadores:</p>
                                <p class="qtde">10/12</p>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <button type="submit" class="entrar btn btn-outline-custom">Entrar</button>
                        </div>
                        </div>
                    </div>
                    <div class="liga">
                        <div class="conteudo-liga">
                        <div class="informacoes">
                            <p class="nome-liga">ducktype</p>
                            <div class="qtde-jogadores">
                                <p class="jogadores">Jogadores:</p>
                                <p class="qtde">10/12</p>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <button type="submit" class="entrar btn btn-outline-custom">Entrar</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-form">
                <form id="form-criar-liga" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <p class="dica">Crie uma liga</p>
                    <hr class="linha">
                    <span id="msg-erro-cadastro"></span>
                    
                    <div class="col-md-12 mb-3 <?php if(!empty($erro_nome)){echo "has-error";}?>">
                        <label for="form-nome-liga" class="form-titulo col-form-label">Nome da liga:</label>
                        <input required type="text" class="input form-control" id="nome" name="form-nome-liga" placeholder="Escolha um nome para sua liga" value="">
                        <div id="erro_nome">

                        </div>
                        <?php if (!empty($erro_nome)): ?>
                            <span class="help-block"><?php echo $erro_nome ?></span>
                        <?php endIf; ?>
                    </div>
                    
                    <div class="col-md-12 mb-3 <?php if(!empty($erro_email)){echo "has-error";}?>">
                        <label for="form-qtde-partidas" class="form-titulo col-form-label">Quantidade de partidas:</label>
                        <input required type="number" id="qtde-partidas" class="input form-control" name="form-qtde-partidas" placeholder="0" value=""> 
                        <div id="erro_email">

                        </div>
                        <?php if (!empty($erro_email)): ?>
                            <span class="help-block"><?php echo $erro_email ?></span>
                        <?php endIf; ?>
                    </div>
                    
                    <div class="col-md-12 mb-3 <?php if(!empty($erro_email)){echo "has-error";}?>">
                        <label for="form-qtde-jogadores" class="form-titulo col-form-label">Quantidade de jogadores:</label>
                        <input required type="number" id="qtde-jogadores" class="input form-control" name="form-qtde-jogadores" placeholder="0" value=""> 
                        <div id="erro_email">

                        </div>
                        <?php if (!empty($erro_email)): ?>
                            <span class="help-block"><?php echo $erro_email ?></span>
                        <?php endIf; ?>
                    </div>

                    <div class="col-md-12 mb-3 <?php if(!empty($erro_nome)){echo "has-error";}?>">
                        <label for="form-palavra-chave" class="form-titulo col-form-label">Palavra-chave para acesso:</label>
                        <input required type="text" class="input form-control" id="palavra-chave" name="form-palavra-chave" placeholder="Crie uma palavra-passe para acesso" value="">
                        <div id="erro_nome">

                        </div>
                        <?php if (!empty($erro_nome)): ?>
                            <span class="help-block"><?php echo $erro_nome ?></span>
                        <?php endIf; ?>
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <button type="submit" class="criar btn btn-outline-custom">Criar</button>
                    </div>
                </form>
            </div>
        </div>

    </body>
</html>
