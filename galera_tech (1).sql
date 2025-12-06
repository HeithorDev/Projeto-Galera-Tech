-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 22, 2025 at 04:06 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `galera_tech`
--

-- --------------------------------------------------------

--
-- Table structure for table `advertencias`
--

CREATE TABLE `advertencias` (
  `id` int NOT NULL,
  `aluno_id` int NOT NULL,
  `tipo_id` int NOT NULL,
  `data` date NOT NULL,
  `descricao` text,
  `usuario_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `advertencias`
--

INSERT INTO `advertencias` (`id`, `aluno_id`, `tipo_id`, `data`, `descricao`, `usuario_id`) VALUES
(1, 14, 4, '2025-11-17', 'Não voltou do intervalo', 3),
(2, 11, 4, '2025-11-17', 'Foi ao banheiro e nao voltou', 3),
(3, 9, 5, '2025-11-18', 'Foi no evento sem uniforme', 3),
(4, 14, 4, '2025-11-20', 'Nao voltou para a aula', 3),
(5, 16, 4, '2025-11-17', 'Nao voltou do intervalo', 3);

-- --------------------------------------------------------

--
-- Table structure for table `alunos`
--

CREATE TABLE `alunos` (
  `id` int NOT NULL,
  `nome` varchar(150) NOT NULL,
  `user_genero` enum('masculino','feminino','prefiro não declarar') NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `rua` varchar(150) DEFAULT NULL,
  `numero` varchar(30) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `uf` varchar(2) DEFAULT NULL,
  `cep_aluno` varchar(15) DEFAULT NULL,
  `cpf_aluno` varchar(20) DEFAULT NULL,
  `rg_aluno` varchar(20) DEFAULT NULL,
  `orgao_emissor` varchar(20) DEFAULT NULL,
  `data_emissao_rg` date DEFAULT NULL,
  `estado_civil` enum('solteiro','casado','divorciado','viúvo','outro') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `serie_escola` varchar(50) DEFAULT NULL,
  `instagram_aluno` varchar(100) DEFAULT NULL,
  `tel_aluno` varchar(20) DEFAULT NULL,
  `email_aluno` varchar(150) DEFAULT NULL,
  `escola_id` int DEFAULT NULL,
  `turma_id` int DEFAULT NULL,
  `nome_responsavel` varchar(150) DEFAULT NULL,
  `tel_responsavel` varchar(20) DEFAULT NULL,
  `email_responsavel` varchar(150) DEFAULT NULL,
  `cpf_responsavel` varchar(20) DEFAULT NULL,
  `rg_responsavel` varchar(20) DEFAULT NULL,
  `estado_civil_responsavel` varchar(20) DEFAULT NULL,
  `grau_parentesco` varchar(50) DEFAULT NULL,
  `outro_parentesco` varchar(50) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `cor_pele` enum('branca','preta','parda','amarela','indigena') NOT NULL DEFAULT 'parda'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `alunos`
--

INSERT INTO `alunos` (`id`, `nome`, `user_genero`, `data_nascimento`, `endereco`, `rua`, `numero`, `cidade`, `bairro`, `uf`, `cep_aluno`, `cpf_aluno`, `rg_aluno`, `orgao_emissor`, `data_emissao_rg`, `estado_civil`, `serie_escola`, `instagram_aluno`, `tel_aluno`, `email_aluno`, `escola_id`, `turma_id`, `nome_responsavel`, `tel_responsavel`, `email_responsavel`, `cpf_responsavel`, `rg_responsavel`, `estado_civil_responsavel`, `grau_parentesco`, `outro_parentesco`, `criado_em`, `atualizado_em`, `cor_pele`) VALUES
(9, 'JULIANA DE JESUS OLIVEIRA HABER', 'masculino', '2006-06-14', 'Rua Jorge Daher Scander, 320', 'Rua Jorge Daher Scander', '320', 'São José do Rio Preto', 'Residencial Nato Vetorasso', 'SP', '15042-119', '476.271.988-95', '34.534.534-5', 'SP', '2025-11-06', 'solteiro', '5', '@gmail.com', '(17) 98823-0384', 'gassAsA@gsad.com', 13, 3, 'JULIANA DE JESUS OLIVEIRA HABER', '(17) 98823-0384', 'sdasdawaw@gsddasd', '653.434.534-53', '75.456.334-5', 'solteiro', 'mãe', NULL, '2025-11-17 03:10:27', '2025-11-17 03:10:27', 'branca'),
(11, 'Heithor Isaac Oliveira Haber de Almeida', 'masculino', '2022-02-12', 'Rua Jorge Daher Scander, 320', 'Rua Jorge Daher Scander', '320', 'São José do Rio Preto', 'Residencial Nato Vetorasso', 'SP', '15042-119', '476.271.988-97', '84.564.564-5', 'SP', '2025-11-28', 'solteiro', '5', '@lanna_haber', '(17) 98823-0384', 'jgbsjbfjb@kfkf.com', 13, 3, 'JULIANA DE JESUS OLIVEIRA HABER', '(17) 98823-0384', 'sdasdawaw@gsddasd', '653.434.534-53', '53.453.445-3', 'solteiro', 'pai', NULL, '2025-11-17 03:20:51', '2025-11-17 03:20:51', 'branca'),
(14, 'Francismo Osvaldo', 'prefiro não declarar', '2008-02-27', 'Rua Carolina de Morais Baptista, 100', 'Rua Carolina de Morais Baptista', '100', 'São José do Rio Preto', 'Residencial Nato Vetorasso', 'SP', '15042-111', '585.675.345-63', '78.679.676-7', 'SP', '2025-10-12', 'solteiro', '7', '@lanna_haber', '(17) 98823-0384', 'jgbsjbfjb@kfkf.com', 13, 3, 'Rosana alves', '(93) 34534-5112', 'gajshjabfha@ujfiaf.com', '984.231.275-58', '23.533.402-1', 'casado', 'mãe', NULL, '2025-11-17 03:36:40', '2025-11-18 02:09:36', 'parda'),
(15, 'Pedro Augusto', 'masculino', '2009-10-02', 'Rua Célia Lopes Monteiro, 180', 'Rua Célia Lopes Monteiro', '180', 'São José do Rio Preto', 'Residencial Santa Cruz', 'SP', '15042-219', '634.585.456-33', '74.434.534-5', 'SSP', '2025-08-12', 'solteiro', '2° Médio', '@pedro__', '(17) 92394-5943', 'gujhsjahdbasb@ndjfas.com', 18, 3, 'Osvaldo Silva', '(17) 95293-4223', 'yghjsdfds@uiohifg.com', '845.345.345-34', '89.564.564-5', 'solteiro', 'mãe', NULL, '2025-11-18 01:45:48', '2025-11-18 01:45:48', 'preta'),
(16, 'Marcelo Pereira', 'masculino', '2005-03-26', 'Rua Adair Ferreira, 690', 'Rua Adair Ferreira', '690', 'São José do Rio Preto', 'Residencial Santa Cruz', 'SP', '15042-200', '634.534.534-53', '74.564.564-5', 'SSP', '2025-08-11', 'divorciado', '1° Médio', '@marcelo_017', '(47) 45643-5645', 'sijdufsfsbn@gmail.com', 19, 3, 'Julia Alves', '(63) 34534-5345', 'gsugnsjkgs@tgsndjf.com', '745.674.564-64', '23.423.456-5', 'divorciado', 'pai', NULL, '2025-11-18 01:48:14', '2025-11-18 01:48:14', 'amarela'),
(17, 'Lanna Isadora Oliveira Haber de Almeida', 'feminino', '2006-06-14', 'Rua Jorge Daher Scander, 320', 'Rua Jorge Daher Scander', '320', 'São José do Rio Preto', 'Residencial Nato Vetorasso', 'SP', '15042-119', '764.564.564-56', '85.625.345-3', 'SSP', '2025-11-22', 'solteiro', '3° medio', '@lanna_haber', '(74) 77813-4234', 'ihghghgjkhj@kkjllg.com', 18, 3, 'Moises Haber de Almeida', '(63) 23423-4263', 'ffafasfasd@gmail.com', '933.541.342-34', '87.334.534-5', 'casado', 'pai', NULL, '2025-11-22 16:01:27', '2025-11-22 16:01:27', 'branca');

-- --------------------------------------------------------

--
-- Table structure for table `aulas`
--

CREATE TABLE `aulas` (
  `id` int NOT NULL,
  `data` date NOT NULL,
  `turma_id` int NOT NULL,
  `tema` varchar(160) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aulas`
--

INSERT INTO `aulas` (`id`, `data`, `turma_id`, `tema`) VALUES
(13, '2025-11-13', 3, 'Back-End'),
(14, '2025-10-27', 3, 'Back-End'),
(15, '2025-11-17', 3, 'Back-End'),
(16, '2025-10-02', 3, 'front-end'),
(17, '2025-11-18', 3, 'Back-End Martinha'),
(18, '2025-11-19', 3, 'Back-End Rodolfo'),
(19, '2025-11-20', 3, 'Back-End Rodolfo'),
(20, '2025-11-07', 3, 'Front-end Martinha');

-- --------------------------------------------------------

--
-- Table structure for table `escolas`
--

CREATE TABLE `escolas` (
  `id` int NOT NULL,
  `nome` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `escolas`
--

INSERT INTO `escolas` (`id`, `nome`) VALUES
(13, 'APETI'),
(14, 'EE “Bady Bassit Dep” (PEI)'),
(15, 'EE “Cardeal Leme” (PEI)'),
(16, 'EE “Celso Abbade Mourão”'),
(17, 'EE “Justino Jerry Faria Prof”'),
(18, 'EE “Parque das Aroeiras II”'),
(19, 'EE. “Parque Nova Esperança”'),
(20, 'SENAC'),
(21, 'EE Solo Sagrado'),
(22, 'EE exemplo 12');

-- --------------------------------------------------------

--
-- Table structure for table `presencas`
--

CREATE TABLE `presencas` (
  `id` int NOT NULL,
  `aula_id` int NOT NULL,
  `aluno_id` int NOT NULL,
  `status` enum('presente','falta','atraso') NOT NULL,
  `justificativa` varchar(255) DEFAULT NULL,
  `registrado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `presencas`
--

INSERT INTO `presencas` (`id`, `aula_id`, `aluno_id`, `status`, `justificativa`, `registrado_em`, `usuario_id`) VALUES
(25, 13, 9, 'presente', '', '2025-11-17 00:11:44', 3),
(26, 13, 14, 'presente', '', '2025-11-17 00:37:30', 3),
(27, 13, 11, 'falta', '', '2025-11-17 00:37:30', 3),
(28, 14, 14, 'presente', '', '2025-11-17 22:48:38', 3),
(29, 14, 11, 'falta', '', '2025-11-17 22:48:38', 3),
(30, 14, 9, 'falta', '', '2025-11-17 22:48:38', 3),
(31, 14, 16, 'presente', '', '2025-11-17 22:48:38', 3),
(32, 14, 15, 'atraso', '', '2025-11-17 22:48:38', 3),
(33, 15, 14, 'falta', '', '2025-11-17 22:49:02', 3),
(34, 15, 11, 'presente', '', '2025-11-17 22:49:02', 3),
(35, 15, 9, 'presente', '', '2025-11-17 22:49:02', 3),
(36, 15, 16, 'presente', '', '2025-11-17 22:49:02', 3),
(37, 15, 15, 'falta', '', '2025-11-17 22:49:02', 3),
(38, 16, 14, 'presente', '', '2025-11-17 22:49:24', 3),
(39, 16, 11, 'falta', '', '2025-11-17 22:49:24', 3),
(40, 16, 9, 'falta', '', '2025-11-17 22:49:24', 3),
(41, 16, 16, 'falta', '', '2025-11-17 22:49:24', 3),
(42, 16, 15, 'presente', '', '2025-11-17 22:49:24', 3),
(43, 17, 14, 'presente', '', '2025-11-17 23:03:36', 3),
(44, 17, 11, 'falta', '', '2025-11-17 23:03:36', 3),
(45, 17, 9, 'atraso', '', '2025-11-17 23:03:36', 3),
(46, 17, 16, 'presente', '', '2025-11-17 23:03:36', 3),
(47, 17, 15, 'presente', '', '2025-11-17 23:03:36', 3),
(48, 18, 14, 'presente', '', '2025-11-17 23:10:56', 3),
(49, 18, 11, 'presente', '', '2025-11-17 23:10:56', 3),
(50, 18, 9, 'presente', '', '2025-11-17 23:10:56', 3),
(51, 18, 16, 'atraso', '', '2025-11-17 23:10:56', 3),
(52, 18, 15, 'falta', '', '2025-11-17 23:10:56', 3),
(53, 19, 14, 'presente', '', '2025-11-17 23:27:30', 3),
(54, 19, 11, 'falta', '', '2025-11-17 23:27:30', 3),
(55, 19, 9, 'falta', '', '2025-11-17 23:27:30', 3),
(56, 19, 16, 'presente', '', '2025-11-17 23:27:30', 3),
(57, 19, 15, 'atraso', '10 min (onibus)', '2025-11-17 23:27:30', 3),
(58, 20, 14, 'presente', '', '2025-11-17 23:47:35', 3),
(59, 20, 11, 'presente', '', '2025-11-17 23:47:35', 3),
(60, 20, 9, 'falta', '', '2025-11-17 23:47:35', 3),
(61, 20, 16, 'atraso', '10min (onibus)', '2025-11-17 23:47:35', 3),
(62, 20, 15, 'presente', '', '2025-11-17 23:47:35', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tipos_advertencia`
--

CREATE TABLE `tipos_advertencia` (
  `id` int NOT NULL,
  `nome` varchar(80) NOT NULL,
  `gravidade` enum('baixa','média','alta') NOT NULL,
  `descricao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tipos_advertencia`
--

INSERT INTO `tipos_advertencia` (`id`, `nome`, `gravidade`, `descricao`) VALUES
(3, 'Bateu no Aluno', 'alta', ''),
(4, 'Matou aula', 'média', ''),
(5, 'Sem uniforme', 'baixa', ''),
(6, 'Bateu no Aluno', 'alta', ''),
(7, 'Foi de chinelo', 'baixa', ''),
(8, 'palavrao', 'alta', '');

-- --------------------------------------------------------

--
-- Table structure for table `turmas`
--

CREATE TABLE `turmas` (
  `id` int NOT NULL,
  `nome` varchar(60) NOT NULL,
  `serie` varchar(30) NOT NULL,
  `turno` enum('manhã','tarde','noite') NOT NULL,
  `escola_id` int NOT NULL,
  `ano_letivo` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `turmas`
--

INSERT INTO `turmas` (`id`, `nome`, `serie`, `turno`, `escola_id`, `ano_letivo`) VALUES
(3, 'GT-T2-2025', '2', 'tarde', 13, 2025),
(4, 'GT-T1-2026', '1', 'tarde', 13, 2025),
(5, 'GT-T2-2026', '2', 'tarde', 13, 2026),
(6, 'GT-T3-2025', '3', 'tarde', 13, 2025),
(7, 'GT-T4-2025', '4', 'tarde', 13, 2025);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `perfil` enum('admin','coord','prof') NOT NULL DEFAULT 'prof',
  `ativo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha_hash`, `perfil`, `ativo`) VALUES
(1, 'Cordenação', 'cord@galeratech.local', '$2y$10$i48qU6au206y/noCzHHxj.TD9sXMRs5p9B4kSVCj7DtD5qej/lQSa', 'coord', 1),
(2, 'Professor', 'prof@galeratech.com', '$2y$10$hDbFkPVo1iiQm2xLKoJgKOrc5N6kGdKLJP7qmxMNqks0UN7jFG/nC', 'prof', 1),
(3, 'Administrador', 'admin@galeratech.com', '$2y$10$FIsfvyRFS.47aajx8aUeFuYTX9McXb1n7L/440EoBl/Rh9wTNlXD.', 'admin', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advertencias`
--
ALTER TABLE `advertencias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cpf_aluno` (`cpf_aluno`),
  ADD KEY `fk_aluno_escola` (`escola_id`),
  ADD KEY `fk_aluno_turma` (`turma_id`);

--
-- Indexes for table `aulas`
--
ALTER TABLE `aulas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `turma_id` (`turma_id`);

--
-- Indexes for table `escolas`
--
ALTER TABLE `escolas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `presencas`
--
ALTER TABLE `presencas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aula_id` (`aula_id`,`aluno_id`),
  ADD KEY `aluno_id` (`aluno_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `tipos_advertencia`
--
ALTER TABLE `tipos_advertencia`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `turmas`
--
ALTER TABLE `turmas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `escola_id` (`escola_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advertencias`
--
ALTER TABLE `advertencias`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `aulas`
--
ALTER TABLE `aulas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `escolas`
--
ALTER TABLE `escolas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `presencas`
--
ALTER TABLE `presencas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `tipos_advertencia`
--
ALTER TABLE `tipos_advertencia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `turmas`
--
ALTER TABLE `turmas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alunos`
--
ALTER TABLE `alunos`
  ADD CONSTRAINT `fk_aluno_escola` FOREIGN KEY (`escola_id`) REFERENCES `escolas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aluno_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
