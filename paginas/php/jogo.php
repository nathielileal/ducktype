<?php 
session_start();
require('./banco-dados/credentials.php');
$usuario_logado = $_SESSION['usuario']; 
echo "alo $usuario_logado!";

/////probleminhas aqui:::::::::::::::::::
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION['usuario'])) {
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        die("Error connecting to the database: " . mysqli_connect_error());
    }
    $pontuacao = $_POST["pontuacao"];

    $sql = "UPDATE usuario SET pontuacao = $pontuacao WHERE nome = $usuario_logado";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $pontuacao, $usuario_logado);

    if (mysqli_stmt_execute($stmt)) {
        echo "Score updated successfully!";
    } else {
        echo "Error updating score: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogo da digitação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/jogo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Adicionando font awesome para os ícones -->
</head>

<body>

<div class="d-flex align-items-center" style="padding: 20px; padding-left: 80px;" id="top">
        <button class="botao_inicial" type="button" onclick="window.location.href='home.php'">
            <img src="../imgs/duck.png" style="width: 50px; height: 50px; margin-right: 10px;" alt="Home"/>
        </button> 
        <h1 class="display-6 w-100">
            <span class="nome green">duck</span><span class="nome orange">type</span>
        </h1>
      </div> 

  <div id="centro">
      <div id="principal">
        <div id="divpalavra"> <h2> <span id="palavra"></span></h2>
        <input type="text" id="inputusuario" placeholder="Digite a palavra:">
      </div>
      </div>
      
      <div id="lado">
          <div id="pontuacao">Pontuação:<span id="score"></span> </div>
          
          <div id="tempo">Tempo restante: <span id="tempoRestanteValor">30</span> segundos </div>
          <img src="../imgs/alvopato.png"  id="alvopato" alt="quack!">
              <div class="button" id="botao">
                <a href="#">Começar!</a>
              </div>
        </div>   
  </div>
  <script src="../js/jogo.js"></script>
  
</body>
</html>




