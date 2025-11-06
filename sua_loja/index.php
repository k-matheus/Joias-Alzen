<?php
// 1. INICIA A SESSÃO PHP (ESSENCIAL PARA O CARRINHO)
session_start();

// 2. CONTA OS ITENS NO CARRINHO
$carrinho_count = isset($_SESSION['carrinho']) ? count($_SESSION['carrinho']) : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Joias Alzen</title>
  <link rel="icon" type="image/png" href="imagens/633387442099591.jpg">
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#000000">
  <style>
    /* O CSS foi omitido aqui para brevidade. Use o seu CSS anterior + o CSS do Modal/Badge. */
    /* Garanta que o CSS do Modal, do Badge e do Botão Comprar estejam presentes! */
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      color: white;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #2c2c2c, #bcbcbc);
      overflow-x: hidden;
      min-height: 100vh;
    }
    header {
      padding: 30px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: aliceblue;
      flex-wrap: wrap; 
    }
    .logo {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      flex-basis: 300px;
    }
    .logo img {
      height: 100px;
      width: 100px;
      max-width: 100%;
      margin-right: 20px;
      border-radius: 50%;
    }
    h1 {
      font-size: 2rem;
      margin: 0;
    }
    .menu-direita {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      flex-grow: 1;
      gap: 10px;
    }
    .menu-direita input {
      padding: 8px 12px;
      font-size: 14px;
      border-radius: 6px;
      border: none;
      background-color: white;
      color: black;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    }
    .menu-direita a {
      text-decoration: none;
      color: #fdf8f8;
      font-weight: bold;
      font-size: 16px;
      padding: 10px 15px;
      background-color: rgba(255, 255, 255, 0.05);
      border-radius: 6px;
      box-shadow: 0 4px 12px rgba(87, 82, 82, 0.541);
      transition: all 0.3s ease;
      position: relative; 
    }
    .menu-direita a:hover {
      transform: scale(1.07) translateY(-3px);
      background-color: rgba(255, 255, 255, 0.08);
      box-shadow: 0 8px 20px rgba(255, 255, 255, 0.3);
    }
    /* --- Badge do Carrinho (NOVO) --- */
    .carrinho-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background-color: red;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 12px;
        font-weight: bold;
        line-height: 1;
        min-width: 15px;
        text-align: center;
    }
    /* --- Modal (Pop-up) --- */
    .modal-overlay {
      display: none; 
      position: fixed; 
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.7);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal-content {
      background: linear-gradient(to right, #2c2c2c, #8b8b8b);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
      text-align: center;
      color: white;
      max-width: 400px;
      width: 90%;
      position: relative;
      animation: slideDown 0.3s ease-out;
    }
    .modal-content img {
      width: 100%;
      max-width: 250px;
      height: auto;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    .modal-close {
      position: absolute;
      top: 10px;
      right: 20px;
      font-size: 30px;
      color: #fff;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .botao-comprar {
      background-color: #25d366; 
      color: #fff;
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 0 8px #25d366, 0 0 16px #25d366;
      margin-top: 15px;
      width: 100%; 
      max-width: 300px; 
    }
    .botao-comprar:hover {
      background-color: #1ebe5d;
      transform: scale(1.02);
      box-shadow: 0 0 30px #30e87d;
    }
    .banner { background: linear-gradient(to right, #2c2c2c, #bcbcbc); display: flex; align-items: center; justify-content: center; padding: 40px 20px; color: white; flex-direction: row; gap: 40px; flex-wrap: wrap; }
    .banner img, .card img { max-width: 100%; height: auto; display: block; }
    .banner img { max-height: 300px; border-radius: 6px; }
    .benefits { display: flex; justify-content: space-around; flex-wrap: wrap; padding: 40px 30px; background: linear-gradient(to right, #2c2c2c, #bcbcbc); font-size: 14px; }
    .benefit-item { max-width: 200px; background-color: #313030; padding: 32px 27px; margin: 10px; border-radius: 15px; box-shadow: 0 4px 10px rgba(36, 35, 35, 0.774); transition: all 0.3s ease; }
    .benefit-item:hover { transform: scale(1.05); background: linear-gradient(to right, #000000, #a19999); border-radius: 25px; }
    .produtos { display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; padding: 40px 20px; }
    .card { width: 180px; background: linear-gradient(to right, #000000, #a19999); border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); padding: 15px; text-align: center; transition: transform 0.3s ease; }
    .card:hover { transform: translateY(-5px); }
    .card img { width: 100%; height: auto; border-radius: 8px; margin-bottom: 10px; }
    .card h4 { font-size: 20px; margin: 8px 0 4px; color: #fff; }
    .card p { font-size: 23px; color: #f2f2f2; }
    .rodape-info { color: #e9e7e7; padding: 30px 20px; display: flex; justify-content: space-around; flex-wrap: wrap; font-size: 20px; }
    .rodape-info div { margin: 10px; max-width: 220px; }
    .rodape-info h4 { margin-bottom: 10px; font-size: 16px; }
    .botao-social, .botao-facebook, .whatsapp-link { padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: bold; text-decoration: none; display: inline-block; margin: 10px 10px; transition: all 0.3s ease-in-out; }
    .botao-social { background-color: #e1306c; color: #fff; box-shadow: 0 0 8px #e1306c, 0 0 16px #e1306c; }
    .botao-social:hover { background-color: #c72c60; transform: scale(1.08); box-shadow: 0 0 30px #ff4d88; }
    .botao-facebook { background-color: #3b5998; color: #fff; box-shadow: 0 0 8px #3b5998, 0 0 16px #3b5998; }
    .botao-facebook:hover { background-color: #2d4373; transform: scale(1.08); box-shadow: 0 0 30px #4c70ba; }
    .whatsapp-link { background-color: #25d366; color: #fff; box-shadow: 0 0 8px #25d366, 0 0 16px #25d366; }
    .whatsapp-link:hover { background-color: #1ebe5d; transform: scale(1.08); box-shadow: 0 0 30px #30e87d; }
    @media (max-width: 768px) { header { flex-direction: column; padding: 20px; } .logo { justify-content: center; margin-bottom: 15px; } .menu-direita { flex-direction: column; align-items: center; width: 100%; margin-top: 15px; } .menu-direita a, .menu-direita input { margin: 5px 0; width: 90%; max-width: 300px; } }
    /* Fim do CSS */
  </style>
</head>

<body>
  <header>
    <div class="logo">
      <img src="imagens/pexels-anna-nekrashevich-8516783.jpg" alt="Joias Alzen Logo">
      <h1>Joias Alzen</h1>
    </div>
    <nav class="menu-direita">
      <input type="text" id="pesquisar" placeholder="Pesquisa" oninput="searchAnel()">
      <a href="#">Alianças</a>
      <a href="#">Noivado</a>
      <a href="#">Formatura</a>
      <a href="#">Seja um Franqueado</a>
      <a href="carrinho.php">
        🛒 Carrinho
        <?php if ($carrinho_count > 0): ?>
            <span class="carrinho-badge"><?php echo $carrinho_count; ?></span>
        <?php endif; ?>
      </a>
    </nav>
  </header>

  <section class="banner">
    <div>
      <h2>Eternizando Momentos Felizes</h2>
      <p>Alianças de Casamento</p>
    </div>
    <img src="imagens/pexels-joelle-khaled-2150196733-31715498.jpg" alt="Casal feliz">
  </section>

  <section class="benefits">
    <div class="benefit-item"><strong>FRETE GRÁTIS</strong><br>Para todo o Brasil acima de R$199,00</div>
    <div class="benefit-item"><strong>30 DIAS PARA TROCA</strong><br>Garantimos a troca do seu pedido.</div>
    <div class="benefit-item"><strong>10% DE DESCONTO</strong><br>Para pagamento à vista.</div>
  </section>

  <section class="produtos">
    <div class="card" id="Anel1" onclick="showProductModal('Anel1', 'Aliança de Ouro Lins', 'R$ 1.500,00', 'imagens/ChatGPT Image 23 de abr. de 2025, 09_09_51.png')">
      <img src="imagens/ChatGPT Image 23 de abr. de 2025, 09_09_51.png" alt="Aliança de Ouro Lins">
      <h4>Aliança de Ouro Lins</h4>
      <p>R$ 1.500,00</p>
    </div>
    <div class="card" id="Anel2" onclick="showProductModal('Anel2', 'Aliança de Ouro Formatura', 'R$ 1.200,00', 'imagens/ChatGPT Image 23 de abr. de 2025, 09_07_23.png')">
      <img src="imagens/ChatGPT Image 23 de abr. de 2025, 09_07_23.png" alt="Aliança de Ouro Solene">
      <h4>Aliança de Ouro Formatura</h4>
      <p>R$ 1.200,00</p>
    </div>
    <div class="card" id="Anel3" onclick="showProductModal('Anel3', 'Aliança de Ouro m17', 'R$ 1.499,00', 'imagens/ChatGPT Image 23 de abr. de 2025, 09_15_39.png')">
      <img src="imagens/ChatGPT Image 23 de abr. de 2025, 09_15_39.png" alt="Aliança de Ouro Lins">
      <h4>Aliança de Ouro m17</h4>
      <p>R$ 1.499,00</p>
    </div>
    <div class="card" id="Anel4" onclick="showProductModal('Anel4', 'Aliança de Ouro Casamento', 'R$ 2.500,00', 'imagens/ChatGPT Image 23 de abr. de 2025, 09_13_04.png')">
      <img src="imagens/ChatGPT Image 23 de abr. de 2025, 09_13_04.png" alt="Aliança de Ouro Lins">
      <h4>Aliança de Ouro Casamento</h4>
      <p>R$ 2.500,00</p>
    </div>
  </section>

  <footer class="rodape-info">
    <div>
      <h4>Sobre Nós</h4>
      <p>Joias Alzen oferece as mais belas joias para momentos especiais. A cada coleção, novas ideias e exclusividade!</p>
    </div>
    <div>
      <h4>Contatos</h4>
      <p>Email: contato@joiasalzen.com.br</p>
      <p>Telefone: (11) 1234-5678</p>
    </div>
  </footer>

  <section class="redes-sociais">
    <a href="https://www.instagram.com" class="botao-social" target="_blank">Instagram</a>
    <a href="https://www.facebook.com" class="botao-facebook" target="_blank">Facebook</a>
  </section>

  <a href="https://wa.me" class="whatsapp-link" target="_blank">Clique aqui para falar no WhatsApp!</a>

  <script>
    // Funções do Modal
    function showProductModal(id, title, price, imageSrc) {
      document.getElementById('modalImage').src = imageSrc;
      document.getElementById('modalTitle').textContent = title;
      document.getElementById('modalPrice').textContent = price;
      document.getElementById('modalProductId').value = id;
      document.getElementById('productModal').style.display = 'flex';
    }

    function closeModal() {
      document.getElementById('productModal').style.display = 'none';
    }

    // --- LÓGICA AJAX PARA ADICIONAR AO CARRINHO (NÃO TRAVA) ---
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('addToCartForm');
        
        if (form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault(); 

                const formData = new FormData(form);

                fetch('adicionar_carrinho.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    }
                    throw new Error('Falha na requisição.');
                })
                .then(data => {
                    if (data.success) {
                        const carrinhoLink = document.querySelector('a[href="carrinho.php"]');
                        let badge = carrinhoLink.querySelector('.carrinho-badge');
                        
                        if (!badge) {
                            badge = document.createElement('span');
                            badge.classList.add('carrinho-badge');
                            carrinhoLink.appendChild(badge);
                        }
                        badge.textContent = data.count; 

                        closeModal();
                        alert('Produto adicionado! Seu carrinho tem ' + data.count + ' itens.');

                    } else {
                        alert('Erro ao adicionar o produto. Tente novamente.');
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição AJAX:', error);
                    alert('Erro de conexão ao adicionar o produto. Verifique db_connect.php e adicionar_carrinho.php.');
                });
            });
        }
    });
    // ----------------------------------------------------------------

    // Função de Pesquisa
    function searchAnel() {
      const searchInput = document.getElementById("pesquisar").value.toLowerCase();
      const cards = document.querySelectorAll(".card");
      let foundAny = false;
      let firstMatch = null;
  
      cards.forEach(card => {
        const title = card.querySelector("h4").textContent.toLowerCase();
        const match = title.includes(searchInput);
  
        card.style.display = match ? "block" : "none";
  
        if (match && !firstMatch) {
          firstMatch = card;
          foundAny = true;
        }
      });
  
      if (firstMatch) {
        setTimeout(() => {
          firstMatch.scrollIntoView({ behavior: "smooth", block: "center" });
        }, 100);
      }
    }

    // Service Worker (Para PWA e Offline)
    if ("serviceWorker" in navigator) {
        window.addEventListener("load", () => {
          // Garante que o nome do arquivo sw está correto
          navigator.serviceWorker.register("/sw.js") 
            .then(reg => console.log("Service Worker registrado com sucesso!"))
            .catch(err => console.log("Erro ao registrar o Service Worker:", err));
        });
    }

  </script>

  <div id="productModal" class="modal-overlay" onclick="closeModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
      <span class="modal-close" onclick="closeModal()">&times;</span>
      <img id="modalImage" src="" alt="Imagem do Produto">
      <h3 id="modalTitle"></h3>
      <p id="modalPrice"></p>
      
      <form id="addToCartForm">
        <input type="hidden" id="modalProductId" name="product_id" value="">
        <button type="submit" class="botao-comprar">Adicionar ao Carrinho</button>
      </form>
    </div>
  </div>
  
</body>
</html>