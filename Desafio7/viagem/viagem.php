<?php

class Viagem {

    private string $origem;
    private string $destino;
    private float $distancia;
    private float $tempo;
    private float $consumo; // km/l
    private string $combustivel;

    public function __construct($origem, $destino, $distancia, $tempo, $consumo, $combustivel) {
        $this->origem = $origem;
        $this->destino = $destino;
        $this->distancia = $distancia;
        $this->tempo = $tempo;
        $this->consumo = $consumo;
        $this->combustivel = $combustivel;
    }

    // Velocidade média
    public function calcularVelocidadeMedia() {
        return $this->distancia / $this->tempo;
    }

    // Consumo estimado (litros)
    public function calcularConsumo() {
        return $this->distancia / $this->consumo;
    }

    // Preço combustível
    private function getPrecoCombustivel() {
        if ($this->combustivel === 'etanol') {
            return 4.50;
        } else {
            return 6.00;
        }
    }

    // Custo total da viagem
    public function calcularCusto() {
        return $this->calcularConsumo() * $this->getPrecoCombustivel();
    }

    // Exibir resumo
    public function exibirResumo() {

        return "
        <ul>
            <li><strong>Origem:</strong> {$this->origem}</li>
            <li><strong>Destino:</strong> {$this->destino}</li>
            <li>Distância: {$this->distancia} km</li>
            <li>Tempo estimado: {$this->tempo} h</li>
            <li><strong>Velocidade média:</strong> " . number_format($this->calcularVelocidadeMedia(), 2, ',', '.') . " km/h</li>
            <li>Consumo estimado: " . number_format($this->calcularConsumo(), 2, ',', '.') . " L</li>
            <li><strong>Custo da viagem: R$ " . number_format($this->calcularCusto(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>