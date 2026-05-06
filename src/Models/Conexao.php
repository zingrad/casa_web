<?php

namespace App\Models;

use PDO;
use PDOException;

class Conexao
{
    private static $conexao;

    protected static function getConexao()
    {
        if (self::$conexao === null):
            $inf = "mysql:host=localhost;dbname=casaweb";
            try {
                self::$conexao = new PDO($inf, "root", "", [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"]);
                self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erro ao conectar com o banco de dados" . $e->getMessage());
            }
        endif;
        return self::$conexao;
    }

    protected static function closeConexao(){
        self::$conexao = null;
    }

    protected function executarConsulta($sql, $valores = []){
        try {
          $stmt = self::getConexao()->prepare($sql);
          foreach ($valores as $key => $value):
            $stmt->bindValue($key + 1, $value);
          endforeach;
          $stmt->execute();
          return $stmt;
        } catch (PDOException $e) {
            die("Erro ao executar consulta no banco de dados." . $e->getMessage());
        }
    }
}
