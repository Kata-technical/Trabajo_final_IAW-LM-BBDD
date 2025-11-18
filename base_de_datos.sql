CREATE DATABASE tienda
    CHARACTER SET utf8
    COLLATE utf8_spanish_ci;

USE tienda;

CREATE TABLE usuarios (
    cod_usuario  numeric(64) NOT NULL,
    passwrd     varchar(255) NOT NULL,
    nombre      varchar(100) NOT NULL,
    apellidos   varchar(100) NOT NULL,
    email       varchar(100) NOT NULL,
    fecha_nac   date NOT NULL,
    telefono    numeric(9),
    direccion   varchar(100),
    ciudad      varchar(50),
    provincia   varchar(50),
    cp          numeric(5),

    CONSTRAINT pk_usuario PRIMARY KEY (email),
    CONSTRAINT ck_mayor_edad CHECK (fecha_nac <= '2007-05-01'),
    CONSTRAINT ck_telefono CHECK (telefono >= 600000000 AND telefono <= 699999999) -- solo españita
);

CREATE TABLE categorias (
    cod_categoria numeric(16) NOT NULL,
    nombre       varchar(100) NOT NULL,

    CONSTRAINT pk_categoria PRIMARY KEY (cod_categoria)
);

CREATE TABLE productos (
    cod_producto        numeric(16) NOT NULL,
    nombre              varchar(100) NOT NULL,
    precio              numeric(8, 2) NOT NULL,
    descripcion         varchar(255),
    imagen              varchar(255) NOT NULL,
    categoria           numeric(16) NOT NULL,
    email_propietario   varchar(100) NOT NULL,
    email_comprador     varchar(100),

    CONSTRAINT pk_producto PRIMARY KEY (cod_producto),
    CONSTRAINT fk_email_propietario FOREIGN KEY (email_propietario) REFERENCES usuarios (email) ON DELETE CASCADE,
    CONSTRAINT fk_categoria FOREIGN KEY (categoria) REFERENCES categorias (cod_categoria),
    CONSTRAINT ck_precio CHECK (precio > 0)
);

CREATE TABLE compras (
    cod_compra         numeric(16) NOT NULL,
    fecha_compra       date NOT NULL,
    email_comprador    varchar(100) NOT NULL,
    cod_producto       numeric(16) NOT NULL,

    CONSTRAINT pk_compra PRIMARY KEY (cod_compra),
    CONSTRAINT fk_email_comprador FOREIGN KEY (email_comprador) REFERENCES usuarios (email) ON DELETE CASCADE,
    CONSTRAINT fk_cod_producto FOREIGN KEY (cod_producto) REFERENCES productos (cod_producto) ON DELETE CASCADE
);

-- Insercion de datos en la tabla categorias

INSERT INTO categorias VALUES
('1', 'Motores y accesorios'),
('2', 'Moda y accesorios'),
('3', 'Electrodomésticos'),
('4', 'Moviles y telefonia'),
('5', 'Informatica y electronica'),
('6', 'Deporte y ocio'),
('7', 'TV, audio y fotografia'),
('8', 'Hogar y jardin'),
('9', 'Cine libros y musica'),
('10','Niños y bebes');