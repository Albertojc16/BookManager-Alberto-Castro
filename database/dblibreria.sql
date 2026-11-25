-- BookManager
-- Ejecutar sobre la base de datos seleccionada.

CREATE TABLE IF NOT EXISTS tiendas (
    id_tienda INT AUTO_INCREMENT PRIMARY KEY,
    nombre_tienda VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS publicadores (
    id_pub INT AUTO_INCREMENT PRIMARY KEY,
    nombre_pub VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS titulos (
    id_titulo INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    id_pub INT NOT NULL,

    CONSTRAINT chk_titulos_precio CHECK (precio >= 0),
    CONSTRAINT fk_titulos_publicador
        FOREIGN KEY (id_pub) REFERENCES publicadores (id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;