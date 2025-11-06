<?php
// Configurações do Banco de Dados
// Mantenha o seu nome de banco original 'joias_alzen_db'
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'joias_alzen_db');

// Configura o MySQLi para lançar exceções em caso de erros de SQL (útil para depuração)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Tenta fazer a conexão com o banco de dados
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Checa a conexão
if($link === false){
    // Exibe o erro exato do MySQL para depuração
    die("ERRO: Não foi possível conectar ao banco de dados. " . mysqli_connect_error());
}

// Define o charset para garantir o suporte a acentuação
mysqli_set_charset($link, "utf8mb4");

// O objeto de conexão está disponível na variável $link.
// Lembre-se: Verifique se o MySQL/MariaDB está rodando!
?>