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
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Disciplina.php';

$db = (new Database())->getConnection();
$model = new Disciplina($db);

$action = $_GET['action'] ?? 'list';

if($action === 'list') {
    $items = $model->all();
    include __DIR__ . '/../views/disciplinas/index_disc.php';
} elseif($action === 'create') {
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $model->create($_POST);
        header('Location: ?page=disciplinas&action=list');
        exit;
    }
    include __DIR__ . '/../views/disciplinas/create_disc.php';
} elseif($action === 'edit') {
    $id = $_GET['id'] ?? null;
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $model->update($id, $_POST);
        header('Location: ?page=disciplinas&action=list');
        exit;
    }
    $item = $model->find($id);
    include __DIR__ . '/../views/disciplinas/edit_disc.php';
} elseif($action === 'delete') {
    $id = $_GET['id'] ?? null;
    if($id) $model->delete($id);
    header('Location: ?page=disciplinas&action=list');
    exit;
}
