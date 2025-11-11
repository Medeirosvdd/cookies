<?php
class ReservaHotel
{
    private string $hospede;
    private int $noites;
    private string $quarto;

    public function __construct($hospede, $noites, $quarto)
    {
        $this->hospede = $hospede;
        $this->noites = (int)$noites;
        $this->quarto = $quarto;
    }

    public function precoNoite()
    {
        $map = ['simples' => 120, 'luxo' => 200, 'suíte' => 350];
        return $map[strtolower($this->quarto)] ?? 120;
    }

    public function total()
    {
        $base = $this->precoNoite() * $this->noites;
        $desc = $this->noites > 5 ? $base * 0.10 : 0;
        return $base - $desc;
    }

    public function mensagem()
    {
        return "Bem-vindo(a), {$this->hospede}. Quarto: {$this->quarto}. Valor total: R$ " . number_format($this->total(), 2, ',', '.');
    }
}
