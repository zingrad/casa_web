<?php
namespace App\Models;

class Proprietario
{
    private int $id;
    private string $nome;
    private string $contato;
    private string $sexo;
    private string $ativo;

    public function __construct(int $id = null, string $nome = null, string $contato = null, string $sexo = null, string $ativo = null){
        $this->id = $id;
        $this->nome = $nome;
        $this->contato = $contato;
        $this->sexo = $sexo;
        $this->ativo = $ativo;
    }

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function __set($chave, $valor){
        if (property_exists($this, $chave)) {
            $this->$chave = $valor;
        }
    }

    public function toArray(){
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'contato' => $this->contato,
            'sexo' => $this->sexo,
            'ativo' => $this->ativo
        ];
    }

    public function atributosPreenchidos(){
       return array_filter($this->toArray(), fn($valor) => $valor !== null && $valor !== '');
    }
}   