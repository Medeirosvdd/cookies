<?php
class Aluno {
    private string $nome;
    private string $disciplina;
    private float $n1;
    private float $n2;
    private float $n3;

    public function __construct($nome,$disciplina,$n1,$n2,$n3){
        $this->nome=$nome;
        $this->disciplina=$disciplina;
        $this->n1=(float)$n1;
        $this->n2=(float)$n2;
        $this->n3=(float)$n3;
    }

    public function media(){
        return ($this->n1+$this->n2+$this->n3)/3;
    }

    public function status(){
        $m=$this->media();
        if($m>=7) return "Aprovado";
        if($m>=5) return "Recuperação";
        return "Reprovado";
    }

    public function resumo(){
        $m=$this->media();
        return "<ul>
        <li>Aluno: {$this->nome}</li>
        <li>Disciplina: {$this->disciplina}</li>
        <li>Média: ".number_format($m,2,',','.')."</li>
        <li>Status: <strong>{$this->status()}</strong></li>
        </ul>";
    }
}
