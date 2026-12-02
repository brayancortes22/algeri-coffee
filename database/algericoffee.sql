-- Base de datos oficial Algeri Coffee (MySQL 8 / MariaDB)
-- Proyecto formativo SENA - Algeciras, Huila

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `algericoffee`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `algericoffee`;

DROP TABLE IF EXISTS `detalle_pedidos`;
DROP TABLE IF EXISTS `pedidos`;
DROP TABLE IF EXISTS `productos`;
DROP TABLE IF EXISTS `usuario`;

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomUser` varchar(60) NOT NULL,
  `apeUser` varchar(60) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `passUser` varchar(255) NOT NULL,
  `rolUser` tinyint(1) NOT NULL DEFAULT 2 COMMENT '1=Admin, 2=Client',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_usuario_email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomProducto` varchar(100) NOT NULL,
  `valProducto` int(11) NOT NULL,
  `Description` text NOT NULL,
  `Imagen` varchar(255) NOT NULL,
  `categoria` varchar(50) NOT NULL DEFAULT 'Cafés',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) NOT NULL,
  `Total` int(11) NOT NULL,
  `Fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `cliente_nombre` varchar(100) DEFAULT NULL,
  `canal` varchar(20) NOT NULL DEFAULT 'Web',
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  PRIMARY KEY (`id`),
  KEY `idx_pedidos_user` (`idUser`),
  CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `detalle_pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idPedido` int(11) NOT NULL,
  `idProducto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `subTotal` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_detalle_pedido` (`idPedido`),
  KEY `idx_detalle_producto` (`idProducto`),
  CONSTRAINT `detalle_pedidos_ibfk_1` FOREIGN KEY (`idPedido`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `detalle_pedidos_ibfk_2` FOREIGN KEY (`idProducto`) REFERENCES `productos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Usuarios demo con contraseñas cifradas en bcrypt (AdminAlgeri2023! / ClienteAlgeri2023!)
INSERT INTO `usuario` (`id`, `nomUser`, `apeUser`, `Email`, `passUser`, `rolUser`) VALUES
(1, 'Administrador', 'Algeri', 'admin@algericoffee.local', '$2y$10$jAyEmOqUTyqGmW6jcF2vxOBbdkPy9/yYab.xj7apgKiQ5CIEI1HbS', 1),
(2, 'Cliente', 'Invitado', 'cliente@algericoffee.local', '$2y$10$PCqZuvxN5JPjXu9Y95e8guQouh0eoGfILWwYHQVGJSAcKdW9nWQRS', 2);

-- Catálogo de productos Algeri Coffee (Algeciras, Huila)
INSERT INTO `productos` (`id`, `nomProducto`, `valProducto`, `Description`, `Imagen`, `categoria`) VALUES
(1, 'Café Americano', 2500, 'Bebida caliente preparada con espresso de origen huilense y agua purificada, balanceada y aromática.', 'assets/img/productos/slide1.jpg', 'Bebidas Calientes'),
(2, 'Café Campesino', 2500, 'Taza de café elaborada con granos cultivados en fincas locales de Algeciras de manera artesanal y sostenible.', 'assets/img/productos/slide2.jpg', 'Bebidas Calientes'),
(3, 'Café Espresso', 2500, 'Extracción concentrada y aromática de café molido fino con crema dorada persistente.', 'assets/img/productos/slide3.jpg', 'Bebidas Calientes'),
(4, 'Milo Caliente', 4000, 'Clásica mezcla de chocolate y malta disuelta en leche caliente cremosa.', 'assets/img/productos/slide4.jpg', 'Bebidas Calientes'),
(5, 'Capuccino Caliente', 6000, 'Espresso doble equilibrado con leche vaporizada y suave corona de espuma.', 'assets/img/productos/slide5.jpg', 'Especialidades'),
(6, 'Capuccino Amaretto / Crema Irlandesa', 9000, 'Variación artesanal de capuccino con notas licorosas de amaretto o crema irlandesa.', 'assets/img/productos/slide6.jpg', 'Especialidades'),
(7, 'Capuccino Baileys', 9000, 'Capuccino cremoso infusionado con crema irlandesa Baileys y cacao espolvoreado.', 'assets/img/productos/slide7.jpg', 'Especialidades'),
(8, 'Latte Artesanal', 6000, 'Café espresso suave combinado con abundante leche texturizada y arte latte en taza.', 'assets/img/productos/foto2.jpeg', 'Especialidades'),
(9, 'Aromática de Panela', 1500, 'Infusión tradicional huilense preparada con panela orgánica y notas caramelizadas reconfortantes.', 'assets/img/productos/foto6.jpeg', 'Aromáticas'),
(10, 'Aromática de Frutas', 5000, 'Infusión natural caliente con mezcla de frutas frescas, hierbas aromáticas y especias.', 'assets/img/productos/slide10.jpg', 'Aromáticas'),
(11, 'Aromática de Hierbabuena', 3500, 'Infusión fresca de hojas de hierbabuena con aroma mentolado y propiedades digestivas.', 'assets/img/productos/slide11.jpg', 'Aromáticas'),
(12, 'Té Chai Manzana Canela', 8000, 'Infusión especiada con manzana, canela y té negro, ideal para disfrutar caliente o frío.', 'assets/img/productos/slide12.jpg', 'Aromáticas'),
(13, 'Capuccino Frío con Helado', 9000, 'Bebida refrescante de espresso frío servido sobre helado de vainilla y salsa de chocolate.', 'assets/img/productos/foto4.jpeg', 'Bebidas Frías'),
(14, 'Granizado de Café', 9000, 'Café espresso batido con hielo triturado, textura granizada y crema chantilly.', 'assets/img/productos/foto8.jpeg', 'Bebidas Frías'),
(15, 'Malteada de Café', 10000, 'Cremosa malteada de café de origen con helado, crema batida y toque de caramelo.', 'assets/img/productos/foto1.jpeg', 'Bebidas Frías'),
(16, 'Frappé de Maracuyá', 9500, 'Bebida fría frutal con pulpa natural de maracuyá huilense y crema batida.', 'assets/img/productos/foto9.jpeg', 'Bebidas Frías'),
(17, 'Torta de Chocolate con Helado', 11000, 'Porción de bizcocho húmedo de chocolate artesanal acompañado de bola de helado.', 'assets/img/productos/foto10.jpeg', 'Repostería'),
(18, 'Café de Origen Algeri 250g', 22000, 'Bolsa de café especial cultivado en Algeciras, Huila. Tostión media y notas dulces.', 'assets/img/productos/foto11.jpeg', 'Café en Grano / Molido');

INSERT INTO `pedidos` (`id`, `idUser`, `Total`, `Fecha`, `cliente_nombre`, `canal`, `estado`) VALUES
(1, 2, 11500, '2023-08-15 10:30:00', 'Cliente Invitado', 'WhatsApp', 'Completado'),
(2, 2, 22000, '2023-08-22 15:45:00', 'Cliente Invitado', 'Web', 'Completado');

INSERT INTO `detalle_pedidos` (`id`, `idPedido`, `idProducto`, `cantidad`, `subTotal`) VALUES
(1, 1, 1, 2, 5000),
(2, 1, 5, 1, 6000),
(3, 1, 9, 1, 500),
(4, 2, 18, 1, 22000);

COMMIT;
