# Sistema de Gerenciamento Escolar - Projeto MVC em PHP

Estrutura:
- config/: Conexão com o banco
- controllers/: Controladores por entidade
- models/: Modelos com operações CRUD
- views/: Views (alunos, professores, disciplinas) e includes
- public/: index.php (roteador), css e .htaccess
- database.sql: script para criar o banco e dados de exemplo

## Como rodar (XAMPP)
1. Copie a pasta `escola` para `C:/xampp/htdocs/` (Windows) ou `/Applications/XAMPP/htdocs/` (macOS).
2. Importe `database.sql` no phpMyAdmin (http://localhost/phpmyadmin) — isto criará `escola_db`.
3. Abra no navegador: `http://localhost/escola/public/`
4. Teste CRUDs de Alunos, Professores e Disciplinas.

## Observações
- Arquivos já trazem cabeçalhos; preencha o bloco `Componentes` com os RAs e nomes do grupo.
- Usuário MySQL padrão (XAMPP): `root` sem senha. Ajuste `config/database.php` se necessário.
