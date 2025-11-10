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
class Professor {
    private $conn;
    private $table = 'professores';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function all() {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nome, email, telefone) VALUES (?, ?, ?)");
        return $stmt->execute([$data['nome'], $data['email'], $data['telefone']]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET nome = ?, email = ?, telefone = ? WHERE id = ?");
        return $stmt->execute([$data['nome'], $data['email'], $data['telefone'], $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
