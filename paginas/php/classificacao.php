<?php 
//require('credentials.php');
//require('banco_dados.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/classificacao.css">
</head>
<body>
<div class="d-flex align-items-center" style="padding: 20px; padding-left: 80px;" id="top">
        <button class="botao_inicial" type="button" onclick="window.location.href='pagina_inicial.php'">
            <img src="../imgs/duck.png" style="width: 50px; height: 50px; margin-right: 10px" alt="Home"/>
        </button> 
        <h1 class="display-6 w-100">
            <span class="nome green">duck</span><span class="nome orange">type</span>
            <button class="botao_inicial" type="button" onclick="window.location.href='perfil.html'">
                <img class="perfil" src="../imgs/profile.png" alt="Perfil"/>
            </button> 
        </h1>
      </div> 

      <div id="base">
<div id="geral">
    <h1>CLASSIFICAÇÃO GERAL</h1>
</div>
<div id="semanal">
<h1>CLASSIFICAÇÃO SEMANAL</h1>

</div>
        </div>
</body>
</html>