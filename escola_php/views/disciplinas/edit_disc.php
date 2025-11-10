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
include __DIR__ . '/../includes/header.php'; ?>
<div class="card">
  <h2>Editar Disciplina</h2>
  <form method="post" action="">
    <label>Nome</label>
    <input type="text" name="nome" value="<?=htmlspecialchars($item['nome'])?>" required>
    <label>Descrição</label>
    <textarea name="descricao"><?=htmlspecialchars($item['descricao'])?></textarea>
    <button class="btn" type="submit">Atualizar</button>
    <a class="btn ghost" href="?page=disciplinas&action=list">Cancelar</a>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
