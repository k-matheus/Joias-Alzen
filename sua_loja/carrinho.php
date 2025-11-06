<?php
session_start();

// Dados de todos os produtos (DEVE ser um array completo para o carrinho funcionar)
// NO AMBIENTE REAL, ISSO VIRIA DE UM BANCO DE DADOS
$produtos_disponiveis = [
    'Anel1' => ['nome' => 'Aliança de Ouro Lins', 'preco' => 1500.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_09_51.png'],
    'Anel2' => ['nome' => 'Aliança de Ouro Formatura', 'preco' => 1200.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_07_23.png'],
    'Anel3' => ['nome' => 'Aliança de Ouro m17', 'preco' => 1499.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_15_39.png'],
    'Anel4' => ['nome' => 'Aliança de Ouro Casamento', 'preco' => 2500.00, 'imagem' => 'imagens/ChatGPT Image 23 de abr. de 2025, 09_13_04.png'],
];

$carrinho = isset($_SESSION['carrinho']) ? $_SESSION['carrinho'] : [];
$itens_no_carrinho = [];
$total_carrinho = 0.00;

// Agrupa e soma os itens do carrinho para exibir na tabela
foreach ($carrinho as $product_id) {
    if (isset($produtos_disponiveis[$product_id])) {
        $produto = $produtos_disponiveis[$product_id];
        $preco = $produto['preco'];

        if (!isset($itens_no_carrinho[$product_id])) {
            $itens_no_carrinho[$product_id] = [
                'nome' => $produto['nome'],
                'preco' => $preco,
                'imagem' => $produto['imagem'],
                'quantidade' => 0,
                'subtotal' => 0.00
            ];
        }

        $itens_no_carrinho[$product_id]['quantidade']++;
        $itens_no_carrinho[$product_id]['subtotal'] += $preco;
        $total_carrinho += $preco;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Carrinho | Joias Alzen</title>
    <link rel="icon" type="image/png" href="imagens/633387442099591.jpg">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #2c2c2c, #bcbcbc);
            color: white;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #313030;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }
        h2 {
            text-align: center;
            color: #fdf8f8;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #444;
        }
        th {
            background-color: #2c2c2c;
        }
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        .total {
            text-align: right;
            font-size: 1.5em;
            margin-top: 20px;
        }
        .botao-remover {
            background-color: #ff3333;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .botao-remover:hover {
            background-color: #cc0000;
        }
        .acoes {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .botao-continuar, .botao-finalizar {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.3s;
        }
        .botao-continuar {
            background-color: #555;
            color: white;
        }
        .botao-finalizar {
            background-color: #25d366;
            color: white;
        }
        /* Responsividade para tabelas */
        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr {
                border: 1px solid #555;
                margin-bottom: 10px;
                padding: 10px 0;
            }
            td {
                border: none;
                border-bottom: 1px dotted #555;
                position: relative;
                padding-left: 50%;
                text-align: right;
            }
            td:before {
                position: absolute;
                top: 6px;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                text-align: left;
                font-weight: bold;
                color: #ccc;
            }
            /* Rótulos para responsividade */
            td:nth-of-type(1):before { content: "Produto"; }
            td:nth-of-type(2):before { content: "Preço"; }
            td:nth-of-type(3):before { content: "Qtd"; }
            td:nth-of-type(4):before { content: "Subtotal"; }
            td:nth-of-type(5):before { content: "Ação"; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🛒 Seu Carrinho de Compras</h2>

        <?php if (empty($itens_no_carrinho)): ?>
            <p style="text-align: center;">Seu carrinho está vazio. <a href="index.php" style="color: #25d366;">Voltar às compras.</a></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço Unitário</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens_no_carrinho as $id => $item): ?>
                    <tr>
                        <td data-label="Produto">
                            <img src="<?php echo htmlspecialchars($item['imagem']); ?>" alt="<?php echo htmlspecialchars($item['nome']); ?>" class="product-image">
                            <?php echo htmlspecialchars($item['nome']); ?>
                        </td>
                        <td data-label="Preço Unitário">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>
                        <td data-label="Quantidade"><?php echo $item['quantidade']; ?></td>
                        <td data-label="Subtotal">R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></td>
                        <td data-label="Ação">
                            <form action="remover_item.php" method="POST" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($id); ?>">
                                <button type="submit" class="botao-remover">Remover</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total">
                Total do Carrinho: R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?>
            </div>

            <div class="acoes">
                <a href="index.php" class="botao-continuar">Continuar Comprando</a>
                <a href="checkout.php" class="botao-finalizar">Finalizar Compra</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>