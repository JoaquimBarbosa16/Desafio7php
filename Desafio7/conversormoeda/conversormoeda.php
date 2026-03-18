<?php

class ConversorMoeda {

    private float $valorReais;
    private string $moedaDestino;
    private float $cotacao;

    public function __construct($valorReais, $moedaDestino, $cotacao) {
        $this->valorReais = $valorReais;
        $this->moedaDestino = $moedaDestino;
        $this->cotacao = $cotacao;
    }

    // Converte o valor
    public function converter() {

        switch ($this->moedaDestino) {

            case 'USD':
                return $this->valorReais / $this->cotacao;

            case 'EUR':
                return $this->valorReais / $this->cotacao;

            default:
                return 0;
        }
    }

    // Retorna símbolo
    private function getSimbolo() {
        return match($this->moedaDestino) {
            'USD' => '$',
            'EUR' => '€',
            default => ''
        };
    }

    // Exibir resultado
    public function exibirResultado() {

        $valorConvertido = $this->converter();

        return "
        <ul>
            <li><strong>Valor em reais:</strong> R$ " . number_format($this->valorReais, 2, ',', '.') . "</li>
            <li>Moeda destino: {$this->moedaDestino}</li>
            <li>Cotação utilizada: " . number_format($this->cotacao, 2, ',', '.') . "</li>
            <li><strong>Valor convertido:</strong> {$this->getSimbolo()} " . number_format($valorConvertido, 2, '.', ',') . "</li>
        </ul>
        ";
    }
}

?>