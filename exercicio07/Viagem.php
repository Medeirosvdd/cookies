<?php
class Viagem
{
    private string $origem;
    private string $destino;
    private float $dist;
    private float $tempo;
    private float $consumo;
    private float $preco;

    public function __construct($origem, $destino, $dist, $tempo, $consumo, $preco)
    {
        $this->origem = $origem;
        $this->destino = $destino;
        $this->dist = (float)$dist;
        $this->tempo = (float)$tempo;
        $this->consumo = (float)$consumo;
        $this->preco = (float)$preco;
    }

    public function velMedia()
    {
        if ($this->tempo <= 0) return 0;
        return $this->dist / $this->tempo;
    }
    public function litros()
    {
        if ($this->consumo <= 0) return 0;
        return $this->dist / $this->consumo;
    }
    public function custo()
    {
        return $this->litros() * $this->preco;
    }

    public function resumo()
    {
        return "<ul>
        <li>Rota: {$this->origem} → {$this->destino}</li>
        <li>Velocidade média: " . number_format($this->velMedia(), 2, ',', '.') . " km/h</li>
        <li>Consumo estimado: " . number_format($this->litros(), 2, ',', '.') . " L</li>
        <li><strong>Custo estimado: R$ " . number_format($this->custo(), 2, ',', '.') . "</strong></li>
        </ul>";
    }
}
