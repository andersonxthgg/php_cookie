<?php 
if(IsSet($COOKIE["email_usuario"]))
    $email_usuario = $_COOKIE["email_usuario"];
if(IsSet($COOKIE["senha_usuario"]))
    $senha_usuario = $_COOKIE["senha_usuario"];
if(!(empty($email_usuario) OR empty($senha_usuario))){
    include "conecta_mysql.inc";
    //Protege os campos contra caracteres especiais, para evitar
    //ataques de SQL INJECTIONS
    $email = $conexao->real_escape_string($email);
    $senha = $conexao->real_escape_string($senha);

    //consulta do banco de dados 
    $resultado = $conexao->query("SELECT * FROM usuarios WHERE email='$email_usuario' AND senha= '$senha_usuario'");
    if($resulatdo->num_rows==0)
    {
        setcookie("email_usuario");
        setcookie("senha_usuario");
        echo "Você não efetuo o login!";
    }
    
    }
    else{
        echo "Você não efetuo o <a href= 'login.html'>login</a>!";
        exit();
    }
    $conexao ->close();

    ?>