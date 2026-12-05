-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05-Dez-2023 às 19:29
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `oldstreet`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `bebidas`
--

CREATE TABLE `bebidas` (
  `id` int(11) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `imagem` varchar(100) NOT NULL,
  `preco` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `bebidas`
--

INSERT INTO `bebidas` (`id`, `nome`, `imagem`, `preco`) VALUES
(0, 'Skoll 350ml', 'skoll.png', '5,90'),
(1, 'Água 350ml', 'agua.png', '1,90'),
(2, 'Coca-Cola 350ml', 'coca-cola.png', '5,90'),
(3, 'Fanta Laranja 350ml', 'fanta-laranja.png', '5,90'),
(4, 'Fanta Uva 350ml', 'fanta-uva.png', '5,90'),
(5, 'Fanta Maracujá 350ml', 'fanta-maracuja.png', '5,90'),
(6, 'Guaraná Antártica 350ml', 'guarana.png', '5,90'),
(7, 'Guaraná Jesus 350ml', 'gjesus.png', '5,90'),
(8, 'Guaraná Xereta 350ml', 'gxereta.png', '5,90'),
(9, 'Sprite 350ml', 'sprite.png', '5,90'),
(10, 'Schweppes 350ml', 'schweppes.png', '5,90'),
(11, 'Pepsi 350ml', 'pepsi.png', '5,90'),
(12, 'Pepsi Twist 350ml', 'ptwist.png', '5,90'),
(13, 'Pepsi Black 350ml', 'pblack.png', '5,90'),
(14, 'Del Valle 350ml', 'delvalle.png', '5,90'),
(15, 'Sukita 350ml', 'sukita.png', '5,90'),
(16, 'Dolly 350ml', 'dolly.png', '5,90'),
(17, 'Mogi 350ml', 'mogi.png', '5,90'),
(18, 'Itubaína 350ml', 'itubaina.png', '5,90'),
(19, 'Heineken 350ml', 'heineken.png', '5,90');

-- --------------------------------------------------------

--
-- Estrutura da tabela `lanches`
--

CREATE TABLE `lanches` (
  `id` int(11) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `imagem` varchar(100) NOT NULL,
  `descricao` varchar(600) NOT NULL,
  `preco` varchar(7) NOT NULL,
  `tipo` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `lanches`
--

INSERT INTO `lanches` (`id`, `nome`, `imagem`, `descricao`, `preco`, `tipo`) VALUES
(0, 'Cheeseburger', 'cheeseburger.png', 'Nosso pão tostado na manteiga, 180g de burger artesanal, queijo prato e maionese.', '26,90', 'C'),
(1, 'Clássico', 'classico.png', 'Nosso pão tostado na manteiga, 180g de burger artesanal, queijo prato, tomate, alface americano, cebola roxa e nossa maionese verde.', '32,90', 'C'),
(2, 'Old Street Bacon', 'oldstreetbacon.png', 'Pãozinho tostado na manteiga, 180g de burger artesanal, queijo prato, tomate, alface americano, fatias crocantes de bacon, barbecue e maionese verde', '34,90', 'C'),
(3, 'Bacon Dreams', 'bacondreams.png', 'Nosso pão tostado na manteiga, 180g de burger artesanal, e a combinação perfeita de cheddar melt, duplo bacon crocante, molho barbecue e maionese.', '35,90', 'C'),
(4, 'Tina Turner', 'tinaturner.png', 'Nosso pãozinho tostado na manteiga, 180g de burger artesanal, queijo provolone, tomate seco, rúcula, e pra finalizar essa belezinha, honey mustard da casa.', '34,90', 'C'),
(5, '190', '190.png', 'Pão australiano, o burger de 180g, a cebola caramelizada, o cheddar melt, o bacon crocante, barbecue e maionese.', '36,90', 'C'),
(6, 'Mustang', 'mustang.png', 'Pão australiano tostado na manteiga, burger 180g, cebola caramelizada, creme de gorgonzola, rúcula e molho de casa.', '34,90', 'C'),
(7, 'Strip Cheese', 'stripcheese.png', 'Pão exclusivo tostado na manteiga, nossa geleia de pimenta artesanal, bacon, 180g de burger, mais três queijos, prato, provolone e creme de gorgonzola.', '39,90', 'C'),
(8, 'Deco Leko', 'decoleko.png', 'Pão, burger 100g, queijo, maionese branca, acompanha batata rústica.', '25,90', 'C'),
(9, 'Al Capone', 'alcapone.png', 'Pão, 360g de carne, dois burgers, queijo prato, queijo cheddar melt, duplo master mega power bacon crocante, alface, tomate, nossa maionese.', '49,90', 'C'),
(10, 'Smash', 'smash.png', 'Pão, dois burgers artesanais fininhos e sem frescura, cebola na chapa, tomate, queijo prato, bacon, barbecue e uma deliciosa maionese defumada.', '36,90', 'C'),
(11, 'Las Veggie', 'lasveggie.png', 'Nosso pão exclusivo tostado na manteiga, burger de grão de bico, queijo prato, tomate, alface americano, cebola roxa, e para finalizar, nossa maionese verde.', '29,90', 'V'),
(12, 'Philadelfia', 'philadelphia.png', 'Sanduíche vegetariano, pãozinho tostado na manteiga, burger de grão de bico, provolone, tomate seco, rúcula e honey mustard da casa.', '31,90', 'V'),
(13, 'Black Forest', 'blackforest.png', 'Mais uma opção vegetariana, pão australiano tostado na manteiga, burger de grão de bico, geleia de pimenta, creme de gorgonzola e rúcula.', '32,90', 'V');

-- --------------------------------------------------------

--
-- Estrutura da tabela `mensagens`
--

CREATE TABLE `mensagens` (
  `id` int(11) NOT NULL,
  `nome` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `mensagem` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `milkshakes`
--

CREATE TABLE `milkshakes` (
  `id` int(11) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `imagem` varchar(100) NOT NULL,
  `descricao` varchar(600) NOT NULL,
  `preco` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `milkshakes`
--

INSERT INTO `milkshakes` (`id`, `nome`, `imagem`, `descricao`, `preco`) VALUES
(0, 'Morango', 'morango.png', 'Geleia artesanal de morango com ninho.', '21,90'),
(1, 'Paçoca', 'pacoca.png', 'Paçoca com doce de leite.', '21,90'),
(2, 'Quella', 'quella.png', 'Creme de avelã receita italiana.', '21,90'),
(3, 'Ovomaltine', 'ovomaltine.png', 'Porque vocês amam.', '21,90'),
(4, 'Caramelo Crocante', 'caramelocrocante.png', 'Caramelo salgado + gelato italiano.', '21,90');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `nome_cliente` varchar(70) NOT NULL,
  `nome_produto` varchar(100) NOT NULL,
  `qtde` int(11) NOT NULL,
  `obs` varchar(255) NOT NULL,
  `status_pedido` char(3) NOT NULL,
  `retirada` varchar(20) NOT NULL,
  `cep` varchar(11) NOT NULL,
  `estado` varchar(30) NOT NULL,
  `cidade` varchar(30) NOT NULL,
  `bairro` varchar(60) NOT NULL,
  `rua` varchar(70) NOT NULL,
  `numero` int(10) NOT NULL,
  `complemento` varchar(200) NOT NULL,
  `pagamento` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `idUser`, `nome_cliente`, `nome_produto`, `qtde`, `obs`, `status_pedido`, `retirada`, `cep`, `estado`, `cidade`, `bairro`, `rua`, `numero`, `complemento`, `pagamento`) VALUES
(21, 9, 'Pedro', 'Cheeseburger', 3, 'Sem pão', 'U', 'Entrega', '13973-274', 'SP', 'Itapira', 'Parque da Felicidade II', 'Rua Hortêncio Canela', 152, 'Casa', 'Dinheiro'),
(22, 9, 'Pedro', 'Água 350ml', 1, '', 'U', 'Entrega', '13973-274', 'SP', 'Itapira', 'Parque da Felicidade II', 'Rua Hortêncio Canela', 152, 'Casa', 'Dinheiro'),
(23, 9, 'Pedro', 'Acompanhamento', 1, '', 'U', 'Entrega', '13973-274', 'SP', 'Itapira', 'Parque da Felicidade II', 'Rua Hortêncio Canela', 152, 'Casa', 'Dinheiro'),
(24, 9, 'Pedro', 'Paçoca', 1, '', 'U', 'Entrega', '13973-274', 'SP', 'Itapira', 'Parque da Felicidade II', 'Rua Hortêncio Canela', 152, 'Casa', 'Dinheiro'),
(25, 6, 'Felipe ', 'Las Veggie', 1, 'Com bastante maionese', 'U', 'Local', '', '', '', '', '', 0, '', 'Dinheiro'),
(26, 6, 'Felipe ', 'Philadelfia', 1, '', 'U', 'Local', '', '', '', '', '', 0, '', 'Dinheiro'),
(27, 6, 'Felipe ', 'Coca-Cola 350ml', 1, '', 'U', 'Local', '', '', '', '', '', 0, '', 'Dinheiro'),
(28, 6, 'Felipe ', 'Caramelo Crocante', 1, '', 'U', 'Local', '', '', '', '', '', 0, '', 'Dinheiro'),
(29, 8, 'Julya', 'Dolly 350ml', 1, 'Sem gelo', 'U', 'Retirada', '', '', '', '', '', 0, '', 'Dinheiro'),
(30, 8, 'Julya', 'Mogi 350ml', 1, '', 'U', 'Retirada', '', '', '', '', '', 0, '', 'Dinheiro'),
(31, 8, 'Julya', 'Cadillac', 1, '', 'U', 'Retirada', '', '', '', '', '', 0, '', 'Dinheiro');

-- --------------------------------------------------------

--
-- Estrutura da tabela `porcoes`
--

CREATE TABLE `porcoes` (
  `id` int(11) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `imagem` varchar(100) NOT NULL,
  `descricao` varchar(600) NOT NULL,
  `preco` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `porcoes`
--

INSERT INTO `porcoes` (`id`, `nome`, `imagem`, `descricao`, `preco`) VALUES
(0, 'Acompanhamento', 'batata.png', 'Para acompanhar o seu burger.', '10,90'),
(1, 'Bacon e cheddar', 'baconecheddar.png', 'Batata com bacon e cheddar.', '21,90'),
(2, 'Cadillac', 'cadillac.png', 'Nossa batata rústica.', '21,90'),
(3, 'Eldorado', 'eldorado.png', 'Batata rústica com bacon e cheddar.', '11,90');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `cpf` varchar(15) NOT NULL,
  `senha` text NOT NULL,
  `cargo` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `telefone`, `email`, `cpf`, `senha`, `cargo`) VALUES
(6, 'Felipe ', '199999999999', 'felipe@gmail.com', '46698782807', '48e7995f97e2ee8961c849128767998abe1c934893f2172cef40ac44fc0232baccea5ff44ca14041b21b2a11ca9ccef5006180e1b4904ec939f9581c08ac910d', 'U'),
(7, 'Helano', '1999999999', 'helano@gmail.com', '46698782807', '37be9f366c5ad90395cbc6f0ee01da861ff98f59f1d37b866863b847143c71519cb07ecbe6df8e063b8991154096ada1fb492e53d133eee4e8784a143af70bcc', 'A'),
(8, 'Julya', '88888888888', 'julya@gmail.com', '46698782807', '028b116ae1b237ce71b8580a6311606953362e172c778b709e6c0123aebfefafbf2f8b658727613442ea7f5b0a4decf054ffafab7911667f9bf63a671ea89fe5', 'U'),
(9, 'Pedro', '6666666666', 'pedro@gmail.com', '46698782807', '0cd452665d6db9f98f321e69c04682e0d18bd4fcd58de4b92227d478bdd62ca6e46debca713a4242c325c4f5855fcf20a4b17c74a090ddcc904a2cacd4a82cc5', 'U');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `bebidas`
--
ALTER TABLE `bebidas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `lanches`
--
ALTER TABLE `lanches`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `mensagens`
--
ALTER TABLE `mensagens`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `milkshakes`
--
ALTER TABLE `milkshakes`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_idUser` (`idUser`);

--
-- Índices para tabela `porcoes`
--
ALTER TABLE `porcoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `bebidas`
--
ALTER TABLE `bebidas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `lanches`
--
ALTER TABLE `lanches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `mensagens`
--
ALTER TABLE `mensagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `milkshakes`
--
ALTER TABLE `milkshakes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de tabela `porcoes`
--
ALTER TABLE `porcoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_idUser` FOREIGN KEY (`idUser`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
