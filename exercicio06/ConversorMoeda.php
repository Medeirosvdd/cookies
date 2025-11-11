<?php
class ConversorMoeda
{
    public function converter(float $valorBRL, string $moeda, float $cotacao)
    {
        if ($cotacao <= 0) return 0;
        if ($moeda === 'USD' || $moeda === 'EUR') return $valorBRL / $cotacao;
        return 0;
    }
}
