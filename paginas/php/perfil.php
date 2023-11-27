<?php 
//require('../credentials.php');
//  require('../banco_dados.php');


//session_start(); // Certifique-se de iniciar a sessão no início da página

// Verificar se o usuário está logado (se a sessão existe)

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/perfil.css">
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
      <div id="perfil">
      <?php
if (isset($_SESSION['idusuario'])) {
    echo '<h1>PERFIL</h1>';
    echo '<p>Nome de usuário: ' . $_SESSION['nome'] . '</p>';
    echo '<p>Email: ' . $_SESSION['email'] . '</p>';
    echo '<p>Senha cadastrada: ' . $_SESSION['senha'] . '</p>';
    echo '<p>Pontuação geral: ' . $_SESSION['pontuacao'] . '</p>';
    echo '<p>Histórico de partidas: ' . $_SESSION['Historico'] . '</p>';
} else {
    // Se o usuário não estiver logado, redirecione para a página de login ou faça alguma ação
    //header("Location: ../login.php");
    exit();
}
?>

     ?>
     </div>
     </div>  
</body>
</html>
<?php mysqli_close($conn); ?>