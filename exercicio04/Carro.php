<?php
class Carro
{
    private string $modelo;
    private string $combustivel;
    private float $tanque;
    private float $consumo;
    private float $precoComb;
    private int $kmRodados;

    public function __construct($modelo, $combustivel, $tanque, $consumo, $precoComb, $kmRodados)
    {
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->tanque = (float)$tanque;
        $this->consumo = (float)$consumo;
        $this->precoComb = (float)$precoComb;
        $this->kmRodados = (int)$kmRodados;
    }

    public function autonomia()
    {
        return $this->tanque * $this->consumo;
    }

    public function custoPorKm()
    {
        if ($this->consumo <= 0) return 0;
        $litroPorKm = 1 / $this->consumo;
        return $litroPorKm * $this->precoComb;
    }

    public function precisaRevisao()
    {
        return $this->kmRodados >= 10000 ? "Sim" : "Não";
    }

    public function resumo()
    {
        return "<ul>
        <li>Modelo: {$this->modelo} ({$this->combustivel})</li>
        <li>Autonomia: " . number_format($this->autonomia(), 2, ',', '.') . " km</li>
        <li>Custo por km: R$ " . number_format($this->custoPorKm(), 2, ',', '.') . "</li>
        <li>Precisa de revisão: <strong>{$this->precisaRevisao()}</strong></li>
        </ul>";
    }
}
