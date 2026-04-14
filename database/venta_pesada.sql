-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-04-2026 a las 03:38:54
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `venta_pesada`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `orden` int(11) NOT NULL DEFAULT 0,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `slug`, `descripcion`, `activo`, `orden`, `creado_en`) VALUES
(1, 'Mulas', 'mulas', 'Tractocamiones y unidades tractoras para arrastre de semirremolques y cargas diversas.', 1, 10, '2026-04-11 23:07:57'),
(2, 'Grúas', 'gruas', 'Equipos de izaje y manipulación pesada.', 1, 20, '2026-04-11 23:07:57'),
(3, 'Cama bajas', 'cama-bajas', 'Semirremolques de plataforma baja para cargas voluminosas.', 1, 30, '2026-04-11 23:07:57'),
(4, 'Modulares', 'modulares', 'Equipos modulares y plataformas extensibles.', 1, 40, '2026-04-11 23:07:57'),
(5, 'Maquinaria pesada', 'maquinaria-pesada', 'Excavadoras, retroexcavadoras y maquinaria de obra.', 1, 50, '2026-04-11 23:07:57'),
(6, 'Equipos especiales', 'equipos-especiales', 'Transporte especial y soluciones a medida.', 1, 60, '2026-04-11 23:07:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_web`
--

CREATE TABLE `configuracion_web` (
  `id` int(10) UNSIGNED NOT NULL,
  `clave` varchar(80) NOT NULL,
  `valor` longtext DEFAULT NULL,
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuracion_web`
--

INSERT INTO `configuracion_web` (`id`, `clave`, `valor`, `actualizado_en`) VALUES
(1, 'empresa_nombre', 'Equipo Pesado Pro', '2026-04-11 23:07:57'),
(2, 'empresa_tagline', 'Soluciones en transporte y maquinaria de alto valor', '2026-04-11 23:07:57'),
(3, 'telefono', '+507 6974-9731', '2026-04-11 23:57:39'),
(4, 'whatsapp_numero', '50769749731', '2026-04-11 23:57:39'),
(5, 'whatsapp_mensaje', 'Hola, quiero información sobre sus equipos pesados.', '2026-04-11 23:07:57'),
(6, 'email', 'ventas@equipopesadopro.com', '2026-04-11 23:07:57'),
(7, 'direccion', 'Zona industrial, Panama— Atención previa cita', '2026-04-11 23:57:39'),
(8, 'facebook', 'https://facebook.com/', '2026-04-11 23:07:57'),
(9, 'instagram', 'https://instagram.com/', '2026-04-11 23:07:57'),
(10, 'linkedin', 'https://linkedin.com/', '2026-04-11 23:07:57'),
(11, 'hero_titulo', 'Maquinaria y transporte pesado de confianza', '2026-04-11 23:07:57'),
(12, 'hero_subtitulo', 'Catálogo curado, inspección técnica y acompañamiento comercial para cerrar operaciones seguras.', '2026-04-11 23:07:57'),
(13, 'hero_boton_catalogo', 'Ver catálogo', '2026-04-11 23:07:57'),
(14, 'hero_boton_whatsapp', 'WhatsApp comercial', '2026-04-11 23:07:57'),
(15, 'mapa_embed', '', '2026-04-11 23:07:57'),
(16, 'logo_ruta', 'uploads/site/7e9f23ad0ded8ba374713cb6ec601182.png', '2026-04-11 23:53:30'),
(17, 'banner_hero_ruta', 'uploads/site/1e1ecaa968e1a38e5572ab22a24cad22.jpg', '2026-04-11 23:44:29'),
(18, 'meta_descripcion', 'Catálogo de mulas, grúas, cama bajas, modulares y maquinaria pesada. Cotización y negociación directa con asesores.', '2026-04-11 23:19:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contactos_recibidos`
--

CREATE TABLE `contactos_recibidos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `telefono` varchar(40) NOT NULL DEFAULT '',
  `asunto` varchar(200) NOT NULL DEFAULT '',
  `mensaje` text NOT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `ip_origen` varchar(45) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `contactos_recibidos`
--

INSERT INTO `contactos_recibidos` (`id`, `nombre`, `email`, `telefono`, `asunto`, `mensaje`, `leido`, `ip_origen`, `creado_en`) VALUES
(1, 'Carlos Méndez', 'cmendez@empresa-demo.com', '+58 414-1112233', 'Cotización cama baja', 'Buen día, necesitamos cotización formal para transporte de un transformador de 85 toneladas.', 1, '127.0.0.1', '2026-04-11 23:07:57'),
(2, 'Industrias Delta', 'compras@delta-demo.com', '+58 424-9988776', 'Disponibilidad grúa 100t', '¿Todavía está disponible la Grove GMK4100? Podemos visitar esta semana.', 1, '127.0.0.1', '2026-04-11 23:07:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `orden` int(11) NOT NULL DEFAULT 0,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`, `slug`, `activo`, `orden`, `creado_en`) VALUES
(1, 'Volvo', 'volvo', 1, 10, '2026-04-11 23:07:57'),
(2, 'Mercedes-Benz', 'mercedes-benz', 1, 20, '2026-04-11 23:07:57'),
(3, 'Liebherr', 'liebherr', 1, 30, '2026-04-11 23:07:57'),
(4, 'Grove', 'grove', 1, 40, '2026-04-11 23:07:57'),
(5, 'Nooteboom', 'nooteboom', 1, 50, '2026-04-11 23:07:57'),
(6, 'Goldhofer', 'goldhofer', 1, 60, '2026-04-11 23:07:57'),
(7, 'CAT / Caterpillar', 'caterpillar', 1, 70, '2026-04-11 23:07:57'),
(8, 'Komatsu', 'komatsu', 1, 80, '2026-04-11 23:07:57'),
(9, 'MAN', 'man', 1, 90, '2026-04-11 23:07:57'),
(10, 'Scania', 'scania', 1, 100, '2026-04-11 23:07:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `codigo_interno` varchar(64) DEFAULT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `marca_id` int(10) UNSIGNED NOT NULL,
  `modelo` varchar(120) NOT NULL DEFAULT '',
  `anio` smallint(5) UNSIGNED DEFAULT NULL,
  `estado_condicion` enum('nuevo','semi_nuevo','usado','reacondicionado') NOT NULL DEFAULT 'usado',
  `precio` decimal(14,2) DEFAULT NULL,
  `mostrar_precio` tinyint(1) NOT NULL DEFAULT 0,
  `ubicacion` varchar(200) NOT NULL DEFAULT '',
  `disponibilidad` enum('disponible','reservado','vendido','en_negociacion','proximamente') NOT NULL DEFAULT 'disponible',
  `descripcion_corta` varchar(500) NOT NULL DEFAULT '',
  `descripcion_completa` text DEFAULT NULL,
  `especificaciones` text DEFAULT NULL,
  `imagen_principal` varchar(255) NOT NULL DEFAULT '',
  `destacado` tinyint(1) NOT NULL DEFAULT 0,
  `orden_visualizacion` int(11) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `codigo_interno`, `categoria_id`, `marca_id`, `modelo`, `anio`, `estado_condicion`, `precio`, `mostrar_precio`, `ubicacion`, `disponibilidad`, `descripcion_corta`, `descripcion_completa`, `especificaciones`, `imagen_principal`, `destacado`, `orden_visualizacion`, `activo`, `creado_en`, `actualizado_en`) VALUES
(1, 'Mula Volvo FH16 750 6x4', 'MU-VOL-FH16-001', 1, 1, 'FH16 750', 2019, 'semi_nuevo', 185000.00, 1, 'Depósito Central — Miranda', 'disponible', 'Tractor de alto torque para operaciones de largo recorrido y cargas exigentes.', 'Unidad revisada en taller autorizado, documentación al día y listo para operación inmediata. Ideal para flotas que priorizan consumo controlado y confiabilidad en rutas mixtas.', 'Motor: D16K750\r\nEjes: 6x4\r\nCabina: Globetrotter XL\r\nKilometraje referencial: 420.000 km\r\nEquipamiento: retarder, suspensión neumática trasera.', 'https://www.volvotrucks.es/content/dam/volvo-trucks/markets/master/p2764/trucks/models/volvo-fh16/landing/some-image-volvo-fh16-cgi-exterior.jpg', 1, 10, 1, '2026-04-11 23:07:57', '2026-04-11 23:26:01'),
(2, 'Grúa todo terreno Grove GMK4100', 'GR-GRO-4100-02', 2, 4, 'GMK4100', 2017, 'usado', NULL, 0, 'Patio técnico — Valencia', 'en_negociacion', 'Grúa móvil de gran capacidad para proyectos industriales y montajes especiales.', 'Equipo operativo con historial de mantenimiento documentado. Inspección de estructura y mecanismos disponible para comprador serio. Se coordina visita con técnico.', 'Capacidad nominal: 100 t\r\nPluma telescópica principal + jib\r\nChasis: 5 ejes\r\nMotor Mercedes OM502LA\r\nContrapesos incluidos.', 'https://cdn.thecraneclub.com/uploads/item/104201-104300/all-terrain-cranes-grove-gmk-4100l-1-for-sale-104278-c7434ed794ee5334.jpg', 1, 20, 1, '2026-04-11 23:07:57', '2026-04-11 23:27:51'),
(3, 'Cama baja Nooteboom OSDS-58-03V', 'CB-NOO-5803-03', 3, 5, 'OSDS-58-03V', 2020, 'nuevo', 320000.00, 1, 'Stock importación — La Guaira', 'disponible', 'Semirremolque de plataforma extensible para cargas sobredimensionadas.', 'Configuración europea con ejes hidráulicos y rampas de acceso reforzadas. Perfecto para transformadores, turbinas y componentes de planta industrial.', 'Carga útil estimada: 58 t\r\nEjes: 3 file + extensión\r\nLargo útil extendido: hasta 29 m\r\nSuspensión hidroneumática\r\nFrenos EBS.', 'https://img.linemedia.com/img/s/low-bed-semi-trailer-Nooteboom-OSDS-48-03---1774629047539210715_big--26032718243713031300.jpg', 1, 30, 1, '2026-04-11 23:07:57', '2026-04-11 23:29:23'),
(4, 'Modular Goldhofer STZ-P9', 'MD-GOL-STZP9-04', 4, 6, 'STZ-P9', 2018, 'semi_nuevo', NULL, 0, 'Yard logístico — Barquisimeto', 'disponible', 'Plataforma modular multi-eje para transporte de proyectos especiales.', 'Unidad versátil para maniobras controladas en espacios reducidos. Se entrega con documentación de ensayos y manual de operación.', 'Módulos: 9 líneas de carga\r\nAltura de carga mínima\r\nDirección electro-hidráulica\r\nSuperficie antideslizante reforzada.', 'https://semitrailers.net/wp-content/uploads/2022/11/goldhofer-scaled.jpg', 0, 40, 1, '2026-04-11 23:07:57', '2026-04-11 23:34:06'),
(5, 'Excavadora Caterpillar 336F L', 'MP-CAT-336F-05', 5, 7, '336F L', 2016, 'usado', 210000.00, 1, 'Obra en cierre — Anzoátegui', 'reservado', 'Excavadora de oruga con brazo largo, preparada para movimiento de tierra pesada.', 'Máquina con horómetro verificable y kit de sellos recientes. Incluye cucharón estándar y línea auxiliar para martillo.', 'Peso operativo: ~36.2 t\r\nMotor C9.3 ACERT\r\nPotencia bruta: 303 HP\r\nCucharón 1.9 m³\r\nCabina ROPS certificada.', 'https://www.bossmachinery.nl/data/images/vehicles/l_01_Caterpillar%20336FL%20-%20BM5140_01.JPEG', 1, 50, 1, '2026-04-11 23:07:57', '2026-04-11 23:30:20'),
(6, 'Mula Scania R500 8x4 con caja volco', 'MU-SCA-R500-06', 1, 10, 'R500', 2015, 'usado', 95000.00, 1, 'Terminal de carga — Maracay', 'disponible', 'Configuración minera / agregados con alta estabilidad lateral.', 'Chasis reforzado, suspensión preparada para terrenos irregulares. Caja de acero de espesor industrial con mantenimiento reciente.', 'Motor: DC13 500 HP\r\nTransmisión: Opticruise\r\n8x4 con doble tracción posterior\r\nCapacidad caja: 24 m³ aprox.', 'https://www.ztruck.lv/cache/images/331813094/scania-r500-8x4_3616588711.jpg', 0, 60, 1, '2026-04-11 23:07:57', '2026-04-11 23:34:50'),
(7, 'Grúa Liebherr LTM 1090-4.2', 'GR-LIE-1090-07', 2, 3, 'LTM 1090-4.2', 2021, 'semi_nuevo', 480000.00, 1, 'Base operativa — Caracas', 'proximamente', 'Grúa telescópica de 90 t con chasis compacto de 4 ejes.', 'Unidad de bajo kilometraje, controles actualizados y telemetría disponible. Entrega sujeta a liberación de proyecto corporativo.', 'Capacidad: 90 t\r\nLargo pluma principal: 60 m\r\nChasis 4 ejes\r\nMotor Liebherr\r\nAsistente de carga LICCON3.', 'https://img.linemedia.com/img/s/construction-equipment-truck-crane-Liebherr-LTM-1090-4-2---1749800897431184668_big--25061310465470216600.jpg', 1, 70, 1, '2026-04-11 23:07:57', '2026-04-11 23:31:30'),
(8, 'Cama baja MAN TGX + semirremolque Faymonville', 'CB-MAN-TGX-FAY-08', 3, 9, 'TGX 33.580 + MultiMAX', 2022, 'nuevo', NULL, 0, 'Concesionario aliado — Lara', 'disponible', 'Conjunto tractor + cama baja extensible para proyectos de energía.', 'Paquete homologado para rutas nacionales. Asesoría incluida para permisos especiales y escolta.', 'Tractor 6x4\r\nSemirremolque 4 ejes extensible\r\nRampas hidráulicas\r\nWinch auxiliar opcional (consultar).', 'https://ciezarowki.pl/wp-content/uploads/2025/10/1d-29.jpg', 0, 80, 1, '2026-04-11 23:07:57', '2026-04-11 23:35:30'),
(9, 'Mula Mercedes-Benz Actros 3363', 'MU-MB-ACT3363-09', 1, 2, 'Actros 3363', 2018, 'reacondicionado', 128000.00, 1, 'Taller certificado — Carabobo', 'disponible', 'Reacondicionamiento mayor con garantía de componentes críticos.', 'Se reemplazó embrague, turbos revisados y sistema de frenos certificado. Ideal para operador que busca equilibrio precio / confiabilidad.', 'Motor OM473 630 HP\r\nTransmisión Powershift\r\nCabina StreamSpace\r\nAire acondicionado dual zona.', 'https://www.truck1.es/img/xxl/2149/Cabeza-tractora-Mercedes-Benz-ACTROS-3363-6X4-EURO-6-RETARDER-TIPPING-HYDRAULICS-TRK-4-YEARS-WARRANTY-Checa_2149_2496672163988.jpg', 0, 90, 1, '2026-04-11 23:07:57', '2026-04-11 23:36:09'),
(10, 'Komatsu PC490LC-11 — línea de demolición', 'MP-KOM-PC490-10', 5, 8, 'PC490LC-11', 2019, 'usado', 275000.00, 1, 'Yard industrial — Zulia', 'vendido', 'Excavadora de demolición con pluma reforzada y cabina elevada.', 'Equipo vendido — se mantiene en catálogo como referencia de inventario rotativo. Consulte unidades equivalentes en llegada.', 'Contrapeso reforzado\r\nCabina elevada\r\nProtecciones FOPS\r\nLíneas auxiliares dobles\r\nBrazo HD.', 'https://cdn.ironpla.net/i/20851/180/3aed5a7e-58b1-474f-b11c-527cdeb308dd.jpg', 0, 100, 1, '2026-04-11 23:07:57', '2026-04-11 23:37:41'),
(11, 'Equipo especial: Doll + cama modular 12 ejes', 'ES-DOLL-12AX-11', 6, 6, 'THP/SL', 2017, 'usado', NULL, 0, 'Proyecto offshore — Oriente', 'en_negociacion', 'Conjunto para transporte de piezas de planta y transformadores.', 'Operación supervisada por ingeniería de ruta. Se vende como paquete completo con documentación de ensayos de carga.', '12 líneas modulares\r\nGóndola intermedia\r\nDirección sincronizada\r\nCapacidad según estudio de carga.', 'https://image.made-in-china.com/2f0j00TLbqNIsPbJuE/12-Axle-16-Axis-Modular-Transport-Truck-Heavy-Equipment-Transport-Trailer-Semi-Trailer.webp', 1, 110, 1, '2026-04-11 23:07:57', '2026-04-11 23:32:08'),
(12, 'Grúa Grove RT890E — rough terrain', 'GR-GRO-RT890-12', 2, 4, 'RT890E', 2014, 'usado', 89000.00, 1, 'Patio sur — Táchira', 'disponible', 'Grúa todoterreno para frentes de obra sin acceso pavimentado.', 'Mantenimiento de transmisión y convertidor reciente. Ideal para montaje de estructuras metálicas y servicios petroleros.', 'Capacidad: 90 US ton\r\nPluma principal 47 m\r\nMotor Cummins QSL9\r\n4x4 con bloqueos\r\nEstabilizadores H-style.', 'https://www.smequipment.com/wp-content/uploads/2022/11/Grove-RT890E-231606-3.jpg', 0, 120, 1, '2026-04-11 23:07:57', '2026-04-11 23:38:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_imagenes`
--

CREATE TABLE `producto_imagenes` (
  `id` int(10) UNSIGNED NOT NULL,
  `producto_id` int(10) UNSIGNED NOT NULL,
  `ruta` varchar(255) NOT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `producto_imagenes`
--

INSERT INTO `producto_imagenes` (`id`, `producto_id`, `ruta`, `orden`, `creado_en`) VALUES
(1, 1, 'https://images.unsplash.com/photo-1566576721346-7283560f876b?w=1200&q=80', 1, '2026-04-11 23:07:57'),
(2, 1, 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=1200&q=80', 2, '2026-04-11 23:07:57'),
(3, 2, 'https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=1200&q=80', 1, '2026-04-11 23:07:57'),
(4, 3, 'https://images.unsplash.com/photo-1601584115197-26ecc0bba532?w=1200&q=80', 1, '2026-04-11 23:07:57'),
(5, 5, 'https://images.unsplash.com/photo-1590644362807-349ba82cf68f?w=1200&q=80', 1, '2026-04-11 23:07:57'),
(6, 7, 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=1200&q=80', 1, '2026-04-11 23:07:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_admin`
--

CREATE TABLE `usuarios_admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario` varchar(64) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nombre` varchar(120) NOT NULL DEFAULT '',
  `email` varchar(190) NOT NULL DEFAULT '',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios_admin`
--

INSERT INTO `usuarios_admin` (`id`, `usuario`, `password_hash`, `nombre`, `email`, `activo`, `creado_en`) VALUES
(1, 'admin', '$2y$10$Aj2cF.xBLPXGDn0pVPuJgulnkEbYwQWHT/TQous.LGkuZoCnFyNA.', 'Administrador', 'admin@ventapesada.local', 1, '2026-04-11 23:07:57');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indices de la tabla `configuracion_web`
--
ALTER TABLE `configuracion_web`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `contactos_recibidos`
--
ALTER TABLE `contactos_recibidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contactos_leido` (`leido`),
  ADD KEY `idx_contactos_fecha` (`creado_en`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_productos_cat` (`categoria_id`),
  ADD KEY `idx_productos_marca` (`marca_id`),
  ADD KEY `idx_productos_activo_dest` (`activo`,`destacado`,`orden_visualizacion`),
  ADD KEY `idx_productos_disp` (`disponibilidad`);

--
-- Indices de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pi_producto` (`producto_id`);

--
-- Indices de la tabla `usuarios_admin`
--
ALTER TABLE `usuarios_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `configuracion_web`
--
ALTER TABLE `configuracion_web`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT de la tabla `contactos_recibidos`
--
ALTER TABLE `contactos_recibidos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios_admin`
--
ALTER TABLE `usuarios_admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_productos_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`);

--
-- Filtros para la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  ADD CONSTRAINT `fk_pi_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
