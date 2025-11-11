<?php
class Produto
{
    private string $nome;
    private int $estoque;
    private float $valor;

    public function __construct($nome, $estoque, $valor)
    {
        $this->nome = $nome;
        $this->estoque = (int)$estoque;
        $this->valor = (float)$valor;
    }

    public function entrada($qtd)
    {
        $this->estoque += max(0, (int)$qtd);
    }
    public function saida($qtd)
    {
        $this->estoque = max(0, $this->estoque - (int)$qtd);
    }
    public function totalEstoque()
    {
        return $this->estoque * $this->valor;
    }

    public function resumo()
    {
        return "<ul>
        <li>Produto: {$this->nome}</li>
        <li>Estoque: {$this->estoque}</li>
        <li>Valor unitário: R$ " . number_format($this->valor, 2, ',', '.') . "</li>
        <li><strong>Total em estoque: R$ " . number_format($this->totalEstoque(), 2, ',', '.') . "</strong></li>
        </ul>";
    }
}
