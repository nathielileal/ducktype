<?php 
    require('../banco_dados/credentials.php');
    require('php/validacao_form.php');

    $conn = mysqli_connect($servername,$username,$password,$dbname);

    if(!$conn){
        die('problemas ao conectar com o banco de dados' . mysqli_connect_error());
    }

    if($_SERVER["REQUEST_METHOD"] === "POST"){      
        if(!$erro) {  
            $nome = mysqli_real_escape_string($conn,$_POST["form_cadastro_nome"]);
            $email = mysqli_real_escape_string($conn,$_POST["form_cadastro_email"]);
            $senha = mysqli_real_escape_string($conn,$_POST["form_cadastro_senha"]);

            $sql = "select count(*) as total from nome where nome = '$nome'";
            $checagem_nome = mysqli_query($conn,$sql);
            $row = mysqli_fetch_assoc($checagem_nome);

            if($row['total'] == 1) {
                $_SESSION['nome_existe'] = true;
                exit;
            }

            $sql = "insert into usuario (nome, email, senha) values ('$nome', '$email', '$senha');";

            if(!mysqli_query($conn,$sql)){
                die('problemas ao realizar cadastro' . mysqli_error($conn));
            } 
        }
    }

    $sql = "select * from usuario;";
    $result = mysqli_query($conn,$sql);

    if(!$result){
        die('problemas ao verificar cadastro' . mysqli_error($conn));
    }

  mysqli_close($conn);  
?>