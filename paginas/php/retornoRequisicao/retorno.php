<?php 
require_once '../banco_dados/querys.php';


function createNewGame ($pontuacao, $email){
$createNewGame = createNewGame($pontuacao, $email);
$message = $createNewGame == 1 ? 'Concluído com sucesso!' : 'Que pena! Houve um erro inesperado!';
return header("Location: ../read.php?message=$message");
}
?>