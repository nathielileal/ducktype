<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        
        <link rel="stylesheet" href="css/pagina_inicial.css">

        <link rel="icon" href="imgs/duck.png" type="image/x-icon">
        <title>ducktype</title>
    </head>
    <body>

       <div class="d-flex align-items-center" style="padding: 20px; padding-left: 80px;">
            <button class="botao_inicial" type="button" onclick="window.location.href='pagina_inicial.php'">
                <img src="imgs/duck.png" style="width: 50px; height: 50px; margin-right: 10px"/>
            </button> 
            <h1 class="display-6 w-100">
                <span class="nome green">duck</span><span class="nome orange">type</span>
                <button class="botao_inicial" type="button" onclick="window.location.href='perfil.html'">
                    <img class="perfil" src="imgs/profile.png"/>
                </button> 
            </h1>
            <div class="container text-end">
                <button type="button" class="btn btn-outline-custom" onclick="window.location.href='login.php'">Login</button>
                <button type="button" class="btn btn-outline-custom" onclick="window.location.href='cadastro.php'">Criar conta</button>
            </div>
        </div>

        <div class="centro text-center">
            <div class="informacao">
                <h1 class="titulo">Jogo de digitação</h1>
                <p class="explicacao">Explicação...</p>
            </div>
            <div>
                <div>
                    <p class="jogar text-uppercase"> pressione para jogar!</p>
                </div>
                <div>
                    <button class="botao_jogo text-uppercase" type="button" onclick="window.location.href='jogo.html'">
                        <img class="alvo" src="imgs/alvopato.png">
                    </button> 
                </div>
            </div>
        </div>

        <footer class="footer text-center py-3 border-top navbar-fixed-bottom">
            <p>Desenvolvido por Maria Tereza Frank e Nathieli Leal &copy; 2023</p>
        </footer>
              
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
        
        <script src="js/validacao.js"></script>
    </body>
</html>
