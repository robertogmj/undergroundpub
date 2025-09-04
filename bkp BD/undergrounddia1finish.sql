-- phpMyAdmin SQL Dump
-- version 2.10.1
-- http://www.phpmyadmin.net
-- 
-- Servidor: localhost
-- Tempo de Geração: Mar 02, 2013 as 01:41 AM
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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=92 ;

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
(10, '000010'),
(11, '11'),
(12, '12'),
(13, '13'),
(14, '14'),
(15, '15'),
(16, '16'),
(17, '17'),
(18, '18'),
(19, '19'),
(20, '20'),
(21, '21'),
(22, '22'),
(23, '23'),
(24, '24'),
(25, '25'),
(26, '26'),
(27, '27'),
(28, '28'),
(29, '29'),
(30, ''),
(31, '31'),
(32, '32'),
(33, '33'),
(34, '34'),
(35, '35'),
(36, '36'),
(37, '37'),
(38, '38'),
(39, '39'),
(40, '40'),
(41, '41'),
(42, '42'),
(43, '43'),
(44, '44'),
(45, '45'),
(46, '46'),
(47, '47'),
(48, '48'),
(49, '49'),
(50, '50'),
(51, '51'),
(52, '52'),
(53, '53'),
(54, '54'),
(55, '55'),
(56, '56'),
(57, '57'),
(58, '58'),
(59, '59'),
(60, '61'),
(61, '64'),
(62, '71'),
(63, '73'),
(64, '74'),
(65, '75'),
(66, '77'),
(67, '76'),
(68, '78'),
(69, '79'),
(70, '81'),
(71, '80'),
(72, '81'),
(73, '82'),
(74, '83'),
(75, '84'),
(76, '85'),
(77, '86'),
(78, '87'),
(79, '88'),
(80, '89'),
(81, '90'),
(82, '91'),
(83, '92'),
(84, '93'),
(85, '94'),
(86, '95'),
(87, '97'),
(88, '98'),
(89, '99'),
(90, '100'),
(91, '96');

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=78 ;

-- 
-- Extraindo dados da tabela `cliente`
-- 

INSERT INTO `cliente` (`id_cliente`, `nome_cliente`, `cel_cliente`, `email_cli`, `nasc_cli`, `sexo_cli`) VALUES 
(1, 'Roberto Goncalves', '22 92551768', 'robertogmj@gmail.com', '0000-00-00', 'M'),
(2, 'ana barbieri', '2298786543', 'aninhabarbieri2@gmail.com', '0000-00-00', 'F'),
(3, 'Marco Chalita', '81231892', 'marco.chalita@yahoo.com.br', '0000-00-00', 'M'),
(4, 'rogerio britto', '2292193531', 'rogeriobritto@uol.com.br', '0000-00-00', 'M'),
(5, 'Claudio Afo nso', '99228838', 'claudioamrc@yahoo.com.br', '0000-00-00', ''),
(6, 'mike camariknha', '', '', '0000-00-00', ''),
(7, 'Poliana S. Freitas', '99537687', 'polianasf@yahoo', '0000-00-00', 'F'),
(8, 'mike machado', '2188429739', 'mikecamarinha@uol.com.br', '0000-00-00', 'M'),
(9, 'Claudia Muylaert', '27240622', 'cmuylaert@yahoo', '0000-00-00', 'F'),
(10, 'Betina Brito', '92218860', 'bmbritto@uol.com.br', '0000-00-00', 'F'),
(11, 'angelo breda escudine', '2288068258', 'adescudine@gmail.com', '0000-00-00', 'M'),
(12, 'Luciana Barbosa', '81263098', 'santosbarbosa.luciana@gmail', '0000-00-00', 'F'),
(13, 'leonardo nominato', '2299844770', 'leotrinomi2@gmail.cm', '0000-00-00', 'M'),
(14, 'frederico mansur', '2299195454', 'fredtelhada@hotmail.com', '0000-00-00', 'M'),
(15, 'roberto santos', '2299828141', 'vogel_301@hotmail.com', '0000-00-00', 'M'),
(16, 'beatriz siqueira', '', '', '0000-00-00', 'F'),
(17, 'diogo miquelito', '2299790251', 'dmiquelito@hotmail.com', '0000-00-00', 'M'),
(18, 'maricio martins', '2281264773', 'mauricio.martins@grupompe.com.br', '0000-00-00', ''),
(19, 'joao jose quintino', '2298416566', 'joaojoseqb@globo.com', '0000-00-00', ''),
(20, 'Manuela Portugal', '98117018', 'manuelaport@yahoo.com.br', '0000-00-00', 'F'),
(21, 'antonio marcos souto de azevedo', '2299964791', 'amoreira35@bol.com', '0000-00-00', 'M'),
(22, 'andrea moreira araujo de azevedo', '2298212500', 'andreamoreira35@hotmail.com', '0000-00-00', 'F'),
(23, 'gisela cabral schiavo', '2298185124', 'giselacabraladv@hotmail.com', '0000-00-00', 'F'),
(24, 'maria valeria monteiro', '2298340987', 'valeriamarins32@hotmail.com', '0000-00-00', 'F'),
(25, 'mariana marins monteiro', '2299910347', 'marianamarins17@hotmail.com', '0000-00-00', 'F'),
(26, 'jose renato de abreu machado', '2298441747', 'jrebatoam@yahoo.com.br', '0000-00-00', 'M'),
(27, 'jose carlos ferreira monteiro', '2288264274', '', '0000-00-00', 'M'),
(28, 'fabio luiz fagundes', '2298120114', 'fagundes@censanet.com.br', '0000-00-00', 'M'),
(29, 'fabio luiz fagundes', '2298120114', 'fagundes@censanet.com.br', '0000-00-00', 'M'),
(30, 'fabio luiz fagundes', '2298120114', 'fagundes@censanet.com.br', '0000-00-00', 'M'),
(31, 'alfredo thomaz', '2298959846', 'mothomaz2006@yahoo.com.br', '0000-00-00', 'M'),
(32, 'adriana tholmaz', '2299834047', 'mothomaz2006@yahoo.com.br', '0000-00-00', 'F'),
(33, 'luciana ferreira', '2288080040', 'lf.fagundes@gmail.com', '0000-00-00', 'F'),
(34, 'fagner das  neves', '2292169486', 'arq.dasneves@gmail.com', '0000-00-00', 'M'),
(35, 'neila rodrigues riscado', '2227231139', 'nrtriscado@gmail.colm', '0000-00-00', 'F'),
(36, 'jose narciso riscado', '2227231139', 'riscado.jn@gail.com', '0000-00-00', 'M'),
(37, 'munr barreto', '2299195049', 'munirbbatera@gmailcom', '0000-00-00', ''),
(38, 'frederico almeida', '2292770134', 'fredericojb@yahoo.com.br', '0000-00-00', 'M'),
(39, 'francisco almeida', '219950526', 'arquitetura@chicoalmeida.com.br', '0000-00-00', 'M'),
(40, 'durval queiroz', '2281121315', 'durvalqueiroz@yahoo.com.br', '0000-00-00', 'M'),
(41, 'Paula Amorim', '99896055', 'paullasg@hotmail.com', '0000-00-00', 'F'),
(42, 'thiago felisberto', '2298288931', 'felisberto100@yahoo.com.br', '0000-00-00', 'M'),
(43, 'na paula costa', '2297190019', '', '0000-00-00', 'F'),
(44, 'Larissa Miranda', '99999532', 'lmirandasa@gmail.c', '0000-00-00', 'F'),
(45, 'ana paula costa', '2298190019', '', '0000-00-00', 'F'),
(46, 'ana luisa nunes', '2298285996', 'acavalcantenunes@gmail.com', '0000-00-00', 'F'),
(47, 'priscilla da cunha lopes', '2299540100', 'p-cunha-lopes@bol.com.br', '0000-00-00', 'F'),
(48, 'rogerio venancio', '2299812907', 'rogeriovenancio@uol.com.br', '0000-00-00', 'M'),
(49, 'gabriela albernaz', '2299363756', 'gabialbernaz@yahoo.com.br', '0000-00-00', 'F'),
(50, 'diogo oliveira', '2281516953', 'diogo.oliveira_ecologus@llx.com.br', '0000-00-00', 'M'),
(51, 'thiagok oliveira', '2798520776', '', '0000-00-00', 'M'),
(52, 'andressa lovatto', '2792557727', '', '0000-00-00', 'F'),
(53, 'glauce magalhaes', '2299446528', 'glaucebio@yahoo.com.br', '0000-00-00', 'F'),
(54, 'luisa gomes', '2299949381', 'lululovecat@hotmail.com', '0000-00-00', 'F'),
(55, 'vladmir senrq', '2297063725', '', '0000-00-00', 'M'),
(56, 'gustavo malk', '2281361860', '', '0000-00-00', 'M'),
(57, 'janaina bessa', '3391995052', '', '0000-00-00', 'F'),
(58, 'caio paes', '2297339013', '', '0000-00-00', 'M'),
(59, 'joao victor vieira', '2227316381', '', '0000-00-00', 'M'),
(60, 'gustavo dangelo', '2299898996', '', '0000-00-00', 'M'),
(61, 'israel esquef', '2281286718', 'iesquef@gmail.com', '0000-00-00', 'M'),
(62, 'jose  henrique  meireles', '2288174258', 'jh.meireles@gmail.com', '0000-00-00', 'M'),
(63, 'julio crespo', '2281259178', 'juliocesarcrespo@bol.com.br', '0000-00-00', 'M'),
(64, 'marcos vinicius barcelos', '2299741866', '', '0000-00-00', 'M'),
(65, 'vinicius crespo', '2298160417', '', '0000-00-00', 'M'),
(66, 'marcelo cretton', '2292051713', '', '0000-00-00', 'M'),
(67, 'cintia amim', '2288092127', '', '0000-00-00', 'F'),
(68, 'sandra santos', '2299556246', '', '0000-00-00', 'F'),
(69, 'gustavo santos', '2299556246', '', '0000-00-00', 'M'),
(70, 'francisco carlos mansur', '2298188482', '', '0000-00-00', 'M'),
(71, 'mirella queiroz', '2899040195', '', '0000-00-00', 'F'),
(72, 'lais cavalcante', '22', '', '0000-00-00', 'F'),
(73, 'thiago carvalho', '2299130001', '', '0000-00-00', 'M'),
(74, 'rosely abreu', '2298759323', '', '0000-00-00', 'F'),
(75, 'maria eduarda caetano', '2299428573', '', '0000-00-00', 'F'),
(76, 'raisa almeida', '2298386606', '', '0000-00-00', 'F'),
(77, 'ivo said', '2298789989', '', '0000-00-00', 'M');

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=108 ;

-- 
-- Extraindo dados da tabela `consumo`
-- 

INSERT INTO `consumo` (`id_consumo`, `id_pedido`, `qtd_produto`, `id_produto`, `valor_produto`, `id_status`) VALUES 
(1, 40, 4, 91, '6.00', 1),
(2, 45, 1, 91, '6.00', 1),
(3, 3, 1, 83, '6.00', 1),
(4, 34, 1, 83, '6.00', 1),
(5, 47, 1, 6, '23.90', 2),
(6, 36, 1, 8, '23.90', 2),
(7, 36, 1, 65, '10.90', 1),
(8, 36, 1, 101, '4.00', 1),
(9, 37, 1, 77, '12.90', 1),
(10, 18, 2, 101, '4.00', 1),
(11, 22, 1, 83, '6.00', 1),
(12, 39, 1, 83, '6.00', 1),
(14, 18, 1, 8, '23.90', 2),
(15, 18, 1, 10, '25.90', 2),
(16, 18, 1, 83, '6.00', 1),
(17, 18, 1, 83, '6.00', 1),
(18, 18, 1, 102, '5.00', 1),
(19, 39, 5, 83, '6.00', 1),
(20, 48, 1, 83, '6.00', 1),
(21, 48, 1, 83, '6.00', 1),
(22, 16, 2, 83, '6.00', 1),
(23, 13, 1, 46, '10.90', 1),
(24, 12, 1, 77, '12.90', 1),
(25, 46, 1, 91, '6.00', 1),
(26, 51, 1, 98, '7.00', 1),
(27, 33, 1, 77, '12.90', 1),
(28, 53, 2, 91, '6.00', 1),
(29, 56, 1, 91, '6.00', 1),
(30, 57, 1, 83, '6.00', 1),
(31, 16, 1, 101, '4.00', 1),
(32, 55, 1, 87, '6.00', 1),
(33, 20, 1, 46, '10.90', 1),
(34, 16, 1, 17, '19.90', 2),
(35, 16, 1, 101, '4.00', 1),
(36, 6, 1, 12, '16.90', 2),
(37, 6, 1, 101, '4.00', 1),
(38, 20, 1, 77, '12.90', 1),
(39, 12, 1, 46, '10.90', 1),
(40, 40, 2, 91, '6.00', 1),
(41, 47, 1, 83, '6.00', 1),
(42, 50, 1, 102, '5.00', 1),
(43, 50, 1, 2, '24.90', 2),
(44, 45, 1, 77, '12.90', 1),
(45, 34, 1, 91, '6.00', 1),
(46, 52, 1, 96, '5.00', 1),
(47, 24, 1, 60, '60.00', 1),
(48, 53, 1, 10, '25.90', 2),
(49, 57, 1, 83, '6.00', 1),
(50, 63, 1, 86, '5.00', 1),
(51, 31, 1, 83, '6.00', 1),
(52, 47, 1, 83, '6.00', 1),
(53, 28, 1, 103, '12.00', 1),
(54, 28, 1, 77, '12.90', 1),
(55, 32, 1, 46, '10.90', 1),
(56, 12, 1, 1, '21.90', 2),
(57, 22, 1, 9, '24.90', 2),
(58, 3, 2, 101, '4.00', 1),
(59, 31, 3, 83, '6.00', 1),
(60, 47, 1, 93, '14.00', 1),
(61, 19, 1, 83, '6.00', 1),
(62, 12, 1, 77, '12.90', 1),
(63, 22, 1, 31, '29.90', 2),
(64, 34, 1, 83, '6.00', 1),
(65, 32, 1, 87, '6.00', 1),
(66, 32, 1, 87, '6.00', 1),
(67, 0, 1, 91, '6.00', 1),
(68, 47, 1, 83, '6.00', 1),
(69, 48, 2, 83, '6.00', 1),
(70, 0, 1, 7, '19.90', 2),
(71, 18, 1, 83, '6.00', 1),
(72, 16, 1, 83, '6.00', 1),
(73, 12, 1, 77, '12.90', 1),
(74, 15, 1, 102, '5.00', 1),
(75, 15, 1, 49, '13.90', 1),
(76, 15, 1, 8, '23.90', 2),
(77, 15, 1, 10, '25.90', 2),
(78, 18, 1, 102, '5.00', 1),
(79, 0, 1, 28, '34.90', 2),
(80, 0, 1, 99, '3.00', 1),
(81, 26, 1, 52, '13.90', 1),
(82, 26, 1, 54, '13.90', 1),
(83, 31, 1, 83, '6.00', 1),
(84, 28, 1, 101, '4.00', 1),
(85, 28, 1, 83, '6.00', 1),
(86, 34, 1, 99, '3.00', 1),
(87, 19, 1, 101, '4.00', 1),
(88, 12, 1, 100, '4.00', 1),
(89, 20, 2, 77, '12.90', 1),
(90, 26, 1, 99, '3.00', 1),
(91, 26, 1, 100, '4.00', 1),
(92, 26, 1, 79, '15.90', 1),
(93, 26, 1, 1, '21.90', 2),
(94, 26, 1, 79, '15.90', 1),
(95, 26, 1, 100, '4.00', 1),
(96, 26, 1, 99, '3.00', 1),
(97, 18, 1, 83, '6.00', 1),
(98, 40, 2, 91, '6.00', 1),
(99, 26, 1, 12, '16.90', 2),
(100, 2, 1, 101, '4.00', 1),
(101, 43, 2, 45, '10.90', 1),
(102, 45, 4, 77, '12.90', 1),
(103, 45, 1, 103, '12.00', 1),
(104, 45, 1, 8, '23.90', 2),
(105, 37, 1, 83, '6.00', 1),
(106, 31, 1, 4, '18.90', 2),
(107, 31, 1, 103, '12.00', 1);

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `consumoerror`
-- 

CREATE TABLE `consumoerror` (
  `id_consumo` int(11) NOT NULL auto_increment,
  `id_pedido` int(11) NOT NULL,
  `qtd_produto` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `valor_produto` decimal(6,2) NOT NULL,
  `id_status` int(11) NOT NULL,
  PRIMARY KEY  (`id_consumo`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=25 ;

-- 
-- Extraindo dados da tabela `consumoerror`
-- 

INSERT INTO `consumoerror` (`id_consumo`, `id_pedido`, `qtd_produto`, `id_produto`, `valor_produto`, `id_status`) VALUES 
(1, 3, 1, 12, '42.90', 1),
(2, 3, 1, 83, '8.00', 1),
(3, 3, 5, 83, '8.00', 1),
(4, 3, 1, 105, '0.00', 1),
(5, 3, 1, 85, '0.00', 1),
(6, 6, 1, 1, '21.90', 2),
(7, 6, 1, 3, '12.00', 2),
(9, 0, 1, 12, '42.90', 1),
(10, 2, 1, 8, '39.90', 1),
(11, 5, 1, 83, '8.00', 1),
(12, 5, 1, 78, '5.50', 1),
(13, 3, 1, 83, '8.00', 1),
(14, 2, 2, 102, '0.00', 1),
(15, 7, 1, 83, '8.00', 1),
(17, 0, 1, 83, '8.00', 1),
(18, 11, 1, 57, '15.90', 1),
(19, 5, 1, 60, '11.90', 1),
(20, 11, 1, 100, '0.00', 1),
(21, 11, 1, 77, '5.00', 1),
(22, 3, 1, 101, '0.00', 1),
(23, 3, 1, 101, '0.00', 1),
(24, 0, 1, 87, '0.00', 1);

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

-- 
-- Extraindo dados da tabela `consumofechado`
-- 

INSERT INTO `consumofechado` (`id_consumo`, `id_pedido`, `id_produto`, `valor_produto`) VALUES 
(1, 8, 99, '0.00');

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=15 ;

-- 
-- Extraindo dados da tabela `funcionario`
-- 

INSERT INTO `funcionario` (`id_funcionario`, `nome_funcionario`, `id_cat_funcionario`, `login`, `senha`) VALUES 
(6, 'Maria Cristina Martins Sikolowski', 1, 'sikolowski', '0502'),
(7, 'Rafael SimÃµes Mendes Oliveira', 1, 'rafasmo', '0901'),
(8, 'Jeniffer Rangel Franca', 2, 'jeniffer', '9172'),
(9, 'Remo Silva', 1, 'silva', '3007'),
(10, 'Fillype Bahiense', 6, 'fillype', '0309'),
(11, 'Cozinha', 3, 'cozinha', '1022'),
(12, 'receptor', 4, 'receptor', '123456'),
(13, 'Caixa', 2, 'caixa', '123456'),
(14, 'garcom', 1, 'garcom', '123456');

-- --------------------------------------------------------

-- 
-- Estrutura da tabela `funcionario_cats`
-- 

CREATE TABLE `funcionario_cats` (
  `id_cat_funcionario` int(11) NOT NULL auto_increment,
  `funcao_funcionario` varchar(50) NOT NULL,
  PRIMARY KEY  (`id_cat_funcionario`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7 ;

-- 
-- Extraindo dados da tabela `funcionario_cats`
-- 

INSERT INTO `funcionario_cats` (`id_cat_funcionario`, `funcao_funcionario`) VALUES 
(1, 'GarÃ§om'),
(2, 'Caixa'),
(3, 'Cozinha'),
(4, 'RecepÃ§Ã£o'),
(5, 'Barman'),
(6, 'Metre');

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=76 ;

-- 
-- Extraindo dados da tabela `pedido`
-- 

INSERT INTO `pedido` (`id_pedido`, `id_card`, `id_cli`, `id_mesa`, `id_func`, `status`) VALUES 
(1, 2, 3, 0, 0, 0),
(2, 12, 5, 0, 0, 0),
(3, 13, 4, 0, 0, 0),
(4, 11, 7, 0, 0, 0),
(5, 14, 8, 0, 0, 0),
(6, 1, 9, 0, 0, 0),
(7, 10, 10, 0, 0, 0),
(10, 16, 13, 0, 0, 0),
(12, 18, 15, 0, 0, 0),
(13, 19, 16, 0, 0, 0),
(14, 19, 16, 0, 0, 0),
(15, 20, 17, 0, 0, 0),
(16, 21, 18, 0, 0, 0),
(17, 21, 18, 0, 0, 0),
(18, 22, 19, 0, 0, 0),
(19, 9, 12, 0, 0, 0),
(20, 23, 21, 0, 0, 0),
(21, 24, 22, 0, 0, 0),
(22, 25, 23, 0, 0, 0),
(23, 26, 24, 0, 0, 0),
(24, 27, 25, 0, 0, 0),
(25, 28, 26, 0, 0, 0),
(26, 29, 27, 0, 0, 0),
(27, 52, 29, 0, 0, 0),
(28, 53, 31, 0, 0, 0),
(29, 54, 32, 0, 0, 0),
(30, 55, 33, 0, 0, 0),
(31, 56, 34, 0, 0, 0),
(32, 58, 35, 0, 0, 0),
(33, 59, 36, 0, 0, 0),
(34, 60, 37, 0, 0, 0),
(35, 61, 38, 0, 0, 0),
(36, 82, 39, 0, 0, 0),
(37, 79, 40, 0, 0, 0),
(38, 80, 41, 0, 0, 0),
(39, 78, 42, 0, 0, 0),
(40, 81, 44, 0, 0, 0),
(41, 77, 45, 0, 0, 0),
(42, 77, 45, 0, 0, 0),
(43, 76, 46, 0, 0, 0),
(44, 75, 47, 0, 0, 0),
(45, 74, 48, 0, 0, 0),
(46, 73, 49, 0, 0, 0),
(47, 70, 50, 0, 0, 0),
(48, 71, 51, 0, 0, 0),
(49, 69, 52, 0, 0, 0),
(50, 68, 53, 0, 0, 0),
(51, 66, 54, 0, 0, 0),
(52, 67, 55, 0, 0, 0),
(53, 65, 56, 0, 0, 0),
(54, 64, 57, 0, 0, 0),
(55, 63, 58, 0, 0, 0),
(56, 62, 59, 0, 0, 0),
(57, 50, 60, 0, 0, 0),
(58, 50, 60, 0, 0, 0),
(59, 49, 61, 0, 0, 0),
(60, 48, 62, 0, 0, 0),
(61, 47, 63, 0, 0, 0),
(62, 46, 64, 0, 0, 0),
(63, 45, 65, 0, 0, 0),
(64, 44, 66, 0, 0, 0),
(65, 43, 67, 0, 0, 0),
(66, 42, 68, 0, 0, 0),
(67, 41, 69, 0, 0, 0),
(68, 40, 70, 0, 0, 0),
(69, 39, 71, 0, 0, 0),
(70, 38, 72, 0, 0, 0),
(71, 37, 73, 0, 0, 0),
(72, 86, 74, 0, 0, 0),
(73, 85, 75, 0, 0, 0),
(74, 84, 76, 0, 0, 0),
(75, 83, 77, 0, 0, 0);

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3 ;

-- 
-- Extraindo dados da tabela `pedidofechado`
-- 

INSERT INTO `pedidofechado` (`id_fechado`, `id_pedido`, `id_card`, `id_cli`, `id_mesa`, `id_func`, `totalconta`, `fechado`, `id_caixa`) VALUES 
(1, 9, 4, 12, 0, 0, '0.00', '2013-03-01 21:38:15', 13),
(2, 8, 15, 11, 0, 0, '0.00', '2013-03-01 21:41:10', 13);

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=328 ;

-- 
-- Extraindo dados da tabela `produtos`
-- 

INSERT INTO `produtos` (`id_produto`, `nome_produto`, `id_catproduto`, `valor_produto`, `img_produto`, `descricao_produto`) VALUES 
(1, 'Mile End - TÃƒÂ¡bua de frios', 1, '21.90', 'sem_imagem.jpg', 'TÃƒÂ¡bua de frios'),
(2, 'Pinner - Salada Caesars', 1, '24.90', 'sem_imagem.jpg', 'Salada Caesars'),
(3, 'Stockwell - Mix', 1, '12.00', 'sem_imagem.jpg', 'Stockwell - Mix (amendoim, castanha e passas)'),
(4, 'Alperton', 1, '18.90', 'sem_imagem.jpg', 'Bhajis de vegetais (bolinhos fritos com sementes de mostarda e de cominho, cenoura, gengibre e pimentas vermelhas ralados)'),
(5, 'Arsenal', 1, '21.90', 'sem_imagem.jpg', 'Carpaccio de carne e torradas'),
(6, 'Osterley', 1, '23.90', 'sem_imagem.jpg', 'Mix de linguiÃƒÂ§as flambadas na cachaÃƒÂ§a (trÃƒÂªs tipos de linguiÃƒÂ§as) '),
(7, 'Kenton', 1, '19.90', 'sem_imagem.jpg', 'GurjÃƒÂµes de peixe (com molho tÃƒÂ¡rtaro ou rose)'),
(8, 'Highgate', 1, '23.90', 'sem_imagem.jpg', 'Asas de frango com molho picante ou mostarda)'),
(9, 'Old Street', 1, '24.90', 'sem_imagem.jpg', 'Aipim frito com carne seca'),
(10, 'Baker Street', 1, '25.90', 'sem_imagem.jpg', 'Costela suÃƒÂ­na ao molho barbecue'),
(11, 'Liverpool Street', 1, '24.90', 'sem_imagem.jpg', 'Kebabs de carne de porco com cogumelos'),
(12, 'Greenford', 1, '16.90', 'sem_imagem.jpg', 'Batatas fritas com parmesÃƒÂ£o'),
(13, 'Watford', 1, '21.90', 'sem_imagem.jpg', 'Batatas fritas com parmesÃƒÂ£o e calabresa'),
(14, 'Stratford', 1, '17.90', 'sem_imagem.jpg', 'Batatas fritas com pimenta calabresa e cebola '),
(15, 'Woodford', 1, '21.90', 'sem_imagem.jpg', 'Batatas fritas com bacon e cheddar'),
(16, 'Tower hill', 3, '19.90', 'sem_imagem.jpg', 'Carne assada ao vinho branco (carne assada desfiada, temperada com vinho branco, azeite de oliva, gotas de molho inglÃƒÂªs, ovos cozidos, alface, tomate e fritas)'),
(17, 'Silvertown', 3, '19.90', 'sem_imagem.jpg', 'Rosbife especial (pÃƒÂ£o, queijo parmesÃƒÂ£o ralado, alface americano, tomate, pimenta do reino e fritas)'),
(18, 'Piccadilly Circus', 3, '19.90', 'sem_imagem.jpg', 'Aberto de frango grelhado agridoce (pÃƒÂ£o de forma, frango, mostarda escura, maionese especial, queijo gorgonzola, uvas, alface, tomate e fritas) '),
(19, 'Fairlop', 3, '15.90', 'sem_imagem.jpg', 'Kani kama especial (pÃƒÂ£o fatiado, kani, cream cheese, agriÃƒÂ£o, cebola, cerejas picadas, alface, tomate e fritas) '),
(20, 'Oxford Circus', 3, '15.90', 'sem_imagem.jpg', 'Pernil com fatias de abacaxi grelhado'),
(21, 'Underground', 3, '19.90', 'sem_imagem.jpg', 'Hamburguer (100gr carne caseira, picles, cheddar, alface, tomate e fritas) '),
(22, 'Underground Special', 3, '21.90', 'sem_imagem.jpg', '200gr carne caseira, cheddar, cebola roxa, alface, tomate e maionese e fritas '),
(23, 'Kilburn', 3, '22.90', 'sem_imagem.jpg', 'FilÃƒÂ© mignon grelhado, bacon fatiado, ovo, queijo prato, alface, tomate e maionese no pÃƒÂ£o francÃƒÂªs e fritas'),
(24, 'Northfields', 5, '12.00', 'sem_imagem.jpg', 'Sorvete de creme com morangos flambados no conhaque'),
(25, 'Angel', 5, '12.00', 'sem_imagem.jpg', 'MaÃƒÂ§ÃƒÂ£ assada'),
(26, 'Beckton', 5, '15.00', 'sem_imagem.jpg', 'Brownie com sorvete'),
(27, 'Tufnell Park', 5, '15.00', 'sem_imagem.jpg', 'Waffle (com sorvete e calda de chocolate ou Nutella) '),
(28, 'London Bridge', 1, '34.90', 'sem_imagem.jpg', 'Bacalhau assado em bacon com alecrim e batata soute'),
(29, 'Waterloo', 1, '30.90', 'sem_imagem.jpg', 'FilÃƒÂ© de pescada empanado e frito, acompanhado por legumes refogados ou batatas fritas, servido com molho de mostarda'),
(30, 'Archway', 1, '20.90', 'sem_imagem.jpg', 'Peito de frango grelhado com salada'),
(31, 'Brixton', 1, '29.90', 'sem_imagem.jpg', 'FilÃƒÂ© grelhado a moda espanhola (com pÃƒÂ¡prica, pimentÃƒÂ£o vermelho, limÃƒÂ£o, pimenta fresca)'),
(32, 'Westminster', 1, '26.90', 'sem_imagem.jpg', 'Steak au poivre (filÃƒÂ© mignon ao molho de pimenta)'),
(33, 'Wimbledon', 1, '29.90', 'sem_imagem.jpg', 'FilÃƒÂ© com molho de cerveja, cebola e batata soute'),
(34, 'Croxley', 4, '12.90', 'sem_imagem.jpg', 'Caldinho de feijÃƒÂ£o com lascas de alho douradas'),
(35, 'Richmond', 4, '15.90', 'sem_imagem.jpg', 'Caldo asiÃƒÂ¡tico com frango e noodles (afrodisÃƒÂ­aco com castanhas de caju, sementes e especiarias asiÃƒÂ¡ticas, com gengibre e pimentas frescas)'),
(36, 'Harlesden', 4, '17.90', 'sem_imagem.jpg', 'Caldo de sereia (peixe, camarÃƒÂ£o, mexilhÃƒÂ£o, lula e siri)'),
(37, 'Cyprus', 4, '12.90', 'sem_imagem.jpg', 'Creme de ervilha com carne'),
(38, 'Morden', 4, '12.90', 'sem_imagem.jpg', 'Creme de cebola com schitak'),
(39, 'Dry Martini', 2, '11.90', 'sem_imagem.jpg', 'Gim, vermute seco'),
(40, 'Alexander', 2, '10.90', 'sem_imagem.jpg', 'Brandy, creme de cacau, creme de leite'),
(41, 'Marguerita', 2, '12.90', 'sem_imagem.jpg', 'Tequila, cointreau, suco de limÃƒÂ£o'),
(42, 'Thor', 2, '10.90', 'sem_imagem.jpg', 'Vodka, licor de coco, licor de chocolate, creme de leite '),
(43, 'Grasshopper', 2, '12.90', 'sem_imagem.jpg', 'Licor de menta, licor de cacau, creme de leite'),
(44, 'Caipirinha', 2, '9.90', 'sem_imagem.jpg', 'CachaÃƒÂ§a, frutas '),
(45, 'CaipirÃƒÂ­ssima', 2, '10.90', 'sem_imagem.jpg', 'Rum, frutas '),
(46, 'Caipivodka', 2, '10.90', 'sem_imagem.jpg', 'Vodka, frutas '),
(47, 'CaipisaquÃƒÂª', 2, '10.90', 'sem_imagem.jpg', 'SaquÃƒÂª, frutas'),
(48, 'Frozzen Morango', 2, '10.90', 'sem_imagem.jpg', 'Frozzen Morango'),
(49, 'Sexy On The Beach', 6, '13.90', 'sem_imagem.jpg', 'Vodka, licor de pÃƒÂªssego, suco de laranja, grenadine'),
(50, 'Pina Colada', 6, '11.90', 'sem_imagem.jpg', 'Rum branco, suco de abacaxi, leite de coco'),
(51, 'Mojito', 6, '11.90', 'sem_imagem.jpg', 'Rum branco, folhas de hortelÃƒÂ£ frescas, suco de limÃƒÂ£o, soda'),
(52, 'Blue Hawaii', 6, '13.90', 'sem_imagem.jpg', 'Vodka, suco de abacaxi, licor stock de curaÃƒÂ§au blue, soda, grenadine '),
(53, 'Sweet Woman', 6, '11.90', 'sem_imagem.jpg', 'Vodka, leite condensado, pÃƒÂªssego'),
(54, 'Kamikaze', 6, '13.90', 'sem_imagem.jpg', 'Vodka, licor stock de curaÃƒÂ§au blue, suco de limÃƒÂ£o, soda, gotas de grenadine'),
(55, 'Bloody Mary', 6, '11.90', 'sem_imagem.jpg', 'Vodka, suco de tomate, suco de limÃƒÂ£o, gotas de pimenta, gotas de molho inglÃƒÂªs, pimenta do reino '),
(56, 'Santa Helena', 11, '34.90', 'sem_imagem.jpg', 'Santa Helena'),
(57, 'Casal Garcia', 11, '41.90', 'sem_imagem.jpg', 'Casal Garcia'),
(58, 'Casillero Del Diablo', 11, '55.90', 'sem_imagem.jpg', 'Casillero Del Diablo'),
(59, 'Periquita', 11, '37.90', 'sem_imagem.jpg', 'Vinho Periquita'),
(60, 'Chandon', 12, '60.00', 'sem_imagem.jpg', 'Chandon'),
(61, 'Prosecco', 12, '50.00', 'sem_imagem.jpg', 'Prosecco'),
(62, 'Valle Nevado', 7, '15.90', 'sem_imagem.jpg', 'Licor stock de marula, leite condensado, brandy, chocolate quente'),
(63, 'Underground Flamejante', 7, '12.90', 'sem_imagem.jpg', 'Tequila, limÃƒÂ£o, cointreau, curaÃƒÂ§au '),
(64, 'Tequila Caliente', 7, '15.90', 'sem_imagem.jpg', 'Tequila, licor stock de chocolate, leite condensado, cafÃƒÂ© quente, chantilly'),
(65, 'Smirnoff', 8, '10.90', 'sem_imagem.jpg', 'Smirnoff'),
(66, 'Stolichnaya', 8, '11.90', 'sem_imagem.jpg', 'Stolichnaya'),
(67, 'Absolut', 8, '12.90', 'sem_imagem.jpg', 'Absolut'),
(69, 'Grey Goose', 8, '17.90', 'sem_imagem.jpg', 'Grey Goose'),
(70, 'Rum', 14, '7.90', 'sem_imagem.jpg', 'Dose de Rum'),
(71, 'Brandy', 14, '7.90', 'sem_imagem.jpg', 'Dose de Brandy'),
(72, 'Campari', 14, '8.90', 'sem_imagem.jpg', 'Dose de Campari'),
(73, 'Absinto', 14, '10.90', 'sem_imagem.jpg', 'Dose de Absinto'),
(74, 'Big Apple', 14, '9.90', 'sem_imagem.jpg', 'Dose de Big Apple'),
(75, 'Jose Cuervo Ouro', 10, '12.50', 'sem_imagem.jpg', 'Jose Cuervo Ouro'),
(76, 'Jose Cuervo Prata', 10, '12.50', 'sem_imagem.jpg', 'Jose Cuervo Prata'),
(77, 'Johnnie Walker Red Label', 9, '12.90', 'sem_imagem.jpg', 'Johnnie Walker Red Label Dose'),
(78, 'Johnnie Walker Red Label', 9, '130.00', 'sem_imagem.jpg', 'Johnnie Walker Red Label Garrafa'),
(79, 'Johnnie Walker Black Label', 9, '15.90', 'sem_imagem.jpg', 'Johnnie Walker Black Label Dose'),
(80, 'Johnnie Walker Black Label', 9, '200.00', 'sem_imagem.jpg', 'Johnnie Walker Black Label Garrafa'),
(81, 'Jack DanielÃ¢â‚¬â„¢s', 9, '14.90', 'sem_imagem.jpg', 'Jack DanielÃ¢â‚¬â„¢s'),
(82, 'BuchananÃ¢â‚¬â„¢s', 9, '16.90', 'sem_imagem.jpg', 'BuchananÃ¢â‚¬â„¢s'),
(83, 'Chopp caneca', 13, '6.00', 'sem_imagem.jpg', 'Chopp caneca'),
(84, 'Chopp Garoto 200 ml', 13, '4.00', 'sem_imagem.jpg', 'Chopp Garoto 200 ml'),
(85, 'Amstel Pulse', 13, '8.00', 'sem_imagem.jpg', 'Long Neck Amstel Pulse'),
(86, 'Antarctica Pilsen', 13, '5.00', 'sem_imagem.jpg', 'Long Neck Antarctica Pilsen'),
(87, 'Bohemia Confraria', 13, '6.00', 'sem_imagem.jpg', 'Long Neck Bohemia Confraria'),
(88, 'Bohemia Pilsen', 13, '5.00', 'sem_imagem.jpg', 'Long Neck Bohemia Pilsen'),
(89, 'Brahma Liber (Sem Alcool)', 13, '5.00', 'sem_imagem.jpg', 'Long Neck Brahma Liber Sem Alcool'),
(90, 'Brahma Malzbier', 13, '5.00', 'sem_imagem.jpg', 'Long Neck Brahma Malzbier'),
(91, 'Budweiser', 13, '6.00', 'sem_imagem.jpg', 'Long Neck Budweiser'),
(92, 'Caracu', 13, '5.00', 'sem_imagem.jpg', 'Long Neck Caracu'),
(93, 'Duff', 13, '14.00', 'sem_imagem.jpg', 'Long Neck Duff'),
(94, 'Heineken', 13, '6.00', 'sem_imagem.jpg', 'Long Neck Heineken'),
(95, 'Itaipava Premium', 13, '5.00', 'sem_imagem.jpg', 'Long Neck Itaipava Premium'),
(96, 'Skol Pilsen', 13, '5.00', 'sem_imagem.jpg', 'Long Neck Skol Pilsen'),
(97, 'Skol Premium', 13, '6.00', 'sem_imagem.jpg', 'Long Neck Skol Premium'),
(98, 'Stella Artois', 13, '7.00', 'sem_imagem.jpg', 'Long Neck Stella Artols'),
(99, 'ÃƒÂgua mineral sem gas', 14, '3.00', 'sem_imagem.jpg', 'ÃƒÂgua mineral sem gas'),
(100, 'Agua Mineral com Gas', 14, '4.00', 'sem_imagem.jpg', 'Agua Mineral com GAs'),
(101, 'Refrigerante', 14, '4.00', 'sem_imagem.jpg', 'Refrigerante'),
(102, 'Suco', 14, '5.00', 'sem_imagem.jpg', 'Suco (frutas sob consulta)'),
(103, 'Red Bull', 14, '12.00', 'sem_imagem.jpg', 'Energetico Red Bull'),
(104, 'Monster Energy', 14, '11.00', 'sem_imagem.jpg', 'Energetico Monster Energy'),
(105, 'Agua Tonica', 14, '4.00', 'sem_imagem.jpg', 'Ãgua Tonica'),
(106, 'Ice Tea', 14, '4.00', 'sem_imagem.jpg', 'Ice Tea'),
(107, 'Smirnoff Ice', 14, '6.90', 'sem_imagem.jpg', 'Smirnoff Ice');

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
(1, '0.00');
