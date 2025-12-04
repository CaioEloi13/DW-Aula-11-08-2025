<?php
class Aluno {
    public $nome;
    public $nascimento;   // formato YYYY-MM-DD
    public $curso;
    public $matricula;

    public function __construct($nome, $nascimento, $curso, $matricula) {
        $this->nome = $nome;
        $this->nascimento = $nascimento;
        $this->curso = $curso;
        $this->matricula = $matricula;
    }

    public function idade() {
        $nasc = new DateTime($this->nascimento);
        $hoje = new DateTime();
        return $hoje->diff($nasc)->y;
    }
}