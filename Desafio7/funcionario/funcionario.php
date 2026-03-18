<?php

class Funcionario {

    private string $nome;
    private string $cargo;
    private float $salario;
    private int $cargaHoraria;

    // Construtor
    public function __construct($nome, $cargo, $salario, $cargaHoraria) {
        $this->nome = $nome;
        $this->cargo = $cargo;
        $this->salario = $salario;
        $this->cargaHoraria = $cargaHoraria;
    }

    // Retorna nome e cargo
    public function getResumo() {
        return "Funcionário: {$this->nome}, Cargo: {$this->cargo}";
    }

    // Calcula valor da hora
    public function calcularValorHora() {
        return $this->salario / ($this->cargaHoraria * 4);
    }

    // Calcula bônus
    public function calcularSalarioComBonus(float $bonus) {
        return $this->salario + $bonus;
    }

    // Calcula hora extra (50% a mais)
    public function calcularHoraExtra(int $horasExtras) {
        return $this->calcularValorHora() * 1.5 * $horasExtras;
    }

    // Exibe tudo formatado
    public function exibirDetalhes(float $bonus, int $horasExtras) {

        $valorHora = $this->calcularValorHora();
        $valorExtra = $this->calcularHoraExtra($horasExtras);
        $salarioFinal = $this->salario + $valorExtra + $bonus;

        return "
        <ul>
            <li><strong>{$this->getResumo()}</strong></li>
            <li>Salário base: R$ " . number_format($this->salario, 2, ',', '.') . "</li>
            <li>Valor da hora: R$ " . number_format($valorHora, 2, ',', '.') . "</li>
            <li>Horas extras ({$horasExtras}h): R$ " . number_format($valorExtra, 2, ',', '.') . "</li>
            <li>Bônus: R$ " . number_format($bonus, 2, ',', '.') . "</li>
            <li><strong>Salário final: R$ " . number_format($salarioFinal, 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>