<?php

class Produto {

    private string $nome;
    private int $quantidade;
    private float $valor;

    public function __construct($nome, $quantidade, $valor) {
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->valor = $valor;
    }

    // Entrada no estoque
    public function entrada(int $qtd) {
        $this->quantidade += $qtd;
    }

    // Saída do estoque
    public function saida(int $qtd) {
        if ($qtd > $this->quantidade) {
            return "❌ Estoque insuficiente!";
        }

        $this->quantidade -= $qtd;
        return "✅ Saída realizada!";
    }

    // Valor total em estoque
    public function valorTotal() {
        return $this->quantidade * $this->valor;
    }

    // Exibir dados
    public function exibirResumo() {
        return "
        <ul>
            <li><strong>Produto:</strong> {$this->nome}</li>
            <li>Quantidade em estoque: {$this->quantidade}</li>
            <li>Valor unitário: R$ " . number_format($this->valor, 2, ',', '.') . "</li>
            <li><strong>Valor total: R$ " . number_format($this->valorTotal(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>