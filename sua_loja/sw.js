const CACHE_NAME = 'joias-alzen-cache-v3'; // Aumente a versão (v1, v2, v3) cada vez que mudar o Service Worker ou arquivos
const urlsToCache = [
    // Páginas PHP (As rotas são cacheadas)
    '/', 
    '/index.php',
    '/carrinho.php',
    '/checkout.php',
    '/obrigado.php',
    
    // Arquivos de Lógica e Manifest
    '/manifest.json',
    // '/sw.js', // O service worker não precisa cachear a si mesmo

    // Imagens (Adicione todas as suas imagens críticas aqui)
    'imagens/633387442099591.jpg', 
    'imagens/pexels-anna-nekrashevich-8516783.jpg',
    'imagens/pexels-joelle-khaled-2150196733-31715498.jpg',
    'imagens/ChatGPT Image 23 de abr. de 2025, 09_09_51.png',
    'imagens/ChatGPT Image 23 de abr. de 2025, 09_07_23.png',
    'imagens/ChatGPT Image 23 de abr. de 2025, 09_15_39.png',
    'imagens/ChatGPT Image 23 de abr. de 2025, 09_13_04.png',
];

// Instalação: Abre o cache e adiciona todos os recursos
self.addEventListener('install', event => {
    console.log('Service Worker: Evento de Instalação.');
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('Service Worker: Cache aberto e adicionando arquivos.');
                return cache.addAll(urlsToCache).catch(error => {
                    // É normal que arquivos PHP de POST/GET (como adicionar_carrinho.php) falhem aqui e sejam excluídos.
                    console.error('Service Worker: Falha ao cachear um arquivo essencial.', error);
                });
            })
            .then(() => self.skipWaiting()) // Força o novo SW a assumir o controle imediatamente
    );
});

// Intercepta requisições e serve do cache (Estratégia Cache First)
self.addEventListener('fetch', event => {
    // Exclui as requisições POST para não tentar cachear a lógica de back-end
    if (event.request.method !== 'GET') {
        return; 
    }

    event.respondWith(
        caches.match(event.request)
            .then(response => {
                // Se o recurso estiver no cache, retorna
                if (response) {
                    return response;
                }
                // Se não, faz a requisição normal à rede
                return fetch(event.request);
            })
    );
});

// Ativação: Remove caches antigos para economizar espaço
self.addEventListener('activate', event => {
    console.log('Service Worker: Evento de Ativação.');
    const cacheWhitelist = [CACHE_NAME];
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheWhitelist.indexOf(cacheName) === -1) {
                        console.log('Service Worker: Removendo cache antigo:', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});