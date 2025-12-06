CREATE TABLE `advertencias` (
  `id` int NOT NULL,
  `aluno_id` int NOT NULL,
  `tipo_id` int NOT NULL,
  `data` date NOT NULL,
  `descricao` text,
  `usuario_id` int NOT NULL
) ;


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
  `estado_civil` enum('solteiro','casado','divorciado','viúvo','outro') CHARACTER SET utf8mb4 DEFAULT NULL,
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
) ;



INSERT INTO `alunos` (`id`, `nome`, `user_genero`, `data_nascimento`, `endereco`, `rua`, `cidade`, `cep_aluno`, `cpf_aluno`, `rg_aluno`, `orgao_emissor`, `data_emissao_rg`, `estado_civil`, `serie_escola`, `instagram_aluno`, `tel_aluno`, `email_aluno`, `escola_id`, `turma_id`, `nome_responsavel`, `tel_responsavel`, `email_responsavel`, `cpf_responsavel`, `rg_responsavel`, `estado_civil_responsavel`, `grau_parentesco`, `criado_em`, `atualizado_em`, `cor_pele`) VALUES
(3, 'Heithor Haber ', 'masculino', '2008-02-27', 'Jorge Danher Scander', '320', 'Sao Jose do Rio Preto', '15042119', '471.271.988-95', '45.325.678-9', 'SP', '2012-03-11', 'casado', '3', '@heithor_haber', '(34) 56789-0987', 'aluno1@exemplo.com', 3, 1, 'Kaike elias', '(23) 45364-5745', 'oGMwsjdgns@sgdsgs', '336.475.645-64', '36.547.347-4', 'divorciado', 'outro', '2025-11-11 20:11:52', '2025-11-11 20:11:52', 'parda');


CREATE TABLE `aulas` (
  `id` int NOT NULL,
  `data` date NOT NULL,
  `turma_id` int NOT NULL,
  `tema` varchar(160) DEFAULT NULL
) ;



INSERT INTO `aulas` (`id`, `data`, `turma_id`, `tema`) VALUES
(7, '2025-11-13', 1, 'Front- end');


CREATE TABLE `escolas` (
  `id` int NOT NULL,
  `nome` varchar(120) NOT NULL
) ;



INSERT INTO `escolas` (`id`, `nome`) VALUES
(1, 'Escola Modelo'),
(2, 'Escola Exemplo 11'),
(3, 'Escola Exemplo 2');



CREATE TABLE `presencas` (
  `id` int NOT NULL,
  `aula_id` int NOT NULL,
  `aluno_id` int NOT NULL,
  `status` enum('presente','falta','atraso') NOT NULL,
  `justificativa` varchar(255) DEFAULT NULL,
  `registrado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` int NOT NULL
) ;



INSERT INTO `presencas` (`id`, `aula_id`, `aluno_id`, `status`, `justificativa`, `registrado_em`, `usuario_id`) VALUES
(13, 7, 3, 'presente', '', '2025-11-11 17:21:43', 3);



CREATE TABLE `tipos_advertencia` (
  `id` int NOT NULL,
  `nome` varchar(80) NOT NULL,
  `gravidade` enum('baixa','média','alta') NOT NULL,
  `descricao` varchar(255) DEFAULT NULL
) ;



CREATE TABLE `turmas` (
  `id` int NOT NULL,
  `nome` varchar(60) NOT NULL,
  `serie` varchar(30) NOT NULL,
  `turno` enum('manhã','tarde','noite') NOT NULL,
  `escola_id` int NOT NULL,
  `ano_letivo` int NOT NULL
) ;



INSERT INTO `turmas` (`id`, `nome`, `serie`, `turno`, `escola_id`, `ano_letivo`) VALUES
(1, 'GT-2025-A1', '5', 'tarde', 1, 2025);



CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `perfil` enum('admin','coord','prof') NOT NULL DEFAULT 'prof',
  `ativo` tinyint(1) NOT NULL DEFAULT '1'
) ;



INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha_hash`, `perfil`, `ativo`) VALUES
(1, 'Admin', 'admin@galeratech.local', '$2y$10$cbG7/kejx9zL3s0t3P1KmuV7C1p6JkVx0tXcwi2mWs2Q0vQYqQw2u', 'admin', 1),
(2, 'Administrador', 'admin@admin.com', '$2y$10$1m2N1p3n.vs7h3jQbqVb6u2CjXqG3xO1c1m/7vQ2yq7cTQ2K6K6J6', 'admin', 1),
(3, 'Administrador', 'admin@galeratech.com', '$2y$10$FIsfvyRFS.47aajx8aUeFuYTX9McXb1n7L/440EoBl/Rh9wTNlXD.', 'admin', 1);


ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cpf_aluno` (`cpf_aluno`),
  ADD KEY `fk_aluno_escola` (`escola_id`),
  ADD KEY `fk_aluno_turma` (`turma_id`);


ALTER TABLE `aulas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `turma_id` (`turma_id`);


ALTER TABLE `escolas`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `presencas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aula_id` (`aula_id`,`aluno_id`),
  ADD KEY `aluno_id` (`aluno_id`),
  ADD KEY `usuario_id` (`usuario_id`);


ALTER TABLE `tipos_advertencia`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `advertencias`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `turmas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `escola_id` (`escola_id`);


ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);


ALTER TABLE `alunos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;


ALTER TABLE `aulas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;


ALTER TABLE `escolas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `presencas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;


ALTER TABLE `tipos_advertencia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


ALTER TABLE `advertencias`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;


ALTER TABLE `turmas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;


ALTER TABLE `alunos`
  ADD CONSTRAINT `fk_aluno_escola` FOREIGN KEY (`escola_id`) REFERENCES `escolas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aluno_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;


-- Ajustes de colunas faltantes para bases já existentes
ALTER TABLE `alunos` ADD COLUMN `numero` varchar(30) NULL;
ALTER TABLE `alunos` ADD COLUMN `bairro` varchar(100) NULL;
ALTER TABLE `alunos` ADD COLUMN `uf` varchar(2) NULL;
ALTER TABLE `alunos` ADD COLUMN `outro_parentesco` varchar(50) NULL;


ALTER TABLE `aulas`
  ADD CONSTRAINT `aulas_ibfk_1` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`);


ALTER TABLE `presencas`
  ADD CONSTRAINT `presencas_ibfk_1` FOREIGN KEY (`aula_id`) REFERENCES `aulas` (`id`),
  ADD CONSTRAINT `presencas_ibfk_2` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `presencas_ibfk_3` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);


ALTER TABLE `turmas`
  ADD CONSTRAINT `turmas_ibfk_1` FOREIGN KEY (`escola_id`) REFERENCES `escolas` (`id`);


