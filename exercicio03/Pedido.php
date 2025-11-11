<?php
class Pedido
{
    private string $produto;
    private int $qtd;
    private float $preco;
    private string $tipo;

    public function __construct($produto, $qtd, $preco, $tipo)
    {
        $this->produto = $produto;
        $this->qtd = (int)$qtd;
        $this->preco = (float)$preco;
        $this->tipo = $tipo === 'premium' ? 'premium' : 'normal';
    }

    public function totalBruto()
    {
        return $this->qtd * $this->preco;
    }
    public function desconto()
    {
        return $this->tipo === 'premium' ? $this->totalBruto() * 0.10 : 0;
    }
    public function imposto()
    {
        return ($this->totalBruto() - $this->desconto()) * 0.08;
    }
    public function totalFinal()
    {
        return $this->totalBruto() - $this->desconto() + $this->imposto();
    }

    public function resumo()
    {
        return "<ul>    
        <li>Produto: {$this->produto}</li>
        <li>Quantidade: {$this->qtd}</li>
        <li>Preço unitário: R$ " . number_format($this->preco, 2, ',', '.') . "</li>
        <li>Total bruto: R$ " . number_format($this->totalBruto(), 2, ',', '.') . "</li>
        <li>Desconto: R$ " . number_format($this->desconto(), 2, ',', '.') . "</li>
        <li>Imposto: R$ " . number_format($this->imposto(), 2, ',', '.') . "</li>
        <li><strong>Total final: R$ " . number_format($this->totalFinal(), 2, ',', '.') . "</strong></li>
        </ul>";
    }
}
