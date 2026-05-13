<?php
require_once "Usuario.php";

class Empresa extends Usuario {
    private $cnpj;
    private $nomeEmpresa;

    public function __construct($nome, $email, $cnpj, $nomeEmpresa) {
        parent::__construct($nome, $email);
        $this->cnpj = $cnpj;
        $this->nomeEmpresa = $nomeEmpresa;
    }

    public function getCnpj() { return $this->cnpj; }
    public function setCnpj($cnpj) { $this->cnpj = $cnpj; }

    public function getNomeEmpresa() { return $this->nomeEmpresa; }
    public function setNomeEmpresa($nomeEmpresa) { $this->nomeEmpresa = $nomeEmpresa; }

    public function exibirDados() {
        return parent::exibirDados() .
               "CNPJ: $this->cnpj <br>" .
               "Empresa: $this->nomeEmpresa <br><br>";
    }
}