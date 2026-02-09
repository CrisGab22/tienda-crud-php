USE tienda;

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Laptop HP 15"', 'Portatil con procesador Intel i5, 8GB RAM, 256GB SSD. Ideal para trabajo y estudio.', 599.99, 12),
('Teclado Mecanico RGB', 'Teclado mecanico con switches Cherry MX Red, retroiluminacion RGB.', 89.50, 25),
('Monitor LG 24" Full HD', 'Monitor IPS 24 pulgadas, 1920x1080, 75Hz. Conexiones HDMI y DisplayPort.', 159.00, 8),
('Auriculares Inalambricos', 'Auriculares Bluetooth con cancelacion de ruido y batería de 30 horas.', 79.99, 30),
('Webcam HD 1080p', 'Camara web Full HD para videollamadas y streaming. Microfono integrado.', 45.00, 15);
