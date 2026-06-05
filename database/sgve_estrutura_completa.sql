/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-12.2.2-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: sgve
-- ------------------------------------------------------
-- Server version	12.2.2-MariaDB-ubu2404

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `historico_ocupacao`
--

DROP TABLE IF EXISTS `historico_ocupacao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `historico_ocupacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sensor_id` int(11) NULL,
  `inicio_ocupacao` datetime NOT NULL,
  `fim_ocupacao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sensor` (`sensor_id`),
  KEY `idx_inicio` (`inicio_ocupacao`),
  KEY `idx_fim` (`fim_ocupacao`),
  CONSTRAINT `fk_historico_sensor` FOREIGN KEY (`sensor_id`) REFERENCES `sensores` (`idSensores`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=157 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sensores`
--

DROP TABLE IF EXISTS `sensores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sensores` (
  `idSensores` int(11) NOT NULL AUTO_INCREMENT,
  `Coluna` int(11) DEFAULT NULL,
  `Linha` int(11) DEFAULT NULL,
  `GPIO` int(11) DEFAULT NULL,
  `Status` int(11) DEFAULT NULL,
  `Ultima_ocupacao` timestamp NULL DEFAULT NULL,
  `Ultima_saida` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idSensores`),
  UNIQUE KEY `GPIO` (`GPIO`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `atualizar_timestamp_status` BEFORE UPDATE ON `sensores` FOR EACH ROW BEGIN
    IF NEW.Status = 1 THEN 
        SET NEW.Ultima_ocupacao = NOW();
    ELSEIF NEW.Status = 2 THEN
        SET NEW.Ultima_saida = NOW();
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Trigger: trg_gerenciar_historico
-- Registra automaticamente inicio e fim de ocupação na tabela historico_ocupacao
--

DROP TRIGGER IF EXISTS `trg_gerenciar_historico`;
DELIMITER ;;
CREATE TRIGGER `trg_gerenciar_historico`
AFTER UPDATE ON `sensores`
FOR EACH ROW
BEGIN
    -- Caso 1: Vaga ocupada (Status muda para 1)
    IF NEW.Status = 1 AND (OLD.Status IS NULL OR OLD.Status <> 1) THEN
        INSERT INTO historico_ocupacao (sensor_id, inicio_ocupacao)
        VALUES (NEW.idSensores, NOW());

    -- Caso 2: Vaga liberada (Status muda de 1 para qualquer outro valor, como 0 ou 2)
    ELSEIF OLD.Status = 1 AND NEW.Status <> 1 THEN
        UPDATE historico_ocupacao
        SET fim_ocupacao = NOW()
        WHERE sensor_id = OLD.idSensores
        AND fim_ocupacao IS NULL
        ORDER BY inicio_ocupacao DESC
        LIMIT 1;
    END IF;
END ;;
DELIMITER ;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `idUsuarios` int(11) NOT NULL AUTO_INCREMENT,
  `Nome` varchar(45) DEFAULT NULL,
  `Login` varchar(45) DEFAULT NULL,
  `Senha` varchar(60) DEFAULT NULL,
  `Permissao` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idUsuarios`),
  UNIQUE KEY `Login` (`Login`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dados iniciais: usuário administrador padrão
-- Login: admin | Senha: admin123 (hash bcrypt custo 10)
--

LOCK TABLES `usuarios` WRITE;
INSERT INTO `usuarios` (`Nome`, `Login`, `Senha`, `Permissao`) VALUES
('Administrador', 'admin', '$2y$10$wqq5Ax4x0NwSRwqkktKyXeFxGKWZaWO1Bv0zbWun77F8ubiMHcqRe', 'nivel 3');
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-06-05 18:08:40
