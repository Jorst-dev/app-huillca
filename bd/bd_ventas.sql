create database bd_venta_ds501;

use bd_venta_ds501;

create table tb_categoria (
	codigo_categoria char(5) not null primary key,
    categoria varchar(30) not null
    );

create table tb_presentacion (
	codigo_presentacion char(5) not null primary key,
    presentacion varchar(30) not null
    );

create table tb_producto (
	codigo_producto char(5) not null primary key,
    producto varchar(40) not null,
    costo float,
    ganancia float,
    stock int,
    producto_codigo_categoria char(5) not null,
    producto_codigo_presentacion char(5) not null,
    foreign key (producto_codigo_categoria) references tb_categoria (codigo_categoria),
    foreign key (producto_codigo_presentacion) references tb_presentacion (codigo_presentacion)
    );
    
create table tb_documento(
	codigo_documento char(5) not null primary key,
    nombre varchar(30) not null
);

create table tb_cliente (
	codigo_cliente char(5) not null primary key,
    nombre_cliente varchar(40) not null,
    apellido_cliente varchar(40) not null,
    correo varchar(40) not null,
    telefono varchar(40) not null,
    tipo_documento char(5) not null,
    nro_documento  varchar(40) not null,
    foreign key (tipo_documento) references tb_documento (codigo_documento)
);	
select * from tb_cliente;

-- Completar 5 registros
insert into tb_categoria values
('C0001', 'Abarrotes'),
('C0002', 'Lácteos'),
('C0003', 'Tecnología'),
('C0004', 'Bebidas'),
('C0005', 'Limpieza'),
('C0006', 'Higiene Personal'),
('C0007', 'Snacks'),
('C0008', 'Frutas y Verduras');

select * from tb_categoria;

-- Completar 5 registros
insert into tb_presentacion values
('P0001', 'Unidad'),
('P0002', 'Bolsa 1 kg'),
('P0003', 'Caja'),
('P0004', 'Paquete 6 unid.'),
('P0005', 'Botella 500 ml');


select * from tb_presentacion;

-- Completar 5 registros
insert into tb_producto values
('P0001', 'Aceite Vegetal', 8.5, 0.215, 350, 'C0001', 'P0001'),
('P0002', 'Tablet Android', 395.96, 0.196, 180, 'C0003', 'P0001'),
('P0003', 'Mantequilla', 9.30, 0.18, 180, 'C0002', 'P0001'),
('P0004', 'Laptop 15”', 1850.00, 0.20, 50, 'C0003', 'P0003'),
('P0005', 'Auriculares Inalámbricos', 85.40, 0.28, 200, 'C0003', 'P0004'),
('P0006', 'Refresco Cola 1L', 3.20, 0.30, 400, 'C0004', 'P0005'),
('P0007', 'Agua Mineral 600ml', 2.10, 0.25, 600, 'C0004', 'P0005'),
('P0008', 'Yogurt Natural', 4.50, 0.15, 300, 'C0002', 'P0005'),
('P0009', 'Detergente Líquido', 12.80, 0.22, 250, 'C0005', 'P0007'),
('P0010', 'Shampoo Anticaspa', 18.90, 0.25, 180, 'C0006', 'P0005'),
('P0011', 'Papas Fritas', 5.20, 0.18, 500, 'C0007', 'P0002'),
('P0012', 'Manzanas Royal', 7.80, 0.12, 400, 'C0008', 'P0002'),
('P0013', 'Café Molido', 15.60, 0.20, 200, 'C0001', 'P0008'),
('P0014', 'Teclado Mecánico', 45.30, 0.28, 150, 'C0003', 'P0001'),
('P0015', 'Jabón de Tocador', 3.20, 0.15, 600, 'C0006', 'P0001');
-- Completar 5 registros
insert into tb_categoria values
('C0001', 'Abarrotes'),
('C0002', 'Lácteos'),
('C0003', 'Tecnología'),
('C0004', 'Bebidas'),
('C0005', 'Limpieza'),
('C0006', 'Higiene Personal'),
('C0007', 'Snacks'),
('C0008', 'Frutas y Verduras');

select * from tb_categoria;

-- Completar 5 registros
insert into tb_presentacion values
('P0001', 'Unidad'),
('P0002', 'Bolsa 1 kg'),
('P0003', 'Caja'),
('P0004', 'Paquete 6 unid.'),
('P0005', 'Botella 500 ml'),
('P0006', 'Lata 350 ml'),
('P0007', 'Botella 1 Lt'),
('P0008', 'Paquete 500 gr');

select * from tb_presentacion;

-- Completar 5 registros
insert into tb_producto values
('P0001', 'Aceite Vegetal', 8.5, 0.215, 350, 'C0001', 'P0001'),
('P0002', 'Tablet Android', 395.96, 0.196, 180, 'C0003', 'P0001'),
('P0003', 'Mantequilla', 9.30, 0.18, 180, 'C0002', 'P0001'),
('P0004', 'Laptop 15”', 1850.00, 0.20, 50, 'C0003', 'P0003'),
('P0005', 'Auriculares Inalámbricos', 85.40, 0.28, 200, 'C0003', 'P0004'),
('P0006', 'Refresco Cola 1L', 3.20, 0.30, 400, 'C0004', 'P0005'),
('P0007', 'Agua Mineral 600ml', 2.10, 0.25, 600, 'C0004', 'P0005'),
('P0008', 'Yogurt Natural', 4.50, 0.15, 300, 'C0002', 'P0005'),
('P0009', 'Detergente Líquido', 12.80, 0.22, 250, 'C0005', 'P0007'),
('P0010', 'Shampoo Anticaspa', 18.90, 0.25, 180, 'C0006', 'P0005'),
('P0011', 'Papas Fritas', 5.20, 0.18, 500, 'C0007', 'P0002'),
('P0012', 'Manzanas Royal', 7.80, 0.12, 400, 'C0008', 'P0002'),
('P0013', 'Café Molido', 15.60, 0.20, 200, 'C0001', 'P0008'),
('P0014', 'Teclado Mecánico', 45.30, 0.28, 150, 'C0003', 'P0001'),
('P0015', 'Jabón de Tocador', 3.20, 0.15, 600, 'C0006', 'P0001');

INSERT INTO tb_documento VALUES
('D001', 'DNI'),
('D002', 'RUC'),
('D003', 'Pasaporte'),
('D004', 'Carnet de extranjería');

insert into tb_cliente values
('R0001', 'Carlos', 'Mendoza', 'carlos.mendoza@email.com', '972129016', 'D001', '73245482'),
('R0002', 'Ana', 'Gonzales', 'ana.gonzales@email.com', '965326595', 'D001', '74851236'),
('R0003', 'Roberto', 'Silva', 'roberto.silva@email.com', '986323021', 'D002', '20658974123'),
('R0004', 'Laura', 'Ramirez', 'laura.ramirez@email.com', '632514245', 'D004', '91234567'),
('R0005', 'Diego', 'Torres', 'diego.torres@email.com', '952012454', 'D003', '51367876'),
('R0006', 'Sofia', 'Castillo', 'sofia.castillo@email.com', '965347410', 'D003', '52347895'),
('R0007', 'Miguel', 'Rojas', 'miguel.rojas@email.com', '987654321', 'D001', '76543210');
select * from tb_producto;

INSERT INTO tb_documento VALUES
('D001', 'DNI'),
('D002', 'RUC'),
('D003', 'Pasaporte'),
('D004', 'Carnet de extranjería');
select * from tb_documento;


insert into tb_cliente values
('R0001', 'Carlos', 'Mendoza', 'carlos.mendoza@email.com', '972129016', 'D001', '73245482'),
('R0002', 'Ana', 'Gonzales', 'ana.gonzales@email.com', '965326595', 'D001', '74851236'),
('R0003', 'Roberto', 'Silva', 'roberto.silva@email.com', '986323021', 'D002', '20658974123'),
('R0004', 'Laura', 'Ramirez', 'laura.ramirez@email.com', '632514245', 'D004', '91234567'),
('R0005', 'Diego', 'Torres', 'diego.torres@email.com', '952012454', 'D003', '51367876'),
('R0006', 'Sofia', 'Castillo', 'sofia.castillo@email.com', '965347410', 'D003', '52347895');
select * from tb_cliente;
-- Stored Procedure

DROP PROCEDURE IF EXISTS sp_listar_producto;
DROP PROCEDURE IF EXISTS sp_listar_categoria;
DROP PROCEDURE IF EXISTS sp_buscar_por_codigo;
DROP PROCEDURE IF EXISTS sp_filtrar_por_nombre;
DROP PROCEDURE IF EXISTS sp_listar_clientes;
DROP PROCEDURE IF EXISTS sp_mostrar_cliente_por_codigo;
DROP PROCEDURE IF EXISTS sp_mostrar_por_codigo;


DELIMITER $$
CREATE PROCEDURE sp_listar_producto()
BEGIN
    SELECT 
        t1.codigo_producto,
        t1.producto,
        ROUND(t1.costo, 2) AS costo,
        ROUND(t1.ganancia * 100, 2) AS ganancia,
        ROUND(t1.costo + (t1.costo * t1.ganancia), 2) AS precio,
        t1.stock,
        t2.categoria,
        t3.presentacion
    FROM tb_producto t1
    INNER JOIN tb_categoria t2 
        ON t1.producto_codigo_categoria = t2.codigo_categoria
    INNER JOIN tb_presentacion t3 
        ON t1.producto_codigo_presentacion = t3.codigo_presentacion;
END$$
DELIMITER ;

-- Probar el primer procedimiento
CALL sp_listar_producto();
-- drop procedure sp_listar_producto;


delimiter $$
create procedure sp_listar_categoria()
begin
	select * from tb_categoria order by categoria desc;
end; $$

call sp_listar_categoria();
-- drop procedure sp_listar_categoria;




delimiter $$
create procedure sp_listar_clientes()
begin
	select 
		c.codigo_cliente,
		c.nombre_cliente,
		c.apellido_cliente,
		c.correo,
		c.telefono,
		d.nombre AS tipo_documento,
		c.nro_documento
	from tb_cliente c
	inner join tb_documento d
		on c.tipo_documento = d.codigo_documento;
end; $$

call sp_listar_clientes();



delimiter $$
create procedure sp_mostrar_producto_por_codigo(in cod_prod char(10))
begin
	select 	t1.codigo_producto,
			t1.producto, 
			t1.costo,
			round((t1.ganancia * 100),2) as 'ganancia',
			round(t1.costo / (1 - t1.ganancia),2) as 'precio', 
            t1.stock,
			t2.categoria,
            t3.presentacion
	from tb_producto t1 
    inner join tb_categoria t2 
    on (t1.producto_codigo_categoria = t2.codigo_categoria) 
    inner join tb_presentacion t3 
    on(t1.producto_codigo_presentacion = t3.codigo_presentacion)
    WHERE t1.codigo_producto = cod_prod; 
end; $$

call sp_mostrar_producto_por_codigo('P0001');


DELIMITER $$

CREATE PROCEDURE sp_mostrar_cliente_por_codigo(IN p_cod_cliente CHAR(5))
BEGIN
    SELECT 
        t1.codigo_cliente,
        t1.nombre_cliente,
        t1.apellido_cliente,
        t1.correo,
        t1.telefono,
        t1.tipo_documento,
        t1.nro_documento,
        t2.nombre as tipo_documento_nombre
    FROM tb_cliente t1 
    INNER JOIN tb_documento t2 
    ON (t1.tipo_documento = t2.codigo_documento)
    WHERE t1.codigo_cliente = p_cod_cliente; 
END$$

DELIMITER ;

CALL sp_mostrar_cliente_por_codigo('C0001');



DELIMITER $$

CREATE PROCEDURE sp_insertar_cliente(
    IN p_codigo_cliente CHAR(5),
    IN p_nombre_cliente VARCHAR(40),
    IN p_apellido_cliente VARCHAR(40),
    IN p_correo VARCHAR(40),
    IN p_telefono VARCHAR(40),
    IN p_tipo_documento CHAR(5),
    IN p_nro_documento VARCHAR(40)
)
BEGIN
    INSERT INTO tb_cliente (codigo_cliente, nombre_cliente, apellido_cliente, correo, telefono, tipo_documento, nro_documento)
    VALUES (p_codigo_cliente, p_nombre_cliente, p_apellido_cliente, p_correo, p_telefono, p_tipo_documento, p_nro_documento);
END$$

DELIMITER ;


DELIMITER $$

CREATE PROCEDURE sp_insertar_producto(
    IN p_codigo CHAR(5),
    IN p_producto VARCHAR(40),
    IN p_costo DECIMAL(10,2),
    IN p_ganancia DECIMAL(10,2),
    IN p_stock INT,
    IN p_categoria CHAR(5),
    IN p_presentacion CHAR(5)
)
BEGIN
    INSERT INTO tb_producto (
        codigo_producto, 
        producto, 
        costo, 
        ganancia, 
        stock, 
        producto_codigo_categoria,
        producto_codigo_presentacion
    )
    VALUES (
        p_codigo, 
        p_producto, 
        p_costo, 
        p_ganancia, 
        p_stock, 
        p_categoria, 
        p_presentacion
    );
END$$

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_insertar_producto;



/*
delimiter $$
create procedure sp_buscar_por_codigo(in cod_pro char(10))
begin
	select 	t1.codigo_producto,
			t1.producto, 
			t1.costo,
			round((t1.ganancia * 100),2) as 'ganancia',
			round(t1.costo / (1 - t1.ganancia),2) as 'precio', 
            t1.stock,
			t2.categoria,
            t3.presentacion
	from tb_producto t1 
    inner join tb_categoria t2 
    on (t1.producto_codigo_categoria = t2.codigo_categoria) 
    inner join tb_presentacion t3 
    on(t1.producto_codigo_presentacion = t3.codigo_presentacion)
    WHERE t1.codigo_producto = cod_pro; 
end; $$

call sp_buscar_por_codigo('P0001');




delimiter $$
create procedure sp_filtrar_por_nombre(in p_nombre varchar(40))
begin
	select 	t1.codigo_producto,
			t1.producto, 
			t1.costo,
			round((t1.ganancia * 100),2) as 'ganancia',
			round(t1.costo / (1 - t1.ganancia),2) as 'precio', 
            t1.stock,
			t2.categoria,
            t3.presentacion
	from tb_producto t1 
    inner join tb_categoria t2 
    on (t1.producto_codigo_categoria = t2.codigo_categoria) 
    inner join tb_presentacion t3 
    on(t1.producto_codigo_presentacion = t3.codigo_presentacion)
    where t1.producto like CONCAT(p_nombre, '%');
end; $$

-- drop procedure sp_filtrar_por_nombre;

call sp_filtrar_por_nombre('s');
*/



/*
-- Procedimiento para buscar cliente por código
DELIMITER $$
CREATE PROCEDURE sp_buscar_cliente_por_codigo(in cod_cli char(10))
BEGIN
    SELECT 
        c.codigo_cliente,
        c.nombre_cliente,
        c.apellido_cliente,
        c.correo,
        c.telefono,
        d.nombre AS tipo_documento,
        c.nro_documento
    FROM tb_cliente c INNER JOIN tb_documento d ON c.tipo_documento = d.codigo_documento WHERE c.codigo_cliente = cod_cli;
END$$
DELIMITER ;
CALL sp_buscar_cliente_por_codigo('R0004');
*/


/*
-- Procedimiento para filtrar clientes por nombre
DELIMITER $$
CREATE PROCEDURE sp_filtrar_cliente_por_nombre(in p_nombre varchar(40))
BEGIN
    SELECT 
        c.codigo_cliente,
        c.nombre_cliente,
        c.apellido_cliente,
        c.correo,
        c.telefono,
        d.nombre AS tipo_documento,
        c.nro_documento
    FROM tb_cliente c
    INNER JOIN tb_documento d
        ON c.tipo_documento = d.codigo_documento
    WHERE c.nombre_cliente LIKE CONCAT(p_nombre, '%')
       OR c.apellido_cliente LIKE CONCAT(p_nombre, '%');
END$$
DELIMITER ;

CALL sp_filtrar_cliente_por_nombre('Carlos');

-- Procedimiento para filtrar clientes por apellido
DELIMITER $$
CREATE PROCEDURE sp_filtrar_cliente_por_apellido(in p_apellido varchar(40))
BEGIN
    SELECT 
        c.codigo_cliente,
        c.nombre_cliente,
        c.apellido_cliente,
        c.correo,
        c.telefono,
        d.nombre AS tipo_documento,
        c.nro_documento
    FROM tb_cliente c
    INNER JOIN tb_documento d
        ON c.tipo_documento = d.codigo_documento
    WHERE c.apellido_cliente LIKE CONCAT(p_apellido, '%');
END$$
DELIMITER ;

CALL sp_filtrar_cliente_por_apellido('Men');

-- Procedimiento para buscar cliente por documento
DELIMITER $$
CREATE PROCEDURE sp_buscar_cliente_por_documento(in p_documento varchar(20))
BEGIN
    SELECT 
        c.codigo_cliente,
        c.nombre_cliente,
        c.apellido_cliente,
        c.correo,
        c.telefono,
        d.nombre AS tipo_documento,
        c.nro_documento
    FROM tb_cliente c
    INNER JOIN tb_documento d
        ON c.tipo_documento = d.codigo_documento
    WHERE c.nro_documento LIKE CONCAT(p_documento, '%');
END$$
DELIMITER ;

CALL sp_buscar_cliente_por_documento('73245482');
*/