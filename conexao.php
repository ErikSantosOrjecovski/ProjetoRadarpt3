<?php
// Define as credenciais do banco de dados
$servidor = "localhost"; // Geralmente 'localhost' se o MySQL estiver na mesma máquina
$usuario = "MySQL"; // O usuário que você usa para acessar o MySQL
$senha = "root"; // A senha
$banco = "projeto_iot"; // O nome do banco de dados do projeto Radar de Multas

// Tenta estabelecer a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verifica se a conexão falhou
if ($conexao->connect_error) {
    // Se falhar, exibe um erro e interrompe a execução
    die("Erro na conexão com o banco de dados: " . $conexao->connect_error);
}
// Se a conexão for bem-sucedida, $conexao pode ser usado para consultas SQL
?>