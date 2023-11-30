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
  $sql = "create database if not exists $dbname";
  if (mysqli_query($conn, $sql)) {
      echo "Database created sucessfully<br>";
  } else {
      echo "Error creating database: " . mysqli_error($conn) . "<br>";
  } 
  
  // Create database
  $sql = "use $dbname";
  if (mysqli_query($conn, $sql)) {
      echo "Database selected successfully<br>";
  } else {
      echo "Error creating database: " . mysqli_error($conn) . "<br>";
  } 


  // sql to create tables
    $sql = "create table if not exists liga (
        idliga int auto_increment primary key,
        nomeliga varchar(50) not null,
        quantidadejogadores int,
        palavrapasse varchar(50) not null
    );";

    mysqli_query($conn, $sql);

    $sql = "create table if not exists usuario (
        idusuario int unsigned auto_increment primary key,
        nome varchar(50) not null,
        email varchar(50) not null,
        senha varchar(250) not null,
        pontuacaousuario int,
        idliga int,
        foreign key (idliga) references liga(idliga)
    );"; 

    mysqli_query($conn, $sql);

    $sql = "create table if not exists partida (
        idpartida int unsigned auto_increment primary key,
        pontuacao int,
        data date
    );"; 

    mysqli_query($conn, $sql);

    $sql = "create table if not exists historico (
        idpartida int unsigned,
        idusuario int unsigned,
        id_liga int unsigned,
        jogou boolean DEFAULT 0,
        idhistorico integer unsigned auto_increment primary key,
        foreign key (idpartida) references partida(idpartida),
        foreign key (idusuario) references usuario(idusuario),
        foreign key (idliga) references liga(idliga)
    );"; 

    mysqli_query($conn, $sql);

  if (mysqli_query($conn, $sql)) {
      echo "Table  created successfully<br>";
  } else {
      echo "Error creating table: " . mysqli_error($conn) . "<br>";
  }

  mysqli_close($conn);
?> 
