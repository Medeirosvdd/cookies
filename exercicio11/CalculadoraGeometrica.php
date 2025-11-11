<?php
class CalculadoraGeometrica
{
    public function area(string $figura, array $params)
    {
        $f = strtolower($figura);
        if ($f === 'quadrado') {
            $lado = (float)($params['lado'] ?? 0);
            return $lado * $lado;
        }
        if ($f === 'retângulo' || $f === 'retangulo') {
            $b = (float)($params['base'] ?? 0);
            $h = (float)($params['altura'] ?? 0);
            return $b * $h;
        }
        if ($f === 'círculo' || $f === 'circulo') {
            $r = (float)($params['raio'] ?? 0);
            return pi() * $r * $r;
        }
        return 0;
    }
}
