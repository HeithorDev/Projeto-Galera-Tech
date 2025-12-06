-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 15, 2025 at 12:47 PM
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

-- --------------------------------------------------------

--
-- Table structure for table `escolas`
--

CREATE TABLE `escolas` (
  `id` int NOT NULL,
  `nome` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
(3, 'Bateu no Aluno', 'baixa', '');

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
(1, 'Admin', 'admin@galeratech.local', '$2y$10$cbG7/kejx9zL3s0t3P1KmuV7C1p6JkVx0tXcwi2mWs2Q0vQYqQw2u', 'admin', 1),
(2, 'Administrador', 'admin@admin.com', '$2y$10$1m2N1p3n.vs7h3jQbqVb6u2CjXqG3xO1c1m/7vQ2yq7cTQ2K6K6J6', 'admin', 1),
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
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `aulas`
--
ALTER TABLE `aulas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `escolas`
--
ALTER TABLE `escolas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `presencas`
--
ALTER TABLE `presencas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tipos_advertencia`
--
ALTER TABLE `tipos_advertencia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `turmas`
--
ALTER TABLE `turmas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
