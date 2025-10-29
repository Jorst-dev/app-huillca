create database bd_ventas_ds501;

use bd_ventas_ds501;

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
('P0002', 'Smartphone 8GB', 395.96, 0.196, 180, 'C0003', 'P0001'),
('P0003', 'Mantequilla', 9.30, 0.18, 180, 'C0002', 'P0001'),
('P0004', 'Laptop 15”', 1850.00, 0.20, 50, 'C0003', 'P0003'),
('P0005', 'Auriculares Bluetooth', 85.40, 0.28, 200, 'C0003', 'P0004'),
('P0006', 'Refresco Cola 1L', 3.20, 0.30, 400, 'C0004', 'P0005'),
('P0007', 'Agua Mineral 600ml', 2.10, 0.25, 600, 'C0004', 'P0005');

INSERT INTO tb_documento VALUES
('D001', 'DNI'),
('D002', 'RUC'),
('D003', 'Pasaporte'),
('D004', 'Carnet de extranjería');

insert into tb_cliente values
('R0001', 'Fernando', 'Huaman', 'paoloh2806@gmail.com', '972129016', 'D001', '73245482'),
('R0002', 'John', 'McTavish', 'mcsoap21@gmail.com', '965326595', 'D001', '74851236'),
('R0003', 'Lionel', 'Messi', 'messilc@gmail.com', '986323021', 'D002', '20658974123'),
('R0004', 'Cristiano', 'Ronaldo', 'cr71000@gmail.com', '632514245', 'D004', '91234567'),
('R0005', 'Gerard', 'Gattuso', 'g500real@gmail.com', '952012454', 'D003', '51367876'),
('R0006', 'Maria', 'Salazar', 'mari321@gmail.com', '965347410', 'D003', '52347895');

-- Stored Procedure
DELIMITER ##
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
END; ##
DELIMITER ;

call sp_listar_producto();
-- drop procedure sp_listar_producto;

delimiter $$
create procedure sp_listar_categoria()
begin
	select * from tb_categoria order by categoria desc;
end; $$

call sp_listar_categoria();
-- drop procedure sp_listar_categoria;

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

drop procedure sp_filtrar_por_nombre;

call sp_filtrar_por_nombre('s');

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
create procedure sp_mostrar_por_codigo(in cod_prod char(10))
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

call sp_mostrar_por_codigo('P0001');

drop procedure sp_mostrar_por_codigo;