<?php
require_once "Usuario.php";

class Psicologo extends Usuario {
    private $crp;
    private $especialidade;

    public function __construct($nome, $email, $crp, $especialidade) {
        parent::__construct($nome, $email);
        $this->crp = $crp;
        $this->especialidade = $especialidade;
    }

    public function getCrp() { return $this->crp; }
    public function setCrp($crp) { $this->crp = $crp; }

    public function getEspecialidade() { return $this->especialidade; }
    public function setEspecialidade($especialidade) { $this->especialidade = $especialidade; }

    public function exibirDados() {
        return parent::exibirDados() .
               "CRP: $this->crp <br>" .
               "Especialidade: $this->especialidade <br><br>";
    }
}