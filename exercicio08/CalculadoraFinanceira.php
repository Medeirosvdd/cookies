<?php
class CalculadoraFinanceira
{
    public function parcela(float $valor, float $juros, int $n)
    {
        $j = $juros;
        if ($n <= 0) return 0;
        return $valor * pow(1 + $j, $n) / $n;
    }
    public function total(float $valor, float $juros, int $n)
    {
        return $this->parcela($valor, $juros, $n) * $n;
    }
    public function jurosPagos(float $valor, float $juros, int $n)
    {
        return $this->total($valor, $juros, $n) - $valor;
    }
}
