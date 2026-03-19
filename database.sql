/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: db_maternidade
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `agenda`
--

DROP TABLE IF EXISTS `agenda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `agenda` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `procura_id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `data_agendamento` datetime NOT NULL,
  `status` enum('Pendente','Concluído','Cancelado') DEFAULT 'Pendente',
  `data_registro` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_agenda_procura` (`procura_id`),
  CONSTRAINT `fk_agenda_procura` FOREIGN KEY (`procura_id`) REFERENCES `procuras` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `agenda_config_horarios`
--

DROP TABLE IF EXISTS `agenda_config_horarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `agenda_config_horarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hora` time NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `anexos_pacientes`
--

DROP TABLE IF EXISTS `anexos_pacientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `anexos_pacientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `procura_id` int(11) NOT NULL,
  `tipo_documento` varchar(50) DEFAULT NULL,
  `caminho_arquivo` varchar(255) NOT NULL,
  `data_upload` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `procura_id` (`procura_id`),
  CONSTRAINT `anexos_pacientes_ibfk_1` FOREIGN KEY (`procura_id`) REFERENCES `procuras` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `contratos`
--

DROP TABLE IF EXISTS `contratos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contratos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `procura_id` int(11) DEFAULT NULL,
  `paciente_nome` varchar(150) DEFAULT NULL,
  `paciente_cpf` varchar(14) DEFAULT NULL,
  `paciente_rg` varchar(20) DEFAULT NULL,
  `paciente_profissao` varchar(100) DEFAULT NULL,
  `paciente_estado_civil` varchar(50) DEFAULT NULL,
  `paciente_endereco` text DEFAULT NULL,
  `valor_total` decimal(10,2) DEFAULT NULL,
  `qtd_parcelas` int(11) DEFAULT NULL,
  `status_contrato` enum('Rascunho','Ativo','Finalizado','Rescindido') DEFAULT 'Rascunho',
  `texto_contrato` longtext DEFAULT NULL,
  `data_assinatura` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `procura_id` (`procura_id`),
  CONSTRAINT `contratos_ibfk_1` FOREIGN KEY (`procura_id`) REFERENCES `procuras` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `contratos_gerados`
--

DROP TABLE IF EXISTS `contratos_gerados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contratos_gerados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `procura_id` int(11) NOT NULL,
  `conteudo_personalizado` longtext NOT NULL,
  `valor_total` decimal(10,2) DEFAULT NULL,
  `qtd_parcelas` int(11) DEFAULT NULL,
  `usuario_nome` varchar(100) DEFAULT NULL,
  `data_geracao` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `procura_id` (`procura_id`),
  CONSTRAINT `contratos_gerados_ibfk_1` FOREIGN KEY (`procura_id`) REFERENCES `procuras` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `historico_atendimentos`
--

DROP TABLE IF EXISTS `historico_atendimentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `historico_atendimentos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `procura_id` int(11) NOT NULL,
  `usuario_nome` varchar(100) DEFAULT NULL,
  `mensagem` text NOT NULL,
  `data_registro` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_procura` (`procura_id`),
  CONSTRAINT `fk_procura` FOREIGN KEY (`procura_id`) REFERENCES `procuras` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `procuras`
--

DROP TABLE IF EXISTS `procuras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `procuras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `data_registro` timestamp NULL DEFAULT current_timestamp(),
  `nome_paciente` varchar(150) NOT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `profissao` varchar(100) DEFAULT NULL,
  `estado_civil` varchar(50) DEFAULT NULL,
  `semanas_gestacao` int(11) DEFAULT NULL,
  `medico_prenatal` varchar(100) DEFAULT NULL,
  `origem_contato` varchar(50) DEFAULT NULL,
  `status_negocio` enum('Em Aberto','Fechado','Perdido') DEFAULT 'Em Aberto',
  `historico_conversa` text DEFAULT NULL,
  `data_retorno_prevista` date DEFAULT NULL,
  `atendente_responsavel` varchar(50) DEFAULT NULL,
  `nacionalidade` varchar(50) DEFAULT 'Brasileira',
  `rg` varchar(20) DEFAULT NULL,
  `endereco` text DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `data_retorno` date DEFAULT NULL,
  `hora_retorno` time DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','atendente') DEFAULT 'atendente',
  `data_criacao` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-03-19 12:44:42
