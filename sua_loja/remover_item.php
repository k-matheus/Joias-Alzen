<?php
// Inicia a sessão para acessar o carrinho
session_start();

// Verifica se a requisição é POST e se o ID do produto foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id_to_remove = $_POST['product_id'];

    // Verifica se o carrinho existe na sessão
    if (isset($_SESSION['carrinho'])) {
        // Itera sobre o array do carrinho para encontrar o ID do produto
        // Estamos assumindo que o carrinho armazena IDs de produtos
        
        $carrinho_atualizado = [];
        $removido = false;

        foreach ($_SESSION['carrinho'] as $item_id) {
            // Se o ID do item atual for igual ao ID que queremos remover, 
            // e ele ainda não foi removido, nós o pulamos.
            if (!$removido && $item_id === $product_id_to_remove) {
                $removido = true; // Marca que o item foi removido (para remover apenas uma ocorrência)
            } else {
                // Adiciona os outros itens (e a segunda, terceira, etc., ocorrência do item removido)
                $carrinho_atualizado[] = $item_id;
            }
        }

        // Atualiza o carrinho na sessão
        $_SESSION['carrinho'] = $carrinho_atualizado;

        // Opcional: Mostra uma mensagem
        // echo "Produto removido com sucesso!"; 
    }
}

// Redireciona de volta para a página do carrinho para o usuário ver a atualização
header('Location: carrinho.php');
exit;
?>