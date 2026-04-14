-- ============================================================
-- Venta Pesada - Esquema MySQL completo + datos demo
-- Charset: utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS contactos_recibidos;
DROP TABLE IF EXISTS producto_imagenes;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS marcas;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios_admin;
DROP TABLE IF EXISTS configuracion_web;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Usuarios administradores
-- ------------------------------------------------------------
CREATE TABLE usuarios_admin (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(64) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nombre VARCHAR(120) NOT NULL DEFAULT '',
  email VARCHAR(190) NOT NULL DEFAULT '',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contraseña demo: Admin123!
INSERT INTO usuarios_admin (usuario, password_hash, nombre, email) VALUES
('admin', '$2y$10$Aj2cF.xBLPXGDn0pVPuJgulnkEbYwQWHT/TQous.LGkuZoCnFyNA.', 'Administrador', 'admin@ventapesada.local');

-- ------------------------------------------------------------
-- Categorías
-- ------------------------------------------------------------
CREATE TABLE categorias (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  descripcion TEXT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  orden INT NOT NULL DEFAULT 0,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Marcas
-- ------------------------------------------------------------
CREATE TABLE marcas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  orden INT NOT NULL DEFAULT 0,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Productos
-- ------------------------------------------------------------
CREATE TABLE productos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  codigo_interno VARCHAR(64) NULL,
  categoria_id INT UNSIGNED NOT NULL,
  marca_id INT UNSIGNED NOT NULL,
  modelo VARCHAR(120) NOT NULL DEFAULT '',
  anio SMALLINT UNSIGNED NULL,
  estado_condicion ENUM('nuevo','semi_nuevo','usado','reacondicionado') NOT NULL DEFAULT 'usado',
  precio DECIMAL(14,2) NULL,
  mostrar_precio TINYINT(1) NOT NULL DEFAULT 0,
  ubicacion VARCHAR(200) NOT NULL DEFAULT '',
  disponibilidad ENUM('disponible','reservado','vendido','en_negociacion','proximamente') NOT NULL DEFAULT 'disponible',
  descripcion_corta VARCHAR(500) NOT NULL DEFAULT '',
  descripcion_completa TEXT NULL,
  especificaciones TEXT NULL,
  imagen_principal VARCHAR(255) NOT NULL DEFAULT '',
  destacado TINYINT(1) NOT NULL DEFAULT 0,
  orden_visualizacion INT NOT NULL DEFAULT 0,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT,
  CONSTRAINT fk_productos_marca FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE RESTRICT,
  KEY idx_productos_cat (categoria_id),
  KEY idx_productos_marca (marca_id),
  KEY idx_productos_activo_dest (activo, destacado, orden_visualizacion),
  KEY idx_productos_disp (disponibilidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Galería de imágenes por producto
-- ------------------------------------------------------------
CREATE TABLE producto_imagenes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  producto_id INT UNSIGNED NOT NULL,
  ruta VARCHAR(255) NOT NULL,
  orden INT NOT NULL DEFAULT 0,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pi_producto FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
  KEY idx_pi_producto (producto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Configuración clave-valor del sitio
-- ------------------------------------------------------------
CREATE TABLE configuracion_web (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  clave VARCHAR(80) NOT NULL UNIQUE,
  valor LONGTEXT NULL,
  actualizado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Mensajes de contacto
-- ------------------------------------------------------------
CREATE TABLE contactos_recibidos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  telefono VARCHAR(40) NOT NULL DEFAULT '',
  asunto VARCHAR(200) NOT NULL DEFAULT '',
  mensaje TEXT NOT NULL,
  leido TINYINT(1) NOT NULL DEFAULT 0,
  ip_origen VARCHAR(45) NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_contactos_leido (leido),
  KEY idx_contactos_fecha (creado_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Datos demo: categorías
-- ============================================================
INSERT INTO categorias (nombre, slug, descripcion, activo, orden) VALUES
('Mulas', 'mulas', 'Tractocamiones y unidades tractoras para arrastre de semirremolques y cargas diversas.', 1, 10),
('Grúas', 'gruas', 'Equipos de izaje y manipulación pesada.', 1, 20),
('Cama bajas', 'cama-bajas', 'Semirremolques de plataforma baja para cargas voluminosas.', 1, 30),
('Modulares', 'modulares', 'Equipos modulares y plataformas extensibles.', 1, 40),
('Maquinaria pesada', 'maquinaria-pesada', 'Excavadoras, retroexcavadoras y maquinaria de obra.', 1, 50),
('Equipos especiales', 'equipos-especiales', 'Transporte especial y soluciones a medida.', 1, 60);

-- ============================================================
-- Datos demo: marcas
-- ============================================================
INSERT INTO marcas (nombre, slug, activo, orden) VALUES
('Volvo', 'volvo', 1, 10),
('Mercedes-Benz', 'mercedes-benz', 1, 20),
('Liebherr', 'liebherr', 1, 30),
('Grove', 'grove', 1, 40),
('Nooteboom', 'nooteboom', 1, 50),
('Goldhofer', 'goldhofer', 1, 60),
('CAT / Caterpillar', 'caterpillar', 1, 70),
('Komatsu', 'komatsu', 1, 80),
('MAN', 'man', 1, 90),
('Scania', 'scania', 1, 100);

-- ============================================================
-- Configuración inicial del sitio (clave => valor)
-- ============================================================
INSERT INTO configuracion_web (clave, valor) VALUES
('empresa_nombre', 'Equipo Pesado Pro'),
('empresa_tagline', 'Soluciones en transporte y maquinaria de alto valor'),
('telefono', '+58 424-0000000'),
('whatsapp_numero', '584240000000'),
('whatsapp_mensaje', 'Hola, quiero información sobre sus equipos pesados.'),
('email', 'ventas@equipopesadopro.com'),
('direccion', 'Zona industrial, Caracas — Atención previa cita'),
('facebook', 'https://facebook.com/'),
('instagram', 'https://instagram.com/'),
('linkedin', 'https://linkedin.com/'),
('hero_titulo', 'Maquinaria y transporte pesado de confianza'),
('hero_subtitulo', 'Catálogo curado, inspección técnica y acompañamiento comercial para cerrar operaciones seguras.'),
('hero_boton_catalogo', 'Ver catálogo'),
('hero_boton_whatsapp', 'WhatsApp comercial'),
('mapa_embed', ''),
('logo_ruta', ''),
('banner_hero_ruta', ''),
('meta_descripcion', 'Catálogo de mulas, grúas, cama bajas, modulares y maquinaria pesada. Cotización y negociación directa con asesores.');

-- URLs de imagen demo (Unsplash — presentación profesional)
SET @img1 = 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1200&q=80';
SET @img2 = 'https://images.unsplash.com/photo-1501700493788-fa1a4fc9fe62?w=1200&q=80';
SET @img3 = 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=1200&q=80';
SET @img4 = 'https://images.unsplash.com/photo-1519003722824-1948a4463882?w=1200&q=80';
SET @img5 = 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200&q=80';
SET @img6 = 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=1200&q=80';
SET @img7 = 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=1200&q=80';
SET @img8 = 'https://images.unsplash.com/photo-1504917595217-d002dc58514a?w=1200&q=80';
SET @img9 = 'https://images.unsplash.com/photo-1489515217757-5fd1be406fef?w=1200&q=80';
SET @img10 = 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1200&q=80';
SET @img11 = 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?w=1200&q=80';
SET @img12 = 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1200&q=80';
SET @img13 = 'https://images.unsplash.com/photo-1601584115197-26ecc0bba532?w=1200&q=80';
SET @img14 = 'https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=1200&q=80';
SET @img15 = 'https://images.unsplash.com/photo-1519003722824-1948a4463882?w=1200&q=80';
SET @img16 = 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=1200&q=80';
SET @img17 = 'https://images.unsplash.com/photo-1590644362807-349ba82cf68f?w=1200&q=80';
SET @img18 = 'https://images.unsplash.com/photo-1489515217757-5fd1be406fef?w=1200&q=80';
SET @img19 = 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=1200&q=80';
SET @img20 = 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200&q=80';
SET @img21 = 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?w=1200&q=80';
SET @img22 = 'https://images.unsplash.com/photo-1566576721346-7283560f876b?w=1200&q=80';

-- ============================================================
-- Productos demo — lote 1 (12 unidades)
-- categoria: 1 mulas, 2 gruas, 3 cama bajas, 4 modulares, 5 maquinaria, 6 especiales
-- marca ids según insert order 1-10
-- ============================================================
INSERT INTO productos (
  nombre, codigo_interno, categoria_id, marca_id, modelo, anio, estado_condicion,
  precio, mostrar_precio, ubicacion, disponibilidad, descripcion_corta, descripcion_completa,
  especificaciones, imagen_principal, destacado, orden_visualizacion, activo
) VALUES
(
  'Mula Volvo FH16 750 6x4',
  'MU-VOL-FH16-001',
  1, 1, 'FH16 750', 2019, 'semi_nuevo',
  185000.00, 1, 'Depósito Central — Miranda', 'disponible',
  'Tractor de alto torque para operaciones de largo recorrido y cargas exigentes.',
  'Unidad revisada en taller autorizado, documentación al día y listo para operación inmediata. Ideal para flotas que priorizan consumo controlado y confiabilidad en rutas mixtas.',
  'Motor: D16K750\nEjes: 6x4\nCabina: Globetrotter XL\nKilometraje referencial: 420.000 km\nEquipamiento: retarder, suspensión neumática trasera.',
  @img1, 1, 10, 1
),
(
  'Grúa todo terreno Grove GMK4100',
  'GR-GRO-4100-02',
  2, 4, 'GMK4100', 2017, 'usado',
  NULL, 0, 'Patio técnico — Valencia', 'en_negociacion',
  'Grúa móvil de gran capacidad para proyectos industriales y montajes especiales.',
  'Equipo operativo con historial de mantenimiento documentado. Inspección de estructura y mecanismos disponible para comprador serio. Se coordina visita con técnico.',
  'Capacidad nominal: 100 t\nPluma telescópica principal + jib\nChasis: 5 ejes\nMotor Mercedes OM502LA\nContrapesos incluidos.',
  @img2, 1, 20, 1
),
(
  'Cama baja Nooteboom OSDS-58-03V',
  'CB-NOO-5803-03',
  3, 5, 'OSDS-58-03V', 2020, 'nuevo',
  320000.00, 1, 'Stock importación — La Guaira', 'disponible',
  'Semirremolque de plataforma extensible para cargas sobredimensionadas.',
  'Configuración europea con ejes hidráulicos y rampas de acceso reforzadas. Perfecto para transformadores, turbinas y componentes de planta industrial.',
  'Carga útil estimada: 58 t\nEjes: 3 file + extensión\nLargo útil extendido: hasta 29 m\nSuspensión hidroneumática\nFrenos EBS.',
  @img3, 1, 30, 1
),
(
  'Modular Goldhofer STZ-P9',
  'MD-GOL-STZP9-04',
  4, 6, 'STZ-P9', 2018, 'semi_nuevo',
  NULL, 0, 'Yard logístico — Barquisimeto', 'disponible',
  'Plataforma modular multi-eje para transporte de proyectos especiales.',
  'Unidad versátil para maniobras controladas en espacios reducidos. Se entrega con documentación de ensayos y manual de operación.',
  'Módulos: 9 líneas de carga\nAltura de carga mínima\nDirección electro-hidráulica\nSuperficie antideslizante reforzada.',
  @img4, 0, 40, 1
),
(
  'Excavadora Caterpillar 336F L',
  'MP-CAT-336F-05',
  5, 7, '336F L', 2016, 'usado',
  210000.00, 1, 'Obra en cierre — Anzoátegui', 'reservado',
  'Excavadora de oruga con brazo largo, preparada para movimiento de tierra pesada.',
  'Máquina con horómetro verificable y kit de sellos recientes. Incluye cucharón estándar y línea auxiliar para martillo.',
  'Peso operativo: ~36.2 t\nMotor C9.3 ACERT\nPotencia bruta: 303 HP\nCucharón 1.9 m³\nCabina ROPS certificada.',
  @img5, 1, 50, 1
),
(
  'Mula Scania R500 8x4 con caja volco',
  'MU-SCA-R500-06',
  1, 10, 'R500', 2015, 'usado',
  95000.00, 1, 'Terminal de carga — Maracay', 'disponible',
  'Configuración minera / agregados con alta estabilidad lateral.',
  'Chasis reforzado, suspensión preparada para terrenos irregulares. Caja de acero de espesor industrial con mantenimiento reciente.',
  'Motor: DC13 500 HP\nTransmisión: Opticruise\n8x4 con doble tracción posterior\nCapacidad caja: 24 m³ aprox.',
  @img6, 0, 60, 1
),
(
  'Grúa Liebherr LTM 1090-4.2',
  'GR-LIE-1090-07',
  2, 3, 'LTM 1090-4.2', 2021, 'semi_nuevo',
  480000.00, 1, 'Base operativa — Caracas', 'proximamente',
  'Grúa telescópica de 90 t con chasis compacto de 4 ejes.',
  'Unidad de bajo kilometraje, controles actualizados y telemetría disponible. Entrega sujeta a liberación de proyecto corporativo.',
  'Capacidad: 90 t\nLargo pluma principal: 60 m\nChasis 4 ejes\nMotor Liebherr\nAsistente de carga LICCON3.',
  @img7, 1, 70, 1
),
(
  'Cama baja MAN TGX + semirremolque Faymonville',
  'CB-MAN-TGX-FAY-08',
  3, 9, 'TGX 33.580 + MultiMAX', 2022, 'nuevo',
  NULL, 0, 'Concesionario aliado — Lara', 'disponible',
  'Conjunto tractor + cama baja extensible para proyectos de energía.',
  'Paquete homologado para rutas nacionales. Asesoría incluida para permisos especiales y escolta.',
  'Tractor 6x4\nSemirremolque 4 ejes extensible\nRampas hidráulicas\nWinch auxiliar opcional (consultar).',
  @img8, 0, 80, 1
),
(
  'Mula Mercedes-Benz Actros 3363',
  'MU-MB-ACT3363-09',
  1, 2, 'Actros 3363', 2018, 'reacondicionado',
  128000.00, 1, 'Taller certificado — Carabobo', 'disponible',
  'Reacondicionamiento mayor con garantía de componentes críticos.',
  'Se reemplazó embrague, turbos revisados y sistema de frenos certificado. Ideal para operador que busca equilibrio precio / confiabilidad.',
  'Motor OM473 630 HP\nTransmisión Powershift\nCabina StreamSpace\nAire acondicionado dual zona.',
  @img9, 0, 90, 1
),
(
  'Komatsu PC490LC-11 — línea de demolición',
  'MP-KOM-PC490-10',
  5, 8, 'PC490LC-11', 2019, 'usado',
  275000.00, 1, 'Yard industrial — Zulia', 'vendido',
  'Excavadora de demolición con pluma reforzada y cabina elevada.',
  'Equipo vendido — se mantiene en catálogo como referencia de inventario rotativo. Consulte unidades equivalentes en llegada.',
  'Contrapeso reforzado\nCabina elevada\nProtecciones FOPS\nLíneas auxiliares dobles\nBrazo HD.',
  @img10, 0, 100, 1
),
(
  'Equipo especial: Doll + cama modular 12 ejes',
  'ES-DOLL-12AX-11',
  6, 6, 'THP/SL', 2017, 'usado',
  NULL, 0, 'Proyecto offshore — Oriente', 'en_negociacion',
  'Conjunto para transporte de piezas de planta y transformadores.',
  'Operación supervisada por ingeniería de ruta. Se vende como paquete completo con documentación de ensayos de carga.',
  '12 líneas modulares\nGóndola intermedia\nDirección sincronizada\nCapacidad según estudio de carga.',
  @img11, 1, 110, 1
),
(
  'Grúa Grove RT890E — rough terrain',
  'GR-GRO-RT890-12',
  2, 4, 'RT890E', 2014, 'usado',
  89000.00, 1, 'Patio sur — Táchira', 'disponible',
  'Grúa todoterreno para frentes de obra sin acceso pavimentado.',
  'Mantenimiento de transmisión y convertidor reciente. Ideal para montaje de estructuras metálicas y servicios petroleros.',
  'Capacidad: 90 US ton\nPluma principal 47 m\nMotor Cummins QSL9\n4x4 con bloqueos\nEstabilizadores H-style.',
  @img12, 0, 120, 1
);

-- Productos demo adicionales (10 unidades — texto consultivo y fichas simuladas)
INSERT INTO productos (
  nombre, codigo_interno, categoria_id, marca_id, modelo, anio, estado_condicion,
  precio, mostrar_precio, ubicacion, disponibilidad, descripcion_corta, descripcion_completa,
  especificaciones, imagen_principal, destacado, orden_visualizacion, activo
) VALUES
(
  'Volvo FH 540 4x2 Globetrotter XL — tractor carretera',
  'MU-VOL-FH540-013',
  1, 1, 'FH 540', 2020, 'semi_nuevo',
  142500.00, 1, 'Flota certificada — Los Teques', 'disponible',
  'Tractor 4x2 de alto confort para rutas nacionales y corredor minero, con consumo contenido y paquete de seguridad activa.',
  'Le ofrecemos una unidad seleccionada para operadores que priorizan ergonomía, telemática y costo total de propiedad. Puede solicitar informe de mantenimiento preventivo, lectura de ECU y prueba en ruta con nuestro asesor. Coordinamos documentación y, si lo requiere, visita mecánica en su base. El precio publicado es referencial: ajustamos condiciones según volumen de negocio y forma de pago.',
  'Motor Volvo D13K540 Euro VI (referencia)\nTransmisión I-Shift con modo economía\nEjes 4x2 — GCW homologado según placa\nCabina Globetrotter XL — literas\nEquipamiento: ACC, LDW, AEBS (según versión)\nNeumáticos 315/80 R22.5 — estado verificado en inspección',
  @img13, 1, 130, 1
),
(
  'Liebherr LTM 1055-3.2 — grúa todo terreno 55 t',
  'GR-LIE-1055-014',
  2, 3, 'LTM 1055-3.2', 2018, 'usado',
  NULL, 0, 'Yard grúas — Puerto Cabello', 'disponible',
  'Grúa compacta de tres ejes con excelente radio de giro para plantas industriales y montaje urbano controlado.',
  'Equipo orientado a contratistas que necesitan versatilidad entre obra y patio: buen compromiso entre capacidad y maniobrabilidad. Invitamos a una reunión consultiva para dimensionar su ventana de levantamiento, contrapesos y accesorios. Entregamos historial de horas de bomba, certificados de verificación de ganchos y recomendaciones de transporte hasta su sitio.',
  'Capacidad nominal: 55 t (según tabla de carga)\nPluma telescópica 5 tramos — longitudes según configuración\nChasis 6x6x6 — dirección trasera\nMotor Liebherr 6 cilindros turbo (referencia)\nContrapesos modulares — se validan con carga de prueba\nEstabilizadores H-style — nivelación automática (si aplica)',
  @img14, 1, 140, 1
),
(
  'Goldhofer THP/SL — plataforma modular 6+4 líneas',
  'MD-GOL-THPSL-015',
  4, 6, 'THP/SL', 2019, 'semi_nuevo',
  NULL, 0, 'Hub de proyectos — Guarenas', 'disponible',
  'Conjunto modular para cargas indivisibles de gran peso, con dirección sincronizada y baja altura de carga.',
  'Si su proyecto involucra transformadores, turbinas o piezas de planta, este tipo de solución reduce riesgos en curvas y rampas. Nuestro enfoque es consultivo: revisamos ruta, radios de giro, presiones de neumáticos y plan de izaje antes de cotizar. Puede agendar visita con ingeniería de apoyo para compatibilizar con su tractor de arrastre y permisos especiales.',
  'Configuración referencial: 6+4 líneas de carga\nSuperficie antideslizante y puntos de amarre certificados\nDirección electro-hidráulica en módulos\nAltura de carga mínima según estudio\nDocumentación: manual de operación y registro de inspecciones periódicas',
  @img15, 0, 150, 1
),
(
  'Nooteboom EURO-PX 3+1 — semirremolque semibaja extensible',
  'CB-NOO-EUROPX-016',
  3, 5, 'EURO-PX 3+1', 2021, 'nuevo',
  265000.00, 1, 'Stock europeo — La Guaira', 'proximamente',
  'Semibaja extensible con ejes alineados para cargas largas de energía e infraestructura, con frenado EBS.',
  'Unidad pensada para quienes transportan vigas, casco de aerogenerador o componentes de refinería. Le acompañamos en la etapa previa a la compra: revisión de homologaciones, compatibilidad con quinta rueda y estrategia de carga/descarga. El arribo y liberación aduanera pueden ajustar la fecha de entrega; mantenga contacto para agenda de inspección.',
  'Ejes: 3 file + 1 (referencia de configuración)\nExtensión hidráulica — longitud útil según hoja de ruta\nSuspensión neumática / elevación de eje (según versión)\nFrenos EBS — conector ISO 7638\nRampas o winch: consultar versión exacta en ficha al momento de visita',
  @img16, 1, 160, 1
),
(
  'Caterpillar 745C — camión articulado 41 t (ADT)',
  'MP-CAT-745C-017',
  5, 7, '745C', 2017, 'usado',
  198000.00, 1, 'Cantera certificada — Barinas', 'disponible',
  'Dúmper articulado para minería y grandes movimientos de tierra, con transmisión de torque elevado y frenos retardados.',
  'Le proponemos evaluar horómetro, muestra de aceites y desgaste de caja articulada antes de decidir. Es un equipo para operaciones intensivas: si su faena requiere subidas prolongadas o barro profundo, validamos neumáticos y relación de ejes con su supervisor de flota. Cotización sujeta a inspección técnica y disponibilidad de despacho.',
  'Peso operativo bruto referencial: 41 t (verificar según configuración)\nMotor Cat C18 ACERT — potencia según ficha de fábrica\nTransmisión automática con modos de tracción\nCaja basculante — volumen según especificación de carrocería\nCabina ROPS/FOPS — climatización y cámara (si equipada)',
  @img17, 0, 170, 1
),
(
  'Mercedes-Benz Arocs 4145 AK 8x8 — chasis alto para volquete',
  'MU-MB-AROCS-018',
  1, 2, 'Arocs 4145 AK', 2019, 'usado',
  NULL, 0, 'Zona minera — Bolívar', 'en_negociacion',
  'Chasis 8x8 preparado para aplicaciones severas: minería, ingeniería civil y transporte fuera de carretera.',
  'Activo para clientes que buscan tracción total y altura libre al suelo. Antes de formalizar, revisamos geometría de quinta rueda, compatibilidad con su caja o equipo montado y ciclo de vida remanente de transmisión. La negociación incluye asesoría logística para retiro seguro del patio.',
  'Motor OM471 u OM473 (según versión de cabina y mercado)\nEjes 8x8 con bloqueos y reductores\nDistancia entre ejes y altura de chasis: verificar en inspección\nGrupo electrónico: según año y paquete de equipamiento\nPeso en orden de marcha: sujeto a configuración final',
  @img18, 0, 180, 1
),
(
  'Grove TMS760E — grúa hidráulica sobre camión (boom truck)',
  'GR-GRO-TMS760-019',
  2, 4, 'TMS760E', 2016, 'usado',
  118000.00, 1, 'Taller aliado — Aragua', 'disponible',
  'Solución ágil para izajes urbanos y montaje de estructuras metálicas con despliegue rápido desde chasis comercial.',
  'Ideal si su empresa combina transporte liviano con servicios de montaje eléctrico o publicitario. Le ayudamos a dimensionar radios de trabajo, estabilizadores y límites de altura en su obra. Incluimos checklist de seguridad y recomendaciones de operador certificado. Puede solicitar video de funcionamiento y prueba de giro de pluma.',
  'Capacidad nominal según carta de carga del fabricante\nPluma principal telescópica — longitud máxima según configuración\nChasis comercial 6x4 (referencia)\nEstabilizadores — patas con placas antideslizantes\nCabina doble (si aplica) — consultar en visita',
  @img19, 0, 190, 1
),
(
  'Komatsu HM400-5 — dúmper articulado 40 t',
  'MP-KOM-HM400-020',
  5, 8, 'HM400-5', 2020, 'semi_nuevo',
  225000.00, 1, 'Yard maquinaria — Monagas', 'disponible',
  'Dúmper con control de tracción y frenos retardados para faenas de alto ritmo y pendientes prolongadas.',
  'Unidad con perfil de flota minera o grandes terraplenes. Ofrecemos sesión consultiva para comparar costo por tonelada-kilómetro frente a su flota actual. Verificamos centralina, histórico de alarmas y estado de articulación. Si necesita financiamiento o leasing, orientamos con documentación estándar para estudio de crédito.',
  'Capacidad de caja referencial: 40 t (material suelto)\nMotor Komatsu SAA6D125E-7 — cumplimiento emisiones según mercado\nTransmisión automática con convertidor\nSuspensión oscilante en articulación\nSistema de monitoreo KOMTRAX (si activo y disponible)',
  @img20, 1, 200, 1
),
(
  'Scania R 450 6x2 — tractor highline con quinta elevable',
  'MU-SCA-R450-021',
  1, 10, 'R 450', 2021, 'semi_nuevo',
  135000.00, 1, 'Corredor central — Caracas', 'disponible',
  'Tractor 6x2 para semirremolques de 3 ejes, con quinta elevable para optimizar desgaste de neumáticos en vacío.',
  'Pensado para transportistas que alternan carga completa y retornos ligeros. Le explicamos el modo de uso de la quinta elevable, impacto en consumo y mantenimiento de neumáticos del eje elevable. Coordinamos prueba en ruta y revisión de software de motor. Precio referencial; ajustamos según accesorios y garantía extendida.',
  'Motor DC13 450 HP (referencia)\nTransmisión Opticruise — modos Eco/Roll\nEjes 6x2 con quinta elevable\nCabina Highline — litera y espacio de trabajo\nEquipamiento de seguridad según versión de fábrica',
  @img21, 0, 210, 1
),
(
  'MAN TGX 26.470 6x2 — tractor para cisterna o silo',
  'MU-MAN-TGX26470-022',
  1, 9, 'TGX 26.470', 2018, 'usado',
  NULL, 0, 'Terminal de líquidos — Zulia', 'reservado',
  'Tractor 6x2 con par motor elevado para aplicaciones de cisterna, silo presurizado o baja velocidad crucero constante.',
  'Equipo en etapa de reserva: puede quedar en lista de espera o proponer alternativa equivalente. Si su operación es química o alimentaria, revisamos compatibilidad de instalaciones eléctricas y tomas de aire con su semirremolque. Acompañamos la negociación con checklist de entrega y acta de prueba en vacío/carga simulada.',
  'Motor D2676 LF52 — 470 CV (referencia)\nTransmisión TipMatic / automatizada (según versión)\nEjes 6x2 — suspensión neumática trasera\nDistancia entre ejes y altura quinta: verificar en inspección\nInstalaciones neumáticas y eléctricas para cisterna: según equipamiento',
  @img22, 0, 220, 1
);

-- Galería adicional (2 imágenes por algunos productos)
INSERT INTO producto_imagenes (producto_id, ruta, orden) VALUES
(1, 'https://images.unsplash.com/photo-1566576721346-7283560f876b?w=1200&q=80', 1),
(1, 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=1200&q=80', 2),
(2, 'https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=1200&q=80', 1),
(3, 'https://images.unsplash.com/photo-1601584115197-26ecc0bba532?w=1200&q=80', 1),
(5, 'https://images.unsplash.com/photo-1590644362807-349ba82cf68f?w=1200&q=80', 1),
(7, 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=1200&q=80', 1),
(13, 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=1200&q=80', 1),
(14, 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=1200&q=80', 1),
(15, 'https://images.unsplash.com/photo-1519003722824-1948a4463882?w=1200&q=80', 1),
(16, 'https://images.unsplash.com/photo-1601584115197-26ecc0bba532?w=1200&q=80', 1),
(20, 'https://images.unsplash.com/photo-1590644362807-349ba82cf68f?w=1200&q=80', 1);

-- Mensajes demo (bandeja)
INSERT INTO contactos_recibidos (nombre, email, telefono, asunto, mensaje, leido, ip_origen) VALUES
('Carlos Méndez', 'cmendez@empresa-demo.com', '+58 414-1112233', 'Cotización cama baja', 'Buen día, necesitamos cotización formal para transporte de un transformador de 85 toneladas.', 0, '127.0.0.1'),
('Industrias Delta', 'compras@delta-demo.com', '+58 424-9988776', 'Disponibilidad grúa 100t', '¿Todavía está disponible la Grove GMK4100? Podemos visitar esta semana.', 1, '127.0.0.1');
