<?php
require_once "Database.php";

class Produto
{
    // Mantendo os atributos originais do seu projeto
    private int $id;
    private string $descricao;
    private float $preco;
    private string $imagem;

    // Construtor flexível com valores padrão para o PDO não conflitar
    public function __construct(int $id = 0, string $descricao = "", float $preco = 0.00, string $imagem = "")
    {
        $this->id = $id;
        $this->descricao = $descricao;
        $this->preco = $preco;
        $this->imagem = $imagem;
    }

    // Getters para acessar os dados nas Views
    public function getId(): int
    {
        return $this->id;
    }
    public function getDescricao(): string
    {
        return $this->descricao;
    }
    public function getPreco(): float
    {
        return $this->preco;
    }
    public function getImagem(): string
    {
        return $this->imagem;
    }

    /**
     * Busca todos os produtos do banco de dados
     * @return Produto[] Retorna um array de objetos da classe Produto
     */
    public static function listarTodos(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM produtos");

        // A flag PDO::FETCH_PROPS_LATE garante que o construtor rode ANTES
        // do PDO preencher as propriedades com os dados do banco.
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, self::class);
    }

    /**
     * Busca um produto específico pelo ID
     */
    public static function buscarPorId(int $id): ?Produto
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        // 1. Definimos o modo de busca separadamente para a classe e a flag de propriedades tardias
        $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, self::class);

        // 2. Agora o fetch() sabe que deve usar as configurações acima
        $produto = $stmt->fetch();

        return $produto ?: null;
    }
    /**
     * Insere um novo produto no banco de dados
     * @return bool Retorna verdadeiro se o produto foi salvo
     */
    public function inserir(): bool
    {
        $pdo = Database::getConnection();
        $sql = "INSERT INTO produtos (descricao, preco, imagem) VALUES (:desc, :pre, :img)";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':desc' => $this->descricao,
            ':pre'  => $this->preco,
            ':img'  => $this->imagem
        ]);
    }

    /**
     * Filtra produtos pelo nome/descrição
     */
    public static function buscarPorNome(string $nome): array
    {
        $pdo = Database::getConnection();
        // Usamos o operador LIKE para buscas parciais
        $sql = "SELECT * FROM produtos WHERE descricao LIKE :nome";
        $stmt = $pdo->prepare($sql);

        // O sinal de % permite que ele ache o termo em qualquer parte do texto
        $stmt->execute([':nome' => "%$nome%"]);

        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, self::class);
    }
}