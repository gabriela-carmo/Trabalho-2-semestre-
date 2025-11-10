<?php
/******************************************************************************
Curso: Engenharia de Software
Disciplina: Linguagem e Técnicas de Programação
Professor: José Carlos Flores
Turma: ESOFT-2A
25061054-2 - Ana Luiza Ferreira Braga
 25001795-2 - Christian Romanichen
 25178005-2 - Gabriela Oliveira do Carmo
 25004001-2 - Leonardo Andretta
 25004001-2 - Yuri Menegat
Data: 04 de novembro de 2025
Descritivo: 
*******************************************************************************/
class Database {
    private $host = 'localhost';
    private $db_name = 'escola_db';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password,
                array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
            );
        } catch(PDOException $exception) {
            echo "Erro de conexão: " . $exception->getMessage();
            exit;
        }
        return $this->conn;
    }
}
