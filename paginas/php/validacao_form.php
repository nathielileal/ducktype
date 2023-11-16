<?php

function verifica_campo($texto){
  $texto = trim($texto);
  $texto = stripslashes($texto);
  $texto = htmlspecialchars($texto);
  return $texto;
}

$nome = "";
$email = "";
$senha = "";
$login_senha = "";
$usuario = "";
$erro = false;
$erro_nome = "";
$erro_email = "";
$erro_senha = "";
$erro_login_senha = "";
$erro_usuario = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
  if (empty($_POST["form_cadastro_nome"])) {
    $erro_nome = "<div class='alert alert-danger' role='alert'>Obrigatório preencher o campo nome!</div>" . "<br>";
    $erro = true;
  } else {
    $nome = verifica_campo($_POST['form_cadastro_nome']);
  }

  if (empty($_POST["form_cadastro_email"])) {
    $erro_email = "<div class='alert alert-danger' role='alert'>Obrigatório preencher o campo e-mail!</div>" . "<br>";
    $erro = true;
  } else {
    $email = verifica_campo($_POST['form_cadastro_email']);
  }

  if (empty($_POST["form_cadastro_senha"])) {
    $erro_senha = "<div class='alert alert-danger' role='alert'>Obrigatório preencher o campo senha!</div>" . "<br>";
    $erro = true;
  } else {
    $senha = verifica_campo($_POST['form_cadastro_senha']);
  }

  if (empty($_POST["form_login_usuario"])) {
    $erro_usuario = "<div class='alert alert-danger' role='alert'>Obrigatório preencher o campo usuário!</div>" . "<br>";
    $erro = true;
  } else {
    $usuario = verifica_campo($_POST['form_login_usuario']);
  }

  if (empty($_POST["form_login_senha"])) {
    $erro_login_senha = "<div class='alert alert-danger' role='alert'>Obrigatório preencher o campo senha!</div>" . "<br>";
    $erro = true;
  } else {
    $login_senha = verifica_campo($_POST['form_login_senha']);
  }
}

?>
