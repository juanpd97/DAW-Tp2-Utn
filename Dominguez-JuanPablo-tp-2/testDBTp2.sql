INSERT IGNORE INTO clientes (cuit, condicionIva, razonSocial, alta, direccion, email) VALUES
('20345678901', '1', 'Juan Pérez Computación', '2023-01-01', 'Av. Siempre Viva 123, Buenos Aires', 'juan.perez@example.com'),
('30456789012', '2', 'Empresa de Desarrollo SRL', '2022-02-15', 'Belgrano 456, Córdoba', 'info@desarrollo.com'),
('27567890123', '3', 'María González', '2021-03-30', 'San Martín 789, Rosario', 'maria.gonzalez@gmail.com'),
('33678901234', '4', 'Fundación Educativa', '2020-04-12', 'Rivadavia 1100, Mendoza', 'contacto@fundacion.org'),
('24789012345', '5', 'Taller Mecánico Rodríguez', '2019-05-25', 'Mitre 222, Santa Fe', 'taller@rodriguez.com.ar'),
('29890123456', '7', 'Transporte Regional', '2018-06-07', 'Independencia 550, Tucumán', 'ventas@transporteregional.com'),
('23901234567', '1', 'Kiosco El Amigo', '2017-07-18', 'Entre Ríos 33, La Plata', 'kiosco@amigo.com'),
('32012345678', '2', 'Importadora Global SA', '2016-08-29', 'Corrientes 777, CABA', 'ventas@global.com.ar'),
('26123456789', '3', 'Carlos Martínez', '2015-09-10', 'Sarmiento 444, Neuquén', 'carlos.martinez@hotmail.com'),
('35234567890', '4', 'Centro Cultural', '2014-01-22', 'Brasil 666, Salta', 'info@centrocultural.org');

INSERT IGNORE INTO ventas (tipoComprobante, puntoVenta, numeroComprobante, cuitCliente, importe, fecha) VALUES
('FA', 1, '00000001', '20345678901', 15500.75, '2024-01-15'),
('FB', 2, '00000002', '30456789012', 7800.50, '2024-01-16'),
('NCA', 1, '00000003', '27567890123', 3200.25, '2024-01-17'),
('NDA', 3, '00000004', '33678901234', 12000.00, '2024-01-18'),
('NCB', 2, '00000005', '24789012345', 5600.60, '2024-01-19'),
('NDB', 1, '00000006', '29890123456', 9750.25, '2024-01-20'),
('FA-2', 2, '00000007', '23901234567', 22000.00, '2024-01-21'),
('FB-2', 3, '00000008', '32012345678', 6500.75, '2024-01-22'),
('NCA-2', 1, '00000009', '26123456789', 4800.50, '2024-01-23'),
('NDA-2', 2, '00000010', '35234567890', 18750.25, '2024-01-24');
