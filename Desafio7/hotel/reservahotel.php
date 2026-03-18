<?php

class ReservaHotel {

    private string $nome;
    private int $noites;
    private string $tipoQuarto;

    public function __construct($nome, $noites, $tipoQuarto) {
        $this->nome = $nome;
        $this->noites = $noites;
        $this->tipoQuarto = $tipoQuarto;
    }

    // Preço por tipo de quarto
    private function getPrecoQuarto() {
        switch ($this->tipoQuarto) {
            case 'simples':
                return 120;
            case 'luxo':
                return 200;
            case 'suite':
                return 350;
            default:
                return 0;
        }
    }

    // Total sem desconto
    public function calcularTotal() {
        return $this->noites * $this->getPrecoQuarto();
    }

    // Desconto (10% se > 5 noites)
    public function calcularDesconto() {
        if ($this->noites > 5) {
            return $this->calcularTotal() * 0.10;
        }
        return 0;
    }

    // Total final
    public function calcularTotalFinal() {
        return $this->calcularTotal() - $this->calcularDesconto();
    }

    // Mensagem final
    public function exibirResumo() {

        return "
        <ul>
            <li><strong>Hóspede:</strong> {$this->nome}</li>
            <li>Tipo de quarto: {$this->tipoQuarto}</li>
            <li>Noites: {$this->noites}</li>
            <li>Valor por noite: R$ " . number_format($this->getPrecoQuarto(), 2, ',', '.') . "</li>
            <li>Total sem desconto: R$ " . number_format($this->calcularTotal(), 2, ',', '.') . "</li>
            <li>Desconto: R$ " . number_format($this->calcularDesconto(), 2, ',', '.') . "</li>
            <li><strong>Total final: R$ " . number_format($this->calcularTotalFinal(), 2, ',', '.') . "</strong></li>
            <li><strong>Bem-vindo(a), {$this->nome}! Aproveite sua estadia 🏨</strong></li>
        </ul>
        ";
    }
}

?>