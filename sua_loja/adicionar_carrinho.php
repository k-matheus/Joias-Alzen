<?php
session_start();
require_once 'db_connect.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $session_id = session_id(); 
    
    // ... (Simulação de preço e salvamento na SESSÃO permanecem iguais) ...
    $produtos_precos = [
        'Anel1' => 1500.00, 
        'Anel2' => 1200.00, 
        'Anel3' => 1499.00, 
        'Anel4' => 2500.00, 
    ];
    $price = $produtos_precos[$product_id] ?? 0.00; 

    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }
    $_SESSION['carrinho'][] = $product_id;

    // --- BLOCO TRY/CATCH PARA CAPTURAR ERROS DO BANCO DE DADOS ---
    try {
        if ($price > 0) {
            $sql = "INSERT INTO cart_items (session_id, product_id, price, quantity) VALUES (?, ?, ?, 1)";
            
            // Verifica se a preparação da query foi bem sucedida
            if ($stmt = $link->prepare($sql)) {
                $stmt->bind_param("ssd", $session_id, $product_id, $price); 
                $stmt->execute();
                $stmt->close();
            } else {
                throw new Exception("Falha na preparação da query SQL.");
            }
        }
        
        // Sucesso
        mysqli_close($link);
        http_response_code(200);
        echo json_encode(['success' => true, 'count' => count($_SESSION['carrinho'])]);
        exit;

    } catch (mysqli_sql_exception $e) {
        // Erro de SQL capturado
        mysqli_close($link);
        http_response_code(500); // Internal Server Error
        echo json_encode([
            'success' => false, 
            'message' => 'Erro ao salvar no banco de dados. Verifique a tabela `cart_items`.',
            // **IMPORTANTE: Remova esta linha em ambiente de produção!**
            'sql_error' => $e->getMessage() 
        ]);
        exit;
    } 
    // -----------------------------------------------------------------
}

http_response_code(400); 
?>