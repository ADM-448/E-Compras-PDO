<?php
require_once "Database.php";

class Clientes
{
    private int $id;
    private string $nome;
    private string $cpf;

    // Construtor flexível para o PDO
    public function __construct(int $id = 0, string $nome = '', string $cpf = '')
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->cpf = $cpf;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getNome(): string
    {
        return $this->nome;
    }
    public function getCpf(): string
    {
        return $this->cpf;
    }

    /**
     * Busca todos os clientes no banco e_compras_pdo
     */
    public static function listarTodos(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM clientes");

        // Esta flag impede que o construtor apague os dados do banco
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, self::class);
    }
}