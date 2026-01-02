<?php
require_once "Database.php";

class Venda
{
    private int $id;
    private string $data_venda;
    private float $valor_total;
    private string $forma_pagamento;
    private string $nome_cliente; // Nome que virá do JOIN no SQL

    // Getters para a View usar
    public function getId()
    {
        return $this->id;
    }
    public function getData()
    {
        return date('d/m/Y H:i', strtotime($this->data_venda));
    }
    public function getTotal()
    {
        return $this->valor_total;
    }
    public function getPagamento()
    {
        return $this->forma_pagamento;
    }
    public function getCliente()
    {
        return $this->nome_cliente;
    }

    /**
     * Busca o histórico de vendas unindo com o nome do cliente (INNER JOIN)
     */
    public static function listarTodas(): array
    {
        $pdo = Database::getConnection();
        // Unimos a tabela vendas com clientes para pegar o nome
        $sql = "SELECT v.*, c.nome as nome_cliente 
                FROM vendas v 
                INNER JOIN clientes c ON v.cliente_id = c.id 
                ORDER BY v.data_venda DESC";

        $stmt = $pdo->query($sql);
        // Usamos a flag para preencher os atributos da classe automaticamente
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, self::class);
    }
}