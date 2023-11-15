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
  $sql = "create database $dbname";
  if (mysqli_query($conn, $sql)) {
      echo "Database created successfully<br>";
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

  // sql to create table
  $sql = "create table usuario (
    id int(6) unsigned auto_increment primary key,
    nome varchar(50) not null,
    email varchar(50) not null,
    senha varchar(250) not null
  );";

  if (mysqli_query($conn, $sql)) {
      echo "Table usuario created successfully<br>";
  } else {
      echo "Error creating table: " . mysqli_error($conn) . "<br>";
  }

  mysqli_close($conn);
?>
