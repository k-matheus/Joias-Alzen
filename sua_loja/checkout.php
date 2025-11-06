<?php
session_start();

// Simulação de Dados de Produtos (Igual ao carrinho.php)
$produtos_disponiveis = [
    'Anel1' => ['nome' => 'Aliança de Ouro Lins', 'preco' => 1500.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_09_51.png'],
    'Anel2' => ['nome' => 'Aliança de Ouro Formatura', 'preco' => 1200.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_07_23.png'],
    'Anel3' => ['nome' => 'Aliança de Ouro m17', 'preco' => 1499.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_15_39.png'],
    'Anel4' => ['nome' => 'Aliança de Ouro Casamento', 'preco' => 2500.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_13_04.png'],
];

$carrinho = isset($_SESSION['carrinho']) ? $_SESSION['carrinho'] : [];
$itens_resumo = [];
$total_carrinho = 0.00;

// Processa o carrinho
foreach ($carrinho as $product_id) {
    if (isset($produtos_disponiveis[$product_id])) {
        $preco = $produtos_disponiveis[$product_id]['preco'];
        $total_carrinho += $preco;
        
        // Simplesmente para mostrar o nome e o total no checkout
        if (!isset($itens_resumo[$product_id])) {
             $itens_resumo[$product_id] = [
                'nome' => $produtos_disponiveis[$product_id]['nome'],
                'quantidade' => 0,
                'subtotal' => 0.00
            ];
        }
        $itens_resumo[$product_id]['quantidade']++;
        $itens_resumo[$product_id]['subtotal'] += $preco;
    }
}

// Se o carrinho estiver vazio, redireciona para a página inicial
if (empty($carrinho)) {
    header('Location: index.php');
    exit;
}

// Processa a Finalização do Pedido (Simulação)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar_pedido'])) {
    // Nesta etapa, em um projeto real, você faria:
    // 1. Validar os dados do formulário
    // 2. Processar o pagamento
    // 3. Salvar o pedido no Banco de Dados
    // 4. Limpar o carrinho da sessão
    
    // Simulação: Limpar o carrinho e redirecionar para a página de obrigado
    unset($_SESSION['carrinho']);
    header('Location: obrigado.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Pedido | Joias Alzen</title>
    <link rel="icon" type="image/png" href="imagens/633387442099591.jpg">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #2c2c2c, #bcbcbc);
            color: white;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            background-color: #313030;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }
        h2 {
            width: 100%;
            text-align: center;
            color: #fdf8f8;
            margin-bottom: 30px;
        }
        .form-section, .summary-section {
            padding: 20px;
            border-radius: 10px;
            background-color: #2c2c2c;
        }
        .form-section {
            flex: 2; /* Ocupa mais espaço */
            min-width: 300px;
        }
        .summary-section {
            flex: 1; /* Ocupa menos espaço */
            min-width: 250px;
            height: fit-content;
        }

        /* Estilos do Formulário */
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="tel"] {
            width: 95%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #313030;
            color: white;
        }
        .campo-pagamento {
            margin-top: 20px;
            border-top: 1px solid #555;
            padding-top: 15px;
        }

        /* Estilos do Resumo */
        .item-resumo {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dotted #555;
            font-size: 14px;
        }
        .total-final {
            font-size: 1.6em;
            font-weight: bold;
            text-align: right;
            padding-top: 15px;
        }
        .botao-finalizar {
            width: 100%;
            padding: 15px;
            background-color: #25d366;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
            margin-top: 20px;
        }
        .botao-finalizar:hover {
            background-color: #1ebe5d;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            .form-section, .summary-section {
                flex: none;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔒 Finalização da Compra</h2>
        
        <div class="form-section">
            <h3>1. Seus Dados e Entrega</h3>
            <form action="checkout.php" method="POST">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" required>

                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>

                <label for="telefone">Telefone:</label>
                <input type="tel" id="telefone" name="telefone">

                <label for="endereco">Endereço (Rua, Número, Bairro):</label>
                <input type="text" id="endereco" name="endereco" required>
                
                <label for="cep">CEP:</label>
                <input type="text" id="cep" name="cep" required>

                <div class="campo-pagamento">
                    <h3>2. Pagamento (Simulação)</h3>
                    <label for="cartao">Número do Cartão:</label>
                    <input type="text" id="cartao" name="cartao" placeholder="XXXX XXXX XXXX XXXX">
                    
                    <label for="validade">Validade (MM/AA):</label>
                    <input type="text" id="validade" name="validade" placeholder="MM/AA" style="width: 40%; display: inline-block;">
                    
                    <label for="cvv" style="width: 40%; display: inline-block; margin-left: 10%;">CVV:</label>
                    <input type="text" id="cvv" name="cvv" placeholder="XXX" style="width: 40%; display: inline-block; margin-left: 10%;">
                    
                    <input type="hidden" name="finalizar_pedido" value="1">
                    <button type="submit" class="botao-finalizar">Pagar R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?></button>
                </div>
            </form>
        </div>

        <div class="summary-section">
            <h3>Resumo do Pedido</h3>
            <?php foreach ($itens_resumo as $item): ?>
                <div class="item-resumo">
                    <span><?php echo $item['nome']; ?> (x<?php echo $item['quantidade']; ?>)</span>
                    <span>R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></span>
                </div>
            <?php endforeach; ?>
            
            <div class="total-final">
                Total: R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?>
            </div>
            
            <p style="font-size: 12px; margin-top: 10px;">* Impostos e frete calculados na próxima etapa (simulação).</p>
        </div>
    </div>
</body>
</html>