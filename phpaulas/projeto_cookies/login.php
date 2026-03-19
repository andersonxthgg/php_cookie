<?php
//obtém os valores digitados

$email = $_POST["email"];
$senha = $_POST["senha"];

include "conecta_mysql.inc";

//Protege os campos contra caracteres especiais, para evitar 
//ataques de SQL INJECTION  
$email = $conexao->real_escape_string($email);
$senha = $conexao->real_escape_string($senha);

//Acesso ao banco de dados
$resultado = $conexao->query("SELECT * FROM usuarios WHERE email='$email'");

$linhas = $resultado->num_rows;

if($linhas==0)//Testa-se a conexão retorna algum registro
{
    echo"<html><body>";
    echo"<p align=\"center\">E-mail não encontrado!</p>";
    echo"<p align=\"center\">< a href=\"login.html\">Voltar</a></p>";
    echo "</body></html>";
}

else // usuario e senha corretos, a autenticação cria os cookies
{
    setcookie("email_usuario", $email);
    setcookie("senha_usuario", $senha);
//direciona para a pagina inicial dos usuarios cadastrados 
//header("location: pagina_inicial.php")
}
$conexão->close();

?>