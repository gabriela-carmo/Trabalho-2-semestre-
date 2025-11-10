-- Banco de dados para o Sistema de Gerenciamento Escolar
CREATE DATABASE IF NOT EXISTS `escola_db`;
USE `escola_db`;

CREATE TABLE IF NOT EXISTS `disciplinas` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `descricao` TEXT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `professores` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255),
  `telefone` VARCHAR(50),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `alunos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255),
  `matricula` VARCHAR(50),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Exemplo de vínculo simples (opcional)
-- Tabela de turmas (associando disciplina com professor) - opcional
CREATE TABLE IF NOT EXISTS `turmas` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `disciplina_id` INT(11) NOT NULL,
  `professor_id` INT(11) NOT NULL,
  `sala` VARCHAR(100),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`disciplina_id`) REFERENCES disciplinas(id) ON DELETE CASCADE,
  FOREIGN KEY (`professor_id`) REFERENCES professores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados de exemplo
INSERT INTO `disciplinas` (`nome`, `descricao`) VALUES
('Matemática', 'Matemática básica e avançada'),
('Português', 'Língua Portuguesa e literatura'),
('Programação', 'Introdução à programação em PHP');

INSERT INTO `professores` (`nome`, `email`, `telefone`) VALUES
('João Silva', 'joao@escola.com', '(11) 99999-0001'),
('Maria Oliveira', 'maria@escola.com', '(11) 99999-0002');

INSERT INTO `alunos` (`nome`, `email`, `matricula`) VALUES
('Carlos Pereira', 'carlos@student.com', '2025001'),
('Ana Souza', 'ana@student.com', '2025002');
