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
  <h2>Professores <a class="btn" href="?page=professores&action=create">+</a></h2>
  <table class="table">
    <thead><tr><th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Ações</th></tr></thead>
    <tbody>
    <?php if(!empty($items)): ?>
      <?php foreach($items as $it): ?>
        <tr>
          <td><?=htmlspecialchars($it['id'])?></td>
          <td><?=htmlspecialchars($it['nome'])?></td>
          <td><?=htmlspecialchars($it['email'])?></td>
          <td><?=htmlspecialchars($it['telefone'])?></td>
          <td>
            <a class="link" href="?page=professores&action=edit&id=<?= $it['id'] ?>">Editar</a> |
            <a class="link" href="?page=professores&action=delete&id=<?= $it['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="5">Nenhum professor encontrado.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
