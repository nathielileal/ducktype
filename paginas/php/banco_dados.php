<?php
  require('credentials.php');
  // pega o conteúdo do outro arquivo e coloca nesse arquivo, e se algo der errado o require interrompe o script

  // Create connection
  $conn = mysqli_connect($servername, $username, $password);
  // Check connection
  if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
  }

  // Create database
  /*$sql = "create database $dbname";
  if (mysqli_query($conn, $sql)) {
      echo "Database created sucessfully<br>";
  } else {
      echo "Error creating database: " . mysqli_error($conn) . "<br>";
  } */
  
  // Create database
  $sql = "use $dbname";
  if (mysqli_query($conn, $sql)) {
      echo "Database selected successfully<br>";
  } else {
      echo "Error creating database: " . mysqli_error($conn) . "<br>";
  } 


  // sql to create table
  
   /*$sql = "create table usuario (
    idiusuario int unsigned auto_increment primary key,
    nome varchar(50) not null,
    email varchar(50) not null,
    senha varchar(250) not null,
    pontuacao int
  );"; 

    $sql = "create table partida (
    idpartida int unsigned auto_increment primary key,
    pontuacao int,
    data date
    );"; 

   $sql = "create table historico (
        idpartida int unsigned,
        idhistorico integer unsigned auto_increment primary key,
        email varchar(50) not null,
        foreign key (idpartida) references partida(idpartida),
        foreign key (idusuario) references usuario(idusuario)
       
    );"; */


  if (mysqli_query($conn, $sql)) {
      echo "Table  created successfully<br>";
  } else {
      echo "Error creating table: " . mysqli_error($conn) . "<br>";
  }

  mysqli_close($conn);
?> 
