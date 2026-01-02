# 🛒 E-Compras PDO - Sistema de Vendas

> **Desenvolvido por:** Ademar Full Stack PHP
> **Status:** ✅ Concluído (Versão 1.0)

Bem-vindo ao **E-Compras**, um sistema de e-commerce robusto desenvolvido como projeto acadêmico de Engenharia de Software. Este projeto não usa frameworks prontos (como Laravel), mas sim **PHP Puro (Vanilla)** estruturado no padrão **MVC (Model-View-Controller)**.

O objetivo é demonstrar domínio sobre a base da web: como o servidor conversa com o banco de dados, como organizar arquivos profissionalmente e como criar interfaces dinâmicas.

---

## 🚀 Tecnologias Utilizadas

- **Linguagem:** PHP 8+ (Orientado a Objetos)
- **Banco de Dados:** MySQL (via conexão PDO Segura)
- **Frontend:** HTML5, CSS3 Moderno (CSS Grid/Flexbox), jQuery (para AJAX)
- **Servidor:** Apache (XAMPP)

---

## 📂 Guia do Viajante: Entendendo a Estrutura (Para Iniciantes)

Se você está começando agora na programação, aqui vai uma explicação detalhada de "quem é quem" no projeto. O sistema é dividido em pastas para que o código não vire uma bagunça.

### 1. O Porteiro (`src/index.php`)

Este é o arquivo mais importante. **Tudo começa aqui.**

- **O que ele faz:** Ele funciona como um "Roteador". Quando você clica em qualquer link no site, você na verdade está voltando para este arquivo. Ele olha a URL (ex: `index.php?metodo=meusPedidos`), descobre o que você quer fazer e chama o **Controlador** para resolver. Ninguém entra no sistema sem passar por ele.

### 2. O Cérebro (`src/classes/Controlador.php`)

- **O que ele faz:** É o gerente. Ele não sabe desenhar a tela (HTML) e nem sabe guardar dados (Banco), mas ele manda em quem sabe.
- **Como funciona:** Se o usuário pede "Ver Carrinho", o Controlador grita para o Banco: _"Ei, me dá os produtos!"_, e depois grita para a View: _"Ei, desenha esses produtos pro usuário!"_.

### 3. Os Modelos (`src/classes/`)

Estes arquivos representam as coisas do mundo real. Eles são os únicos autorizados a falar com o Banco de Dados.

- **`Database.php`:** É a ponte. Ele cria a conexão segura com o MySQL. Usamos um padrão chamado _Singleton_ para garantir que só exista uma conexão aberta por vez (economia de memória).
- **`Produto.php`:** Sabe tudo sobre produtos (preço, descrição, imagem). Sabe buscar, salvar e filtrar produtos no banco.
- **`Clientes.php`:** Gerencia os usuários.
- **`Venda.php`:** Cuida do histórico. Sabe fazer relatórios de quem comprou o quê.

### 4. As Telas (`src/public/`)

Aqui fica o visual. É o que o usuário vê. **Não tem lógica complexa aqui**, apenas HTML e um pouquinho de PHP para exibir as variáveis.

- **`shared/` (Header e Footer):** Sabe aquele menu e aquele rodapé que aparecem em todas as páginas? Eles ficam aqui. Criamos uma vez só e importamos em tudo (para não repetir código).
- **`carrinho/index.php`:** A tela do carrinho. Ela tem um "segredo": usa **Javascript (AJAX)** para atualizar o preço total sem precisar recarregar a página (aquele "piscar" de tela chato).
- **`venda/`:** Telas de sucesso e histórico de pedidos.

### 5. O Estilo (`src/lib/style.css`)

- **O que ele faz:** É a maquiagem do site. Define cores, sombras, animações dos botões e garante que o site fique bonito no celular (Responsividade).

---

## ⚙️ Como Funciona o Fluxo (Passo a Passo)

Imagine que o usuário clicou em **"Finalizar Pedido"**. O que acontece nos bastidores?

1.  **Clique:** O formulário envia os dados para `index.php?metodo=finalizarCarrinho`.
2.  **Roteamento:** O `index.php` vê o pedido e aciona o `Controlador`.
3.  **Processamento:** O `Controlador` pega os itens da sessão (carrinho).
4.  **Banco de Dados:** O Controlador chama o `Venda.php` e diz: "Salve isso no banco".
5.  **Transação:** O sistema abre uma "Transação PDO". Isso significa: ou salva **tudo** (venda + itens), ou não salva **nada**. Se a luz acabar no meio, não fica registro pela metade.
6.  **Resposta:** Se der tudo certo, o Controlador carrega o arquivo `public/venda/sucesso.php` para mostrar o cartão verde de "Sucesso!".

---

## 🛠️ Como Rodar este Projeto

1.  **Instale o XAMPP:** Certifique-se de ter o PHP e o MySQL rodando.
2.  **Banco de Dados:**
    - Abra o MySQL Workbench ou PHPMyAdmin.
    - Crie um banco chamado `e_compras_pdo`.
    - Importe o arquivo `database.sql` que está na raiz do projeto.
3.  **Configuração:**
    - Verifique o arquivo `src/classes/Database.php`.
    - Se o seu MySQL usa a porta 3306 (padrão), mude lá. (Neste projeto foi usada a **3307**).
4.  **Acesse:**
    - Coloque a pasta do projeto em `htdocs`.
    - Acesse `http://localhost/SeuProjeto/src/index.php`.

---

> _"Programação não é sobre o que você sabe, é sobre o que você consegue descobrir."_
