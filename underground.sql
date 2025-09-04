-- phpMyAdmin SQL Dump
-- version 2.10.1
-- http://www.phpmyadmin.net
-- 
-- Servidor: localhost
-- Tempo de Geração: Fev 04, 2013 as 01:00 AM
-- Versão do Servidor: 5.0.45
-- Versão do PHP: 5.2.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Banco de Dados: `underground`
-- 

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `administrador`
-- 

CREATE TABLE `administrador` (
  `id_admin` int(11) NOT NULL auto_increment,
  `login` varchar(20) NOT NULL,
  `senha` varchar(20) NOT NULL,
  PRIMARY KEY  (`id_admin`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

-- 
-- Extraindo dados da tabela `administrador`
-- 

INSERT INTO `administrador` (`id_admin`, `login`, `senha`) VALUES 
(1, 'robertogmj', 'admin');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `cartao`
-- 

CREATE TABLE `cartao` (
  `id_cartao` int(11) NOT NULL auto_increment,
  `codigo_cartao` varchar(50) NOT NULL,
  PRIMARY KEY  (`id_cartao`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

-- 
-- Extraindo dados da tabela `cartao`
-- 

INSERT INTO `cartao` (`id_cartao`, `codigo_cartao`) VALUES 
(1, '000002'),
(2, '000001'),
(3, '000003'),
(4, '000004'),
(5, '000005'),
(6, '000006'),
(7, '000007'),
(8, '000008'),
(9, '000009'),
(10, '000010');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `cliente`
-- 

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL auto_increment,
  `nome_cliente` varchar(100) NOT NULL,
  `cel_cliente` varchar(20) NOT NULL,
  `email_cli` varchar(100) NOT NULL,
  `nasc_cli` date NOT NULL,
  `sexo_cli` varchar(1) NOT NULL,
  PRIMARY KEY  (`id_cliente`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=16 ;

-- 
-- Extraindo dados da tabela `cliente`
-- 

INSERT INTO `cliente` (`id_cliente`, `nome_cliente`, `cel_cliente`, `email_cli`, `nasc_cli`, `sexo_cli`) VALUES 
(2, 'Renato Goldsman', '2288354149', '', '0000-00-00', ''),
(3, 'Fulano de Tal', '2295478287', '', '0000-00-00', ''),
(4, 'Sicrano de Tal', '2282846277', '', '0000-00-00', ''),
(5, 'Roberto GMJ', '2292551768', '', '0000-00-00', ''),
(6, 'Hernandes Vasconcelos', '2298651477', '', '0000-00-00', ''),
(7, 'Rosivaldo ParaguaÃ§u', '2195786522', '', '0000-00-00', ''),
(8, 'Mateus Rocha', '2288556478', '', '0000-00-00', ''),
(9, 'Junalson Fernandes', '2277654871', '', '0000-00-00', ''),
(11, 'Pedro Augusto', 'pedro@gmail.com', '', '0000-00-00', ''),
(12, 'Jose Roberto', '22 88354149', 'jr@gmail.com', '0000-00-00', ''),
(13, 'Rosita Areas', '22 92511967', 'ratteixeira@gmail.com', '1967-10-17', ''),
(14, 'Renato Teixeira', '22 97658477', 'renteixeira@uol.com.br', '1985-12-24', ''),
(15, 'Joao Pedro Mota', '22 88915641', 'pedromota@gmail.com', '1992-11-12', 'M');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `consumo`
-- 

CREATE TABLE `consumo` (
  `id_consumo` int(11) NOT NULL auto_increment,
  `id_pedido` int(11) NOT NULL,
  `qtd_produto` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `valor_produto` decimal(6,2) NOT NULL,
  `id_status` int(11) NOT NULL,
  PRIMARY KEY  (`id_consumo`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=30 ;

-- 
-- Extraindo dados da tabela `consumo`
-- 

INSERT INTO `consumo` (`id_consumo`, `id_pedido`, `qtd_produto`, `id_produto`, `valor_produto`, `id_status`) VALUES 
(21, 2, 2, 5, '19.90', 1),
(22, 2, 8, 12, '42.90', 1),
(23, 2, 3, 8, '39.90', 1),
(24, 3, 4, 38, '15.00', 1),
(25, 3, 6, 12, '42.90', 1),
(26, 3, 4, 25, '12.00', 1),
(27, 3, 3, 42, '13.90', 1),
(28, 3, 7, 28, '19.90', 1),
(29, 3, 2, 14, '42.90', 1);

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `consumofechado`
-- 

CREATE TABLE `consumofechado` (
  `id_consumo` int(11) NOT NULL auto_increment,
  `id_pedido` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `valor_produto` decimal(6,2) NOT NULL,
  PRIMARY KEY  (`id_consumo`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=21 ;

-- 
-- Extraindo dados da tabela `consumofechado`
-- 

INSERT INTO `consumofechado` (`id_consumo`, `id_pedido`, `id_produto`, `valor_produto`) VALUES 
(1, 1, 27, '19.90'),
(2, 1, 35, '12.00'),
(3, 1, 35, '12.00'),
(4, 1, 42, '13.90'),
(5, 1, 12, '42.90'),
(6, 1, 5, '19.90'),
(7, 1, 18, '16.90'),
(8, 1, 18, '16.90'),
(9, 1, 18, '16.90'),
(10, 1, 18, '16.90'),
(11, 1, 18, '16.90'),
(12, 1, 18, '16.90'),
(13, 1, 18, '16.90'),
(14, 1, 18, '16.90'),
(15, 1, 18, '16.90'),
(16, 1, 42, '13.90'),
(17, 1, 12, '42.90'),
(18, 1, 8, '39.90'),
(19, 1, 8, '39.90'),
(20, 1, 8, '39.90');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `funcionario`
-- 

CREATE TABLE `funcionario` (
  `id_funcionario` int(11) NOT NULL auto_increment,
  `nome_funcionario` varchar(50) NOT NULL,
  `id_cat_funcionario` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `senha` varchar(50) NOT NULL,
  PRIMARY KEY  (`id_funcionario`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7 ;

-- 
-- Extraindo dados da tabela `funcionario`
-- 

INSERT INTO `funcionario` (`id_funcionario`, `nome_funcionario`, `id_cat_funcionario`, `login`, `senha`) VALUES 
(1, 'Abigail Salene', 3, 'abigailsalene', '654321'),
(2, 'Abidel Martinez', 1, 'abidelmartinez', '123456'),
(3, 'Receptor', 4, 'receptor', '123456'),
(4, 'Serena Caixa', 2, 'serenacaixa', '123456'),
(5, 'Aluisio Bar', 5, 'aluisiobar', '123456');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `funcionario_cats`
-- 

CREATE TABLE `funcionario_cats` (
  `id_cat_funcionario` int(11) NOT NULL auto_increment,
  `funcao_funcionario` varchar(50) NOT NULL,
  PRIMARY KEY  (`id_cat_funcionario`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

-- 
-- Extraindo dados da tabela `funcionario_cats`
-- 

INSERT INTO `funcionario_cats` (`id_cat_funcionario`, `funcao_funcionario`) VALUES 
(1, 'GarÃ§om'),
(2, 'Caixa'),
(3, 'Cozinha'),
(4, 'RecepÃ§Ã£o'),
(5, 'Barman');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `mesa`
-- 

CREATE TABLE `mesa` (
  `id_mesa` int(11) NOT NULL auto_increment,
  `num_mesa` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  PRIMARY KEY  (`id_mesa`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

-- 
-- Extraindo dados da tabela `mesa`
-- 

INSERT INTO `mesa` (`id_mesa`, `num_mesa`, `status`) VALUES 
(1, 5, 0),
(2, 1, 0),
(3, 2, 0),
(4, 3, 0),
(5, 4, 0),
(6, 6, 0),
(7, 7, 0),
(8, 8, 0),
(9, 9, 0),
(10, 10, 0);

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `pedido`
-- 

CREATE TABLE `pedido` (
  `id_pedido` int(11) NOT NULL auto_increment,
  `id_card` int(11) NOT NULL,
  `id_cli` int(11) NOT NULL,
  `id_mesa` int(11) NOT NULL,
  `id_func` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  PRIMARY KEY  (`id_pedido`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

-- 
-- Extraindo dados da tabela `pedido`
-- 

INSERT INTO `pedido` (`id_pedido`, `id_card`, `id_cli`, `id_mesa`, `id_func`, `status`) VALUES 
(2, 1, 13, 4, 0, 0),
(3, 4, 15, 6, 0, 0);

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `pedidofechado`
-- 

CREATE TABLE `pedidofechado` (
  `id_fechado` int(11) NOT NULL auto_increment,
  `id_pedido` int(11) NOT NULL,
  `id_card` int(11) NOT NULL,
  `id_cli` int(11) NOT NULL,
  `id_mesa` int(11) NOT NULL,
  `id_func` int(11) NOT NULL,
  `totalconta` decimal(6,2) NOT NULL,
  `fechado` datetime NOT NULL,
  `id_caixa` int(11) NOT NULL,
  PRIMARY KEY  (`id_fechado`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

-- 
-- Extraindo dados da tabela `pedidofechado`
-- 

INSERT INTO `pedidofechado` (`id_fechado`, `id_pedido`, `id_card`, `id_cli`, `id_mesa`, `id_func`, `totalconta`, `fechado`, `id_caixa`) VALUES 
(1, 1, 3, 5, 8, 0, '2454.90', '2013-02-03 23:40:27', 4);

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `produtos`
-- 

CREATE TABLE `produtos` (
  `id_produto` int(11) NOT NULL auto_increment,
  `nome_produto` varchar(200) NOT NULL,
  `id_catproduto` int(11) NOT NULL,
  `valor_produto` decimal(6,2) NOT NULL,
  `img_produto` varchar(50) NOT NULL,
  `descricao_produto` varchar(255) NOT NULL,
  PRIMARY KEY  (`id_produto`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=85 ;

-- 
-- Extraindo dados da tabela `produtos`
-- 

INSERT INTO `produtos` (`id_produto`, `nome_produto`, `id_catproduto`, `valor_produto`, `img_produto`, `descricao_produto`) VALUES 
(1, 'Mile End - TÃ¡bua de frios', 1, '21.90', 'sem_imagem.jpg', 'TÃ¡bua de frios'),
(2, 'Pinner - Salada Caesars', 1, '24.90', 'sem_imagem.jpg', 'Salada Caesars'),
(3, 'Stockwell - Mix', 1, '12.00', 'sem_imagem.jpg', 'Stockwell - Mix (amendoim, castanha e passas)'),
(4, 'Alperton', 1, '21.90', 'sem_imagem.jpg', 'Bhajis de vegetais (bolinhos fritos com sementes de mostarda e de cominho, cenoura, gengibre e pimentas vermelhas ralados)'),
(5, 'Arsenal', 1, '19.90', 'sem_imagem.jpg', 'Carpaccio de carne e torradas'),
(6, 'Osterley', 1, '23.90', 'sem_imagem.jpg', 'Mix de linguiÃ§as flambadas na cachaÃ§a (trÃªs tipos de linguiÃ§as) '),
(7, 'London Bridge', 1, '49.90', 'sem_imagem.jpg', 'Bacalhau assado em bacon com alecrim e batata soute'),
(8, 'Waterloo', 1, '39.90', 'sem_imagem.jpg', 'FilÃ© de pescada empanado e frito, acompanhado por legumes refogados ou batatas fritas, servido com molho de mostarda'),
(9, 'Kenton', 1, '19.90', 'sem_imagem.jpg', 'GurjÃµes de peixe (com molho tÃ¡rtaro ou rose)'),
(10, 'Highgate', 1, '22.90', 'sem_imagem.jpg', 'Asas de frango com molho picante ou mostarda)'),
(11, 'Archway', 1, '24.90', 'sem_imagem.jpg', 'Peito de frango grelhado com salada'),
(12, 'Brixton', 1, '42.90', 'sem_imagem.jpg', 'FilÃ© grelhado a moda espanhola (com pÃ¡prica, pimentÃ£o vermelho, limÃ£o, pimenta fresca)'),
(13, 'Westminster', 1, '42.90', 'sem_imagem.jpg', 'Steak au poivre (filÃ© mignon ao molho de pimenta)'),
(14, 'Wimbledon', 1, '42.90', 'sem_imagem.jpg', 'FilÃ© com molho de cerveja, cebola e batata soute'),
(15, 'Old Street', 1, '24.90', 'sem_imagem.jpg', 'Aipim frito com carne seca'),
(16, 'Baker Street', 1, '29.90', 'sem_imagem.jpg', 'Costela suÃ­na ao molho barbecue'),
(17, 'Liverppol Street', 1, '24.90', 'sem_imagem.jpg', 'Kebabs de carne de porco com cogumelos'),
(18, 'Greenford', 1, '16.90', 'sem_imagem.jpg', 'Batatas fritas com parmesÃ£o'),
(19, 'Watford', 1, '20.90', 'sem_imagem.jpg', 'Batatas fritas com parmesÃ£o e calabresa'),
(20, 'Stratford', 1, '17.00', 'sem_imagem.jpg', 'Batatas fritas com pimenta calabresa e cebola '),
(21, 'Woodford', 1, '22.90', 'sem_imagem.jpg', 'Batatas fritas com bacon e cheddar'),
(22, 'Croxley', 4, '10.00', 'sem_imagem.jpg', 'Caldinho de feijÃ£o com lascas de alho douradas'),
(23, 'Richmond', 4, '12.00', 'sem_imagem.jpg', 'Caldo asiÃ¡tico com frango e noodles (afrodisÃ­aco com castanhas de caju, sementes e especiarias asiÃ¡ticas, com gengibre e pimentas frescas)'),
(24, 'Harlesden', 4, '14.00', 'sem_imagem.jpg', 'Caldo de sereia (peixe, camarÃ£o, mexilhÃ£o, lula e siri)'),
(25, 'Cyprus', 4, '12.00', 'sem_imagem.jpg', 'Creme de ervilha com carne'),
(26, 'Morden', 4, '12.00', 'sem_imagem.jpg', 'Creme de cebola com schitak'),
(27, 'Tower hill', 3, '19.90', 'sem_imagem.jpg', 'Carne assada ao vinho branco (carne assada desfiada, temperada com vinho branco, azeite de oliva, gotas de molho inglÃªs, ovos cozidos, alface, tomate e fritas)'),
(28, 'Silvertown', 3, '19.90', 'sem_imagem.jpg', 'Rosbife especial (pÃ£o, queijo parmesÃ£o ralado, alface americano, tomate, pimenta do reino e fritas)'),
(29, 'Piccadilly Circus', 3, '19.90', 'sem_imagem.jpg', 'Aberto de frango grelhado agridoce (pÃ£o de forma, frango, mostarda escura, maionese especial, queijo gorgonzola, uvas, alface, tomate e fritas) '),
(30, 'Fairlop', 3, '15.90', 'sem_imagem.jpg', 'Kani kama especial (pÃ£o fatiado, kani, cream cheese, agriÃ£o, cebola, cerejas picadas, alface, tomate e fritas) '),
(31, 'Oxford Circus', 3, '15.90', 'sem_imagem.jpg', 'Pernil com fatias de abacaxi grelhado'),
(32, 'Underground', 3, '19.90', 'sem_imagem.jpg', 'Hamburguer (100gr carne caseira, picles, cheddar, alface, tomate e fritas) '),
(33, 'Underground Special', 3, '21.90', 'sem_imagem.jpg', '200gr carne caseira, cheddar, cebola roxa, alface, tomate e maionese e fritas '),
(34, 'Kilburn', 3, '22.90', 'sem_imagem.jpg', 'FilÃ© mignon grelhado, bacon fatiado, ovo, queijo prato, alface, tomate e maionese no pÃ£o francÃªs e fritas'),
(35, 'Northfields', 5, '12.00', 'sem_imagem.jpg', 'Sorvete de creme com morangos flambados no conhaque'),
(36, 'Angel', 5, '8.00', 'sem_imagem.jpg', 'MaÃ§Ã£ assada'),
(37, 'Beckton', 5, '12.00', 'sem_imagem.jpg', 'Brownie com sorvete'),
(38, 'Tufnell Park', 5, '15.00', 'sem_imagem.jpg', 'Waffle (com sorvete e calda de chocolate ou Nutella) '),
(39, 'Dry Martini', 2, '10.90', 'sem_imagem.jpg', 'Gim, vermute seco'),
(40, 'Alexander', 2, '11.90', 'sem_imagem.jpg', 'Brandy, creme de cacau, creme de leite'),
(41, 'Marguerita', 2, '12.90', 'sem_imagem.jpg', 'Tequila, cointreau, suco de limÃ£o'),
(42, 'Thor', 2, '13.90', 'sem_imagem.jpg', 'Vodka, licor de coco, licor de chocolate, creme de leite '),
(43, 'Grasshopper', 2, '13.90', 'sem_imagem.jpg', 'Licor de menta, licor de cacau, creme de leite'),
(44, 'Caipirinha', 2, '9.90', 'sem_imagem.jpg', 'CachaÃ§a, frutas '),
(45, 'CaipirÃ­ssima', 2, '10.90', 'sem_imagem.jpg', 'Rum, frutas '),
(46, 'Caipivodka', 2, '10.90', 'sem_imagem.jpg', 'Vodka, frutas '),
(47, 'CaipisaquÃª', 2, '10.90', 'sem_imagem.jpg', 'SaquÃª, frutas'),
(48, 'Frozzen Morango', 2, '14.90', 'sem_imagem.jpg', 'Frozzen Morango'),
(49, 'Sexy On The Beach', 6, '13.90', 'sem_imagem.jpg', 'Vodka, licor de pÃªssego, suco de laranja, grenadine'),
(50, 'Pina Colada', 6, '11.50', 'sem_imagem.jpg', 'Rum branco, suco de abacaxi, leite de coco'),
(51, 'Mojito', 6, '11.90', 'sem_imagem.jpg', 'Rum branco, folhas de hortelÃ£ frescas, suco de limÃ£o, soda'),
(52, 'Blue Hawaii', 6, '13.90', 'sem_imagem.jpg', 'Vodka, suco de abacaxi, licor stock de curaÃ§au blue, soda, grenadine '),
(53, 'Sweet Woman', 6, '11.90', 'sem_imagem.jpg', 'Vodka, leite condensado, pÃªssego'),
(54, 'Kamikaze', 6, '13.90', 'sem_imagem.jpg', 'Vodka, licor stock de curaÃ§au blue, suco de limÃ£o, soda, gotas de grenadine'),
(55, 'Bloody Mary', 6, '11.90', 'sem_imagem.jpg', 'Vodka, suco de tomate, suco de limÃ£o, gotas de pimenta, gotas de molho inglÃªs, pimenta do reino '),
(56, 'Valle Nevado', 7, '15.90', 'sem_imagem.jpg', 'Licor stock de marula, leite condensado, brandy, chocolate quente'),
(57, 'Underground Flamejante', 7, '15.90', 'sem_imagem.jpg', 'Tequila, limÃ£o, cointreau, curaÃ§au '),
(58, 'Tequila Caliente', 7, '19.90', 'sem_imagem.jpg', 'Tequila, licor stock de chocolate, leite condensado, cafÃ© quente, chantilly'),
(59, 'Smirnoff', 8, '10.90', 'sem_imagem.jpg', 'Smirnoff'),
(60, 'Stolichnaya', 8, '11.90', 'sem_imagem.jpg', 'Stolichnaya'),
(61, 'Absolut', 8, '12.90', 'sem_imagem.jpg', 'Absolut'),
(62, 'Grey Goose', 8, '17.90', 'sem_imagem.jpg', 'Grey Goose'),
(63, 'Johnnie Walker Red Label', 9, '12.90', 'sem_imagem.jpg', 'Johnnie Walker Red Label Dose'),
(64, 'Johnnie Walker Red Label', 9, '130.00', 'sem_imagem.jpg', 'Johnnie Walker Red Label Garrafa'),
(65, 'Johnnie Walker Black Label', 9, '15.90', 'sem_imagem.jpg', 'Johnnie Walker Black Label Dose'),
(66, 'Johnnie Walker Black Label', 9, '200.00', 'sem_imagem.jpg', 'Johnnie Walker Black Label Garrafa'),
(67, 'Jack Danielâ€™s', 9, '14.90', 'sem_imagem.jpg', 'Jack Danielâ€™s'),
(68, 'Buchananâ€™s', 9, '16.90', 'sem_imagem.jpg', 'Buchananâ€™s'),
(69, 'Jose Cuervo Ouro', 10, '12.50', 'sem_imagem.jpg', 'Jose Cuervo Ouro'),
(70, 'Jose Cuervo Prata', 10, '12.50', 'sem_imagem.jpg', 'Jose Cuervo Prata'),
(71, 'Santa Helena', 11, '34.90', 'sem_imagem.jpg', 'Santa Helena'),
(72, 'Casal Garcia', 11, '41.90', 'sem_imagem.jpg', 'Casal Garcia'),
(73, 'Casillero Del Diablo', 11, '55.90', 'sem_imagem.jpg', 'Casillero Del Diablo'),
(74, 'Chandon', 12, '60.00', 'sem_imagem.jpg', 'Chandon'),
(75, 'Prosecco', 12, '50.00', 'sem_imagem.jpg', 'Prosecco'),
(76, 'Chopp Garoto 200 ml', 13, '3.90', 'sem_imagem.jpg', 'Chopp Garoto 200 ml'),
(77, 'Chopp caneca', 13, '5.00', 'sem_imagem.jpg', 'Chopp caneca'),
(78, 'Long neck', 13, '5.50', 'sem_imagem.jpg', 'Long neck (marcas sob consulta)'),
(79, 'Ãgua mineral', 14, '3.00', 'sem_imagem.jpg', 'Ãgua mineral '),
(80, 'Refrigerante', 14, '4.00', 'sem_imagem.jpg', 'Refrigerante'),
(81, 'Suco', 14, '6.00', 'sem_imagem.jpg', 'Suco (frutas sob consulta)'),
(82, 'EnergÃ©tico', 14, '12.00', 'sem_imagem.jpg', 'EnergÃ©tico'),
(83, 'Gin TÃ´nica', 14, '8.00', 'sem_imagem.jpg', 'Gin TÃ´nica'),
(84, 'Ice Tea', 14, '4.00', 'sem_imagem.jpg', 'Ice Tea');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `produto_cats`
-- 

CREATE TABLE `produto_cats` (
  `id_cat_produto` int(11) NOT NULL auto_increment,
  `tipo_produto` varchar(50) NOT NULL,
  PRIMARY KEY  (`id_cat_produto`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=15 ;

-- 
-- Extraindo dados da tabela `produto_cats`
-- 

INSERT INTO `produto_cats` (`id_cat_produto`, `tipo_produto`) VALUES 
(1, 'Appetizers'),
(2, 'Short Drinks'),
(3, 'Sandwiches'),
(4, 'Soups and Creams'),
(5, 'Dessert'),
(6, 'Long Drinks'),
(7, 'Hot Drinks'),
(8, 'Vodka'),
(9, 'Whisky'),
(10, 'Tequila'),
(11, 'Wines'),
(12, 'Sparkling'),
(13, 'Beers'),
(14, 'Soft Dinks');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `valorentrada`
-- 

CREATE TABLE `valorentrada` (
  `id_ent` int(11) NOT NULL auto_increment,
  `valor` decimal(6,2) NOT NULL,
  PRIMARY KEY  (`id_ent`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- 
-- Extraindo dados da tabela `valorentrada`
-- 

INSERT INTO `valorentrada` (`id_ent`, `valor`) VALUES 
(1, '50.00');
