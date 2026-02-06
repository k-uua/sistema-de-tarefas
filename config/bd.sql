-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema sistema_de_tarefas
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema sistema_de_tarefas
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `sistema_de_tarefas` DEFAULT CHARACTER SET utf8 ;
USE `sistema_de_tarefas` ;

-- -----------------------------------------------------
-- Table `sistema_de_tarefas`.`tarefas`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sistema_de_tarefas`.`tarefas` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome_tarefa` VARCHAR(255) NOT NULL,
  `custo` DECIMAL(11,2) NOT NULL,
  `data_limite` DATE NOT NULL,
  `ordem_exibicao` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `nome_tarefa_UNIQUE` (`nome_tarefa` ASC) VISIBLE
);


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;