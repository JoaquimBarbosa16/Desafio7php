<?php

class CalculadoraGeometrica {

    private string $figura;
    private float $valor1;
    private float $valor2;

    public function __construct($figura, $valor1, $valor2 = 0) {
        $this->figura = $figura;
        $this->valor1 = $valor1;
        $this->valor2 = $valor2;
    }

    // Calcular área
    public function calcularArea() {

        switch ($this->figura) {

            case 'quadrado':
                return $this->valor1 * $this->valor1;

            case 'retangulo':
                return $this->valor1 * $this->valor2;

            case 'circulo':
                return pi() * pow($this->valor1, 2);

            default:
                return 0;
        }
    }

    // Nome bonito da figura
    public function getFiguraNome() {
        return match($this->figura) {
            'quadrado' => 'Quadrado',
            'retangulo' => 'Retângulo',
            'circulo' => 'Círculo',
            default => 'Desconhecido'
        };
    }

    // Exibir resultado
    public function exibirResultado() {

        $area = $this->calcularArea();

        return "
        <ul>
            <li><strong>Figura:</strong> {$this->getFiguraNome()}</li>
            <li><strong>Área:</strong> " . number_format($area, 2, ',', '.') . "</li>
        </ul>
        ";
    }
}

?>