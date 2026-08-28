CREATE TABLE `roles` (
  `id_rol` integer PRIMARY KEY AUTO_INCREMENT,
  `nombre_rol` varchar(30) UNIQUE NOT NULL COMMENT 'Administradora / Vendedora'
);

CREATE TABLE `usuarios` (
  `id_usuario` integer PRIMARY KEY AUTO_INCREMENT,
  `nombre_completo` varchar(100) NOT NULL,
  `correo` varchar(100) UNIQUE NOT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `id_rol` integer NOT NULL,
  `estado` varchar(15) NOT NULL DEFAULT 'activo' COMMENT 'activo / inactivo',
  `intentos_fallidos` integer NOT NULL DEFAULT 0,
  `bloqueado_hasta` datetime COMMENT 'bloqueo temporal tras 5 intentos fallidos - HU-0009',
  `fecha_creacion` datetime NOT NULL DEFAULT (now())
);

CREATE TABLE `tokens_recuperacion` (
  `id_token` integer PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` integer NOT NULL,
  `token` varchar(255) UNIQUE NOT NULL,
  `fecha_expiracion` datetime NOT NULL,
  `usado` boolean NOT NULL DEFAULT false,
  `fecha_creacion` datetime NOT NULL DEFAULT (now())
);

CREATE TABLE `categorias` (
  `id_categoria` integer PRIMARY KEY AUTO_INCREMENT,
  `nombre_categoria` varchar(60) UNIQUE NOT NULL,
  `descripcion` varchar(255)
);

CREATE TABLE `proveedores` (
  `id_proveedor` integer PRIMARY KEY AUTO_INCREMENT,
  `nombre_empresa` varchar(100) NOT NULL,
  `contacto` varchar(100),
  `telefono` varchar(20),
  `direccion` varchar(150)
);

CREATE TABLE `productos` (
  `id_producto` integer PRIMARY KEY AUTO_INCREMENT,
  `codigo` varchar(30) UNIQUE NOT NULL COMMENT 'código único - HU-0002 Esc.4',
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255),
  `id_categoria` integer NOT NULL,
  `id_proveedor` integer COMMENT 'proveedor principal, opcional',
  `precio_compra` decimal(10,2),
  `precio_venta` decimal(10,2) NOT NULL,
  `stock_actual` integer NOT NULL DEFAULT 0,
  `stock_minimo` integer NOT NULL DEFAULT 0 COMMENT 'RF10 - límite para alerta de stock mínimo',
  `estado` varchar(15) NOT NULL DEFAULT 'activo',
  `fecha_registro` datetime NOT NULL DEFAULT (now())
);

CREATE TABLE `ventas` (
  `id_venta` integer PRIMARY KEY AUTO_INCREMENT,
  `numero_recibo` varchar(20) UNIQUE COMMENT 'folio consecutivo para impresión/reimpresión de recibo - HU-0006 Esc.2/3',
  `fecha_hora` datetime NOT NULL DEFAULT (now()),
  `id_usuario` integer NOT NULL COMMENT 'vendedor que registra la venta',
  `metodo_pago` varchar(20) NOT NULL COMMENT 'efectivo / nequi / otro',
  `subtotal` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'confirmada' COMMENT 'confirmada / anulada',
  `id_cierre` integer COMMENT 'se asigna al cerrar caja'
);

CREATE TABLE `detalle_ventas` (
  `id_detalle` integer PRIMARY KEY AUTO_INCREMENT,
  `id_venta` integer NOT NULL,
  `id_producto` integer NOT NULL,
  `cantidad` integer NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
);

CREATE TABLE `evidencias_pago` (
  `id_evidencia` integer PRIMARY KEY AUTO_INCREMENT,
  `id_venta` integer UNIQUE NOT NULL,
  `ruta_archivo` varchar(255) NOT NULL,
  `formato` varchar(10) NOT NULL COMMENT 'debe ser imagen - HU-0013 Esc.3',
  `fecha_carga` datetime NOT NULL DEFAULT (now())
);

CREATE TABLE `gastos` (
  `id_gasto` integer PRIMARY KEY AUTO_INCREMENT,
  `tipo_gasto` varchar(30) NOT NULL COMMENT 'pedido_proveedor / gasto_interno',
  `descripcion` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `id_proveedor` integer,
  `id_usuario` integer NOT NULL,
  `fecha` datetime NOT NULL DEFAULT (now())
);

CREATE TABLE `movimientos_inventario` (
  `id_movimiento` integer PRIMARY KEY AUTO_INCREMENT,
  `id_producto` integer NOT NULL,
  `tipo_movimiento` varchar(10) NOT NULL COMMENT 'entrada / salida',
  `motivo` varchar(30) NOT NULL COMMENT 'venta / daño / vencimiento / ajuste / compra a proveedor',
  `cantidad` integer NOT NULL,
  `id_usuario` integer NOT NULL COMMENT 'quién realizó el ajuste',
  `id_venta` integer COMMENT 'solo cuando el motivo es venta',
  `id_gasto` integer COMMENT 'enlaza la entrada con el gasto/pedido a proveedor que la originó - HU-0010 Esc.1',
  `fecha_hora` datetime NOT NULL DEFAULT (now()),
  `observacion` varchar(255)
);

CREATE TABLE `cierres_caja` (
  `id_cierre` integer PRIMARY KEY AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `id_usuario` integer NOT NULL COMMENT 'solo administradora - RN',
  `monto_sistema` decimal(10,2) NOT NULL,
  `monto_fisico` decimal(10,2) NOT NULL,
  `diferencia` decimal(10,2) NOT NULL DEFAULT 0,
  `estado_cierre` varchar(15) NOT NULL COMMENT 'cuadrado / faltante / sobrante',
  `hora_apertura` datetime,
  `hora_cierre` datetime NOT NULL DEFAULT (now())
);

CREATE TABLE `reportes_ventas` (
  `id_reporte` integer PRIMARY KEY AUTO_INCREMENT,
  `id_cierre` integer UNIQUE NOT NULL,
  `fecha` date NOT NULL,
  `total_ventas` decimal(10,2) NOT NULL,
  `total_gastos` decimal(10,2) NOT NULL,
  `ganancia_neta` decimal(10,2) NOT NULL,
  `fecha_generacion` datetime NOT NULL DEFAULT (now())
);

ALTER TABLE `roles` COMMENT = 'Cataloga los roles del sistema (RF01, RF02, RF05, RN01)';

ALTER TABLE `usuarios` COMMENT = 'HU-0001, HU-0003, HU-0009, HU-0014 - Autenticación y gestión de usuarios. RN: al llegar un nuevo empleado se elimina/inactiva la cuenta anterior';

ALTER TABLE `tokens_recuperacion` COMMENT = 'HU-0001 (Escenario 4) - Recuperación de contraseña vía correo';

ALTER TABLE `categorias` COMMENT = 'HU-0002 (Escenario 5) - Categorización obligatoria del producto';

ALTER TABLE `proveedores` COMMENT = 'HU-0007 (Escenario 3 - filtro por empresa), HU-0010 (pedidos a mayoristas)';

ALTER TABLE `productos` COMMENT = 'RF04, RF06, RF09, RF10 / HU-0002, HU-0004, HU-0007, HU-0008, HU-0011';

ALTER TABLE `ventas` COMMENT = 'RF03, RF07 / HU-0005 - Registro de ventas con fecha, producto y cantidad';

ALTER TABLE `detalle_ventas` COMMENT = 'Detalle de productos y cantidades por venta - HU-0005';

ALTER TABLE `evidencias_pago` COMMENT = 'RF14, RF15 / HU-0013 - Evidencia obligatoria de pago Nequi';

ALTER TABLE `gastos` COMMENT = 'RF08 / HU-0010 - Salidas de dinero (pedidos a proveedores y gastos internos)';

ALTER TABLE `movimientos_inventario` COMMENT = 'RN de seguridad: historial inmutable de quién/cuándo/por qué se ajustó el stock. HU-0011, HU-0012, HU-0010';

ALTER TABLE `cierres_caja` COMMENT = 'RF12 / HU-0015 - Conciliación / cierre de caja diario';

ALTER TABLE `reportes_ventas` COMMENT = 'RF13 / HU-0006 - Reporte diario, solo generado por la administradora';

ALTER TABLE `usuarios` ADD FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

ALTER TABLE `tokens_recuperacion` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `productos` ADD FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);

ALTER TABLE `productos` ADD FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`);

ALTER TABLE `ventas` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `ventas` ADD FOREIGN KEY (`id_cierre`) REFERENCES `cierres_caja` (`id_cierre`);

ALTER TABLE `detalle_ventas` ADD FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);

ALTER TABLE `detalle_ventas` ADD FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

ALTER TABLE `evidencias_pago` ADD FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);

ALTER TABLE `movimientos_inventario` ADD FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

ALTER TABLE `movimientos_inventario` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `movimientos_inventario` ADD FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);

ALTER TABLE `movimientos_inventario` ADD FOREIGN KEY (`id_gasto`) REFERENCES `gastos` (`id_gasto`);

ALTER TABLE `gastos` ADD FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`);

ALTER TABLE `gastos` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `cierres_caja` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `cierres_caja` ADD FOREIGN KEY (`id_cierre`) REFERENCES `reportes_ventas` (`id_cierre`);

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES 
(1, 'Administradora'),
(2, 'Vendedora');

