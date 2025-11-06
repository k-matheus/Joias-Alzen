<?php
// test_db.php
require_once 'db_connect.php'; 

if ($link === false){
    echo "FALHA NA CONEXÃO. Por favor, verifique db_connect.php e se o MySQL está ativo.";
} else {
    echo "SUCESSO! Conexão com o banco de dados estabelecida. O erro deve estar no adicionar_carrinho.php";
}
mysqli_close($link);
?>