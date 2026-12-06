-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/12/2026 às 00:40
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTEgit add README.md stay-frozen.sqlR_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `stay-frozen`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `disponivel` tinyint(1) DEFAULT 1,
  `categoria` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `disponivel`, `categoria`) VALUES
(1, 'Chocolate', 'Sorvete cremoso de chocolate, perfeito para quem ama um sabor intenso e tradicional.', 5.00, 1, 'Sorvete'),
(2, 'Morango', 'Uma opção refrescante com o delicioso sabor de morango.', 5.00, 1, 'Sorvete'),
(3, 'Cookies', 'Sorvete cremoso acompanhado de deliciosos pedaços de cookies.', 6.00, 0, 'Sorvete'),
(4, 'Baunilha', 'Um sabor clássico, suave e cremoso para qualquer ocasião.', 5.00, 1, 'Sorvete'),
(5, 'Açaí', 'Um tipo de sorvete diferente dos normais onde cada pessoa escolhe seu complemento.', 12.00, 1, 'Açaí'),
(6, 'Brigadeiro', 'Uma combinação cremosa inspirada no tradicional brigadeiro.', 6.00, 1, 'Sorvete'),
(7, 'Menta com Chocolate', 'Uma combinação refrescante e saborosa junto com o sabor de chocolate.', 6.00, 0, 'Sorvete'),
(8, 'Kinder', 'Um sabor comemorativo e especial em parceria com a Kinder.', 7.00, 1, 'Sorvete'),
(9, 'Chiclete', 'Um sabor divertido, doce e marcante, perfeito para quem gosta de novidades!', 5.50, 1, 'Sorvete');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
