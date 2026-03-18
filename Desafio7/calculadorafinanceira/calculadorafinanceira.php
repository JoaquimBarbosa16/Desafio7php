<?php

class CalculadoraFinanceira {

    private float $valor;
    private int $parcelas;
    private float $juros; // em %

    public function __construct($valor, $parcelas, $juros) {
        $this->valor = $valor;
        $this->parcelas = $parcelas;
        $this->juros = $juros / 100; // converte para decimal
    }

    // Valor total com juros compostos
    public function calcularTotal() {
        return $this->valor * pow((1 + $this->juros), $this->parcelas);
    }

    // Valor da parcela
    public function calcularParcela() {
        return $this->calcularTotal() / $this->parcelas;
    }

    // Juros pagos
    public function calcularJuros() {
        return $this->calcularTotal() - $this->valor;
    }

    // Exibir resultado
    public function exibirResumo() {

        return "
        <ul>
            <li><strong>Valor da compra:</strong> R$ " . number_format($this->valor, 2, ',', '.') . "</li>
            <li>Parcelas: {$this->parcelas}x</li>
            <li>Taxa de juros: " . number_format($this->juros * 100, 2, ',', '.') . "% ao mês</li>
            <li><strong>Total a pagar:</strong> R$ " . number_format($this->calcularTotal(), 2, ',', '.') . "</li>
            <li>Valor da parcela: R$ " . number_format($this->calcularParcela(), 2, ',', '.') . "</li>
            <li><strong>Juros pagos: R$ " . number_format($this->calcularJuros(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>