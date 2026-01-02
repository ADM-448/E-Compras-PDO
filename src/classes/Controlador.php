<?php
// Iniciamos a sessão apenas se ela ainda não existir
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Para resetar Cache:
// session_destroy();
// header(
//     "Location: index.php"
// );
require_once "Produto.php";
require_once "Clientes.php";
class Controlador
{
    /**
     * Página Inicial: Lista os produtos vindos do banco e_compras_pdo
     */
    public function index()
    {
        $termo = $_GET['busca'] ?? null;
        // Se houver busca, filtra; senão, lista todos
        $produtos = ($termo) ? Produto::buscarPorNome($termo) : Produto::listarTodos();
        require_once "public/home/home.php";
    }
    /**
     * Adiciona itens ao carrinho usando sessões
     */
    public function inserirCarrinho()
    {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $existe = false;

            if (isset($_SESSION['carrinho'])) {
                foreach ($_SESSION['carrinho'] as &$item) {
                    if ($item['id'] == $id) {
                        $item['qtde']++;
                        $existe = true;
                        break;
                    }
                }
            }

            if (!$existe) {
                $produto = Produto::buscarPorId($id);
                if ($produto) {
                    $_SESSION['carrinho'][] = [
                        'id'        => $produto->getId(),
                        'descricao' => $produto->getDescricao(),
                        'preco'     => $produto->getPreco(),
                        'imagem'    => $produto->getImagem(),
                        'qtde'      => 1
                    ];
                }
            }
            $this->atualizarContador();
        }

        // AJUSTE: Use $listaClientes para bater com a sua View
        $listaClientes = Clientes::listarTodos();
        require_once "public/carrinho/index.php";
    }

    public function removerItem()
    {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            if (isset($_SESSION['carrinho'])) {
                foreach ($_SESSION['carrinho'] as $chave => $item) {
                    if ($item['id'] == $id) {
                        unset($_SESSION['carrinho'][$chave]);
                        break;
                    }
                }
                $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
            }
            $this->atualizarContador();
        }
        // AJUSTE: Use o mesmo nome aqui também
        $listaClientes = Clientes::listarTodos();
        require_once "public/carrinho/index.php";
    }

    public function atualizarCarrinho()
    {
        if ($_POST) {
            $id = (int)$_POST['id'];
            $quantidade = (int)$_POST['quantidade'];
            $resposta = ['sucesso' => false];

            if (isset($_SESSION['carrinho'])) {
                $totalGeral = 0;
                foreach ($_SESSION['carrinho'] as &$item) {
                    if ($item['id'] == $id) {
                        $item['qtde'] = $quantidade;
                        // Cálculo do novo subtotal deste item
                        $resposta['subtotal'] = 'R$ ' . number_format($item['preco'] * $item['qtde'], 2, ',', '.');
                    }
                    $totalGeral += ($item['preco'] * $item['qtde']);
                }

                $resposta['sucesso'] = true;
                $resposta['totalGeral'] = 'R$ ' . number_format($totalGeral, 2, ',', '.');

                $this->atualizarContador();
                $resposta['badge'] = $_SESSION['qtdeProduto'];
            }

            // Retornamos os dados para o AJAX
            header('Content-Type: application/json');
            echo json_encode($resposta);
            exit; // Importante para não carregar o HTML da View junto
        }
    }
    /**
     * Mantém o total de itens atualizado para o ícone do header
     */
    private function atualizarContador()
    {
        $total = 0;
        if (isset($_SESSION['carrinho'])) {
            foreach ($_SESSION['carrinho'] as $item) {
                $total += $item['qtde'];
            }
        }
        $_SESSION['qtdeProduto'] = $total;
    }

    public function finalizarCarrinho()
    {
        if ($_POST && isset($_SESSION['carrinho'])) {
            $clienteId = (int)$_POST['cliente'];
            $formaPag  = $_POST['formapagamento'];
            $total     = 0;

            // Calculamos o total real do carrinho
            foreach ($_SESSION['carrinho'] as $item) {
                $total += ($item['preco'] * $item['qtde']);
            }

            $pdo = Database::getConnection();

            try {
                // INÍCIO DA TRANSAÇÃO: Ou salva tudo, ou nada.
                $pdo->beginTransaction();

                // 1. Inserir na tabela 'vendas'
                $sqlVenda = "INSERT INTO vendas (cliente_id, valor_total, forma_pagamento) 
                         VALUES (:cli, :tot, :pag)";
                $stmtVenda = $pdo->prepare($sqlVenda);
                $stmtVenda->execute([
                    ':cli' => $clienteId,
                    ':tot' => $total,
                    ':pag' => $formaPag
                ]);

                // Pegamos o ID da venda que acabou de ser gerada
                $vendaId = $pdo->lastInsertId();

                // 2. Inserir cada item do carrinho na tabela 'itens_venda'
                $sqlItens = "INSERT INTO itens_venda (venda_id, produto_id, quantidade, preco_unitario) 
                         VALUES (:vid, :pid, :qtd, :pre)";
                $stmtItens = $pdo->prepare($sqlItens);

                foreach ($_SESSION['carrinho'] as $item) {
                    $stmtItens->execute([
                        ':vid' => $vendaId,
                        ':pid' => $item['id'],
                        ':qtd' => $item['qtde'],
                        ':pre' => $item['preco']
                    ]);
                }

                // Se chegou aqui sem erros, confirma no banco
                $pdo->commit();

                // Limpa o carrinho e redireciona com sucesso
                unset($_SESSION['carrinho']);
                unset($_SESSION['qtdeProduto']);

                require_once "public/venda/sucesso.php";
            } catch (Exception $e) {
                // Se der qualquer erro (queda de luz, erro de SQL), desfaz tudo
                $pdo->rollBack();
                die("Erro crítico ao salvar venda: " . $e->getMessage());
            }
        }
    }
    public function cadastrarProduto()
    {
        if ($_POST) {
            $descricao = $_POST['descricao'];
            $preco = (float)$_POST['preco'];
            $nomeImagem = "default.png"; // Imagem padrão caso o upload falhe

            // Lógica de Upload de Imagem
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
                $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
                // Geramos um nome único para evitar sobrescrever arquivos com o mesmo nome
                $nomeImagem = md5(uniqid()) . "." . $extensao;
                $destino = "lib/img/" . $nomeImagem;

                if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                    die("Erro ao mover o arquivo para a pasta de imagens.");
                }
            }

            // Criamos o objeto Produto e salvamos via PDO
            $produto = new Produto(0, $descricao, $preco, $nomeImagem);
            if ($produto->inserir()) {
                header("Location: index.php?arquivo=Controlador&metodo=index");
                exit;
            }
        }

        require_once "public/produto/form_cadastro.php";
    }
    public function meusPedidos()
    {
        // 1. Carrega a lógica (O arquivo da classe)
        require_once "classes/Venda.php";

        // 2. Busca os dados no banco via PDO
        $pedidos = Venda::listarTodas();

        // 3. Carrega o visual (A interface)
        require_once "public/venda/lista.php";
    }
    public function detalhes()
    {
        $id = (int)($_GET['id'] ?? 0);
        $produto = Produto::buscarPorId($id); // Usa o método PDO que criamos

        if (!$produto) {
            header("Location: index.php");
            exit;
        }
        require_once "public/produto/detalhes.php";
    }



    public function faleConosco()
    {
        // 1. Se o formulário foi enviado (POST)
        if ($_POST) {
            //Pegamos pelo 'name' que vamos criar no HTML
            $nome    = $_POST['nome_contato'];
            $assunto = $_POST['tipo_assunto'];
            $msg     = $_POST['mensagem_texto'];

            echo "<script>alert('Recebido: $assunto de $nome');</script>";
            echo "<script>window.location='index.php';</script>";
            exit;
        }

        // 2. Se não foi enviado, apenas mostra o formulário (GET)
        require_once "public/institucional/contato.php";
    }
}