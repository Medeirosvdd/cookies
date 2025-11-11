<?php
class Pessoa
{
    private string $nome;
    private float $peso;
    private float $altura;

    public function __construct($nome, $peso, $altura)
    {
        $this->nome = $nome;
        $this->peso = (float)$peso;
        $this->altura = (float)$altura;
    }

    public function imc()
    {
        if ($this->altura <= 0) return 0;
        return $this->peso / ($this->altura * $this->altura);
    }

    public function classe()
    {
        $i = $this->imc();
        if ($i < 18.5) return "Abaixo do peso";
        if ($i < 25) return "Normal";
        if ($i < 30) return "Sobrepeso";
        return "Obesidade";
    }

    public function resumo()
    {
        return "<ul>
        <li>Nome: {$this->nome}</li>
        <li>IMC: " . number_format($this->imc(), 2, ',', '.') . "</li>
        <li>Classificação: <strong>{$this->classe()}</strong></li>
        </ul>";
    }
}
