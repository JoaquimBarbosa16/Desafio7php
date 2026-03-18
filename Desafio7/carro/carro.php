<?php

class Carro {

    private string $modelo;
    private string $combustivel;
    private float $tanque;
    private float $consumo;

    public function __construct($modelo, $combustivel, $tanque, $consumo) {
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->tanque = $tanque;
        $this->consumo = $consumo;
    }

    // Preço do combustível
    private function getPrecoCombustivel() {
        if ($this->combustivel === 'etanol') {
            return 4.50;
        } else {
            return 6.00;
        }
    }

    // Autonomia (km)
    public function calcularAutonomia() {
        return $this->tanque * $this->consumo;
    }

    // Custo por km
    public function calcularCustoPorKm() {
        return $this->getPrecoCombustivel() / $this->consumo;
    }

    // Verifica revisão (ex: a cada 10.000 km)
    public function verificarRevisao($kmRodados) {
        if ($kmRodados >= 10000) {
            return "Precisa de revisão 🔧";
        }
        return "Revisão em dia ✅";
    }

    // Exibir dados
    public function exibirResumo($kmRodados) {

        return "
        <ul>
            <li><strong>Modelo:</strong> {$this->modelo}</li>
            <li>Combustível: {$this->combustivel}</li>
            <li>Tanque: {$this->tanque} L</li>
            <li>Consumo: {$this->consumo} km/L</li>
            <li><strong>Autonomia:</strong> " . number_format($this->calcularAutonomia(), 2, ',', '.') . " km</li>
            <li>Custo por km: R$ " . number_format($this->calcularCustoPorKm(), 2, ',', '.') . "</li>
            <li><strong>Status:</strong> " . $this->verificarRevisao($kmRodados) . "</li>
        </ul>
        ";
    }
}

?>