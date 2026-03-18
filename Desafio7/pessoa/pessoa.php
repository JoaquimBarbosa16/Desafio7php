<?php

class Pessoa {

    private string $nome;
    private float $peso;
    private float $altura;

    public function __construct($nome, $peso, $altura) {
        $this->nome = $nome;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    // Calcula IMC
    public function calcularIMC() {
        return $this->peso / ($this->altura * $this->altura);
    }

    // Classificação
    public function getClassificacao() {
        $imc = $this->calcularIMC();

        if ($imc < 18.5) {
            return "Abaixo do peso ⚠️";
        } elseif ($imc < 25) {
            return "Peso normal ✅";
        } elseif ($imc < 30) {
            return "Sobrepeso ⚠️";
        } else {
            return "Obesidade ❌";
        }
    }

    // Exibir resultado
    public function exibirResultado() {
        $imc = $this->calcularIMC();

        return "
        <ul>
            <li><strong>Nome:</strong> {$this->nome}</li>
            <li>Peso: {$this->peso} kg</li>
            <li>Altura: {$this->altura} m</li>
            <li><strong>IMC:</strong> " . number_format($imc, 2, ',', '.') . "</li>
            <li><strong>Classificação:</strong> {$this->getClassificacao()}</li>
        </ul>
        ";
    }
}

?>