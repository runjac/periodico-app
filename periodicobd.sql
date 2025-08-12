/*
 Navicat Premium Data Transfer

 Source Server         : conexion
 Source Server Type    : MySQL
 Source Server Version : 100432 (10.4.32-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : periodicobd

 Target Server Type    : MySQL
 Target Server Version : 100432 (10.4.32-MariaDB)
 File Encoding         : 65001

 Date: 12/08/2025 15:41:53
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for controls
-- ----------------------------
DROP TABLE IF EXISTS `controls`;
CREATE TABLE `controls`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` date NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 14 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of controls
-- ----------------------------
INSERT INTO `controls` VALUES (12, '2025-06-24', '2025-06-24 19:22:17', '2025-06-24 19:22:17');
INSERT INTO `controls` VALUES (13, '2025-07-24', '2025-07-24 16:40:44', '2025-07-24 16:40:44');

-- ----------------------------
-- Table structure for credit_note
-- ----------------------------
DROP TABLE IF EXISTS `credit_note`;
CREATE TABLE `credit_note`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `serie` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `correlativo` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `id_receipt` int NULL DEFAULT NULL,
  `recibo_anterior` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `note_ibfk_1`(`id_receipt` ASC) USING BTREE,
  CONSTRAINT `note_ibfk_1` FOREIGN KEY (`id_receipt`) REFERENCES `receipts` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 29 CHARACTER SET = utf8 COLLATE = utf8_spanish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of credit_note
-- ----------------------------
INSERT INTO `credit_note` VALUES (28, 'FC01', '1', 302, 'F001-2');

-- ----------------------------
-- Table structure for cuotas
-- ----------------------------
DROP TABLE IF EXISTS `cuotas`;
CREATE TABLE `cuotas`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_receipt` bigint NULL DEFAULT NULL,
  `numero_cuota` varchar(11) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `fecha_vencimiento` date NULL DEFAULT NULL,
  `monto` decimal(10, 2) NULL DEFAULT NULL,
  `estado` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `fecha_pago` date NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 104 CHARACTER SET = utf8 COLLATE = utf8_spanish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cuotas
-- ----------------------------
INSERT INTO `cuotas` VALUES (21, 195, '1', '2025-08-09', 500.00, 'pendiente', NULL, '2025-08-07 23:30:26', '2025-08-07 23:30:26');
INSERT INTO `cuotas` VALUES (22, 195, '2', '2025-08-13', 1000.00, 'pendiente', NULL, '2025-08-07 23:30:26', '2025-08-07 23:30:26');
INSERT INTO `cuotas` VALUES (23, 196, '1', '2025-08-09', 500.00, 'pendiente', NULL, '2025-08-07 23:30:35', '2025-08-07 23:30:35');
INSERT INTO `cuotas` VALUES (24, 196, '2', '2025-08-13', 1000.00, 'pendiente', NULL, '2025-08-07 23:30:35', '2025-08-07 23:30:35');
INSERT INTO `cuotas` VALUES (26, 197, '2', '2025-08-13', 1000.00, 'pendiente', NULL, '2025-08-07 23:31:33', '2025-08-07 23:31:33');
INSERT INTO `cuotas` VALUES (28, 198, '2', '2025-08-13', 1000.00, 'pendiente', NULL, '2025-08-07 23:31:43', '2025-08-07 23:31:43');
INSERT INTO `cuotas` VALUES (30, 199, '2', '2025-08-13', 1000.00, 'pendiente', NULL, '2025-08-07 23:37:31', '2025-08-07 23:37:31');
INSERT INTO `cuotas` VALUES (32, 200, '2', '2025-08-13', 1000.00, 'pendiente', NULL, '2025-08-07 23:41:19', '2025-08-07 23:41:19');
INSERT INTO `cuotas` VALUES (34, 201, '2', '2025-08-13', 1000.00, 'pendiente', NULL, '2025-08-07 23:41:28', '2025-08-07 23:41:28');
INSERT INTO `cuotas` VALUES (38, 205, '2', '2025-08-16', 250.00, 'pendiente', NULL, '2025-08-07 23:55:38', '2025-08-07 23:55:38');
INSERT INTO `cuotas` VALUES (40, 206, '2', '2025-08-16', 250.00, 'pendiente', NULL, '2025-08-07 23:55:46', '2025-08-07 23:55:46');
INSERT INTO `cuotas` VALUES (42, 207, '2', '2025-08-16', 250.00, 'pendiente', NULL, '2025-08-07 23:55:55', '2025-08-07 23:55:55');
INSERT INTO `cuotas` VALUES (44, 208, '2', '2025-08-23', 250.00, 'pendiente', NULL, '2025-08-08 00:06:44', '2025-08-08 00:06:44');
INSERT INTO `cuotas` VALUES (46, 209, '2', '2025-08-23', 250.00, 'pendiente', NULL, '2025-08-08 00:06:52', '2025-08-08 00:06:52');
INSERT INTO `cuotas` VALUES (47, 210, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:27:04', '2025-08-08 00:27:04');
INSERT INTO `cuotas` VALUES (48, 210, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:27:04', '2025-08-08 00:27:04');
INSERT INTO `cuotas` VALUES (49, 211, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:27:14', '2025-08-08 00:27:14');
INSERT INTO `cuotas` VALUES (50, 211, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:27:14', '2025-08-08 00:27:14');
INSERT INTO `cuotas` VALUES (51, 212, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:27:22', '2025-08-08 00:27:22');
INSERT INTO `cuotas` VALUES (52, 212, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:27:22', '2025-08-08 00:27:22');
INSERT INTO `cuotas` VALUES (53, 213, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:30:42', '2025-08-08 00:30:42');
INSERT INTO `cuotas` VALUES (54, 213, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:30:42', '2025-08-08 00:30:42');
INSERT INTO `cuotas` VALUES (55, 214, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:31:17', '2025-08-08 00:31:17');
INSERT INTO `cuotas` VALUES (56, 214, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:31:17', '2025-08-08 00:31:17');
INSERT INTO `cuotas` VALUES (57, 215, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:31:25', '2025-08-08 00:31:25');
INSERT INTO `cuotas` VALUES (58, 215, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:31:25', '2025-08-08 00:31:25');
INSERT INTO `cuotas` VALUES (59, 216, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:32:00', '2025-08-08 00:32:00');
INSERT INTO `cuotas` VALUES (60, 216, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:32:00', '2025-08-08 00:32:00');
INSERT INTO `cuotas` VALUES (61, 217, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:33:59', '2025-08-08 00:33:59');
INSERT INTO `cuotas` VALUES (62, 217, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:33:59', '2025-08-08 00:33:59');
INSERT INTO `cuotas` VALUES (63, 218, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:34:07', '2025-08-08 00:34:07');
INSERT INTO `cuotas` VALUES (64, 218, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:34:07', '2025-08-08 00:34:07');
INSERT INTO `cuotas` VALUES (65, 219, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:36:31', '2025-08-08 00:36:31');
INSERT INTO `cuotas` VALUES (66, 219, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:36:31', '2025-08-08 00:36:31');
INSERT INTO `cuotas` VALUES (67, 220, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:36:39', '2025-08-08 00:36:39');
INSERT INTO `cuotas` VALUES (68, 220, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:36:39', '2025-08-08 00:36:39');
INSERT INTO `cuotas` VALUES (69, 221, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:52:01', '2025-08-08 00:52:01');
INSERT INTO `cuotas` VALUES (70, 221, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:52:01', '2025-08-08 00:52:01');
INSERT INTO `cuotas` VALUES (71, 222, '1', '2025-08-09', 75.00, 'pendiente', NULL, '2025-08-08 00:52:37', '2025-08-08 00:52:37');
INSERT INTO `cuotas` VALUES (72, 222, '2', '2025-08-16', 75.00, 'pendiente', NULL, '2025-08-08 00:52:37', '2025-08-08 00:52:37');
INSERT INTO `cuotas` VALUES (73, 223, '1', '2025-08-09', 250.00, 'pendiente', NULL, '2025-08-08 00:54:28', '2025-08-08 00:54:28');
INSERT INTO `cuotas` VALUES (74, 223, '2', '2025-08-23', 250.00, 'pendiente', NULL, '2025-08-08 00:54:28', '2025-08-08 00:54:28');
INSERT INTO `cuotas` VALUES (75, 224, '1', '2025-08-09', 250.00, 'pendiente', NULL, '2025-08-08 01:07:58', '2025-08-08 01:07:58');
INSERT INTO `cuotas` VALUES (76, 224, '2', '2025-08-23', 250.00, 'pendiente', NULL, '2025-08-08 01:07:58', '2025-08-08 01:07:58');
INSERT INTO `cuotas` VALUES (77, 225, '1', '2025-08-16', 250.00, 'pendiente', NULL, '2025-08-08 01:11:44', '2025-08-08 01:11:44');
INSERT INTO `cuotas` VALUES (78, 225, '2', '2025-08-23', 250.00, 'pendiente', NULL, '2025-08-08 01:11:44', '2025-08-08 01:11:44');
INSERT INTO `cuotas` VALUES (79, 228, '1', '2025-08-09', 100.00, 'pendiente', NULL, '2025-08-08 01:27:58', '2025-08-08 01:27:58');
INSERT INTO `cuotas` VALUES (80, 228, '2', '2025-08-16', 100.00, 'pendiente', NULL, '2025-08-08 01:27:58', '2025-08-08 01:27:58');
INSERT INTO `cuotas` VALUES (81, 228, '3', '2025-08-23', 100.00, 'pendiente', NULL, '2025-08-08 01:27:58', '2025-08-08 01:27:58');
INSERT INTO `cuotas` VALUES (82, 228, '4', '2025-08-30', 100.00, 'pendiente', NULL, '2025-08-08 01:27:58', '2025-08-08 01:27:58');
INSERT INTO `cuotas` VALUES (83, 228, '5', '2025-09-06', 100.00, 'pendiente', NULL, '2025-08-08 01:27:58', '2025-08-08 01:27:58');
INSERT INTO `cuotas` VALUES (84, 235, '1', '2025-08-09', 500.00, 'pendiente', NULL, '2025-08-08 01:42:18', '2025-08-08 01:42:18');
INSERT INTO `cuotas` VALUES (85, 236, '1', '2025-08-16', 500.00, 'pendiente', NULL, '2025-08-08 01:46:33', '2025-08-08 01:46:33');
INSERT INTO `cuotas` VALUES (86, 237, '1', '2025-08-16', 500.00, 'pendiente', NULL, '2025-08-08 01:48:49', '2025-08-08 01:48:49');
INSERT INTO `cuotas` VALUES (87, 239, '1', '2025-08-16', 500.00, 'pendiente', NULL, '2025-08-08 01:57:56', '2025-08-08 01:57:56');
INSERT INTO `cuotas` VALUES (88, 242, '1', '2025-08-09', 150.00, 'pagado', '2025-08-08', '2025-08-08 02:45:47', '2025-08-08 03:05:26');
INSERT INTO `cuotas` VALUES (89, 242, '2', '2025-08-15', 150.00, 'pendiente', NULL, '2025-08-08 02:45:47', '2025-08-08 02:45:47');
INSERT INTO `cuotas` VALUES (90, 249, '1', '2025-08-10', 500.00, 'pagado', '2025-08-11', '2025-08-09 02:00:58', '2025-08-11 08:17:21');
INSERT INTO `cuotas` VALUES (91, 250, '1', '2025-08-09', 50.00, 'pendiente', NULL, '2025-08-09 02:05:44', '2025-08-09 02:05:44');
INSERT INTO `cuotas` VALUES (92, 251, '1', '2025-08-10', 50.00, 'anulada', NULL, '2025-08-09 02:05:56', '2025-08-09 15:13:39');
INSERT INTO `cuotas` VALUES (93, 253, '1', '2025-08-09', 500.00, 'pendiente', NULL, '2025-08-09 02:19:01', '2025-08-09 02:19:01');
INSERT INTO `cuotas` VALUES (94, 254, '1', '2025-08-09', 500.00, 'pendiente', NULL, '2025-08-09 02:19:19', '2025-08-09 02:19:19');
INSERT INTO `cuotas` VALUES (95, 255, '1', '2025-08-09', 50.00, 'pendiente', NULL, '2025-08-09 02:31:03', '2025-08-09 02:31:03');
INSERT INTO `cuotas` VALUES (98, 272, '1', '2025-08-10', 250.00, 'anulada', NULL, '2025-08-09 14:06:05', '2025-08-09 15:12:36');
INSERT INTO `cuotas` VALUES (99, 272, '2', '2025-08-23', 250.00, 'anulada', NULL, '2025-08-09 14:06:05', '2025-08-09 15:12:36');
INSERT INTO `cuotas` VALUES (100, 278, '1', '2025-08-12', 500.00, 'pagado', '2025-08-11', '2025-08-10 23:53:19', '2025-08-11 08:21:36');
INSERT INTO `cuotas` VALUES (101, 281, '1', '2025-08-12', 500.00, 'pagado', '2025-08-11', '2025-08-11 09:10:55', '2025-08-11 09:11:14');
INSERT INTO `cuotas` VALUES (102, 296, '1', '2025-08-12', 250.00, 'pagado', '2025-08-11', '2025-08-11 15:09:02', '2025-08-11 15:10:56');
INSERT INTO `cuotas` VALUES (103, 296, '2', '2025-08-12', 250.00, 'pendiente', NULL, '2025-08-11 15:09:02', '2025-08-11 15:09:02');

-- ----------------------------
-- Table structure for customers
-- ----------------------------
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `phone` int NULL DEFAULT NULL,
  `dni` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `direccion` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `estado` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `condicion` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `departamento` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `provincia` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `distrito` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `tipodocumento` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 23 CHARACTER SET = utf8 COLLATE = utf8_spanish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of customers
-- ----------------------------
INSERT INTO `customers` VALUES (3, 'DAVID JEAN PIERRE ESPINOZA VASQUEZ', NULL, '76978743', '2025-06-07 01:12:47', '2025-06-07 01:12:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `customers` VALUES (12, 'VOCES SERVICIOS GENERALES DE COMUNICACIONES E.I.R.L.', NULL, '20606084391', '2025-06-17 09:16:27', '2025-06-17 09:16:27', 'JR. PEDRO DE URZUA NRO 410', 'ACTIVO', 'HABIDO', 'SAN MARTIN', 'SAN MARTIN', 'TARAPOTO', 6);
INSERT INTO `customers` VALUES (15, 'AGRICOLA Y SERVICIOS GENERALES COROCAS SOCIEDAD COMERCIAL DE RESPONSABILIDAD LIMITADA', NULL, '20604895988', '2025-08-07 23:19:17', '2025-08-07 23:19:17', 'CAL. SANCHEZ CERRO NRO 25 CPM MONTE LIMA ', 'ACTIVO', 'HABIDO', 'PIURA', 'SULLANA', 'IGNACIO ESCUDERO', 6);
INSERT INTO `customers` VALUES (16, 'EMP REG DE SERV PUBLICO DE ELECTRICIDAD', NULL, '20103795631', '2025-08-09 01:57:19', '2025-08-11 09:10:55', 'JR. SACHACHORRO NRO. SN URB. SAN ANTONIO DE CUMBAZA, SAN MARTIN - SAN MARTIN - SAN ANTONIO', 'ACTIVO', 'HABIDO', 'LORETO', 'MAYNAS', 'IQUITOS', 6);
INSERT INTO `customers` VALUES (17, 'RODAS HUAMAN OSIRIS ANTONIO', NULL, '10166181386', '2025-08-09 13:00:56', '2025-08-09 13:00:56', 'JR. BOLOGNESI NRO. 370, SAN MARTIN - RIOJA - NUEVA CAJAMARCA', 'ACTIVO', 'HABIDO', '', '', '', 6);
INSERT INTO `customers` VALUES (19, 'CARRASCO CESPEDES JHON ALEXANDER', NULL, '10487089406', '2025-08-09 13:15:14', '2025-08-09 13:15:14', 'CAL. PARAMONGA NRO. 521 SEC. 11, LAMBAYEQUE - CHICLAYO - LA VICTORIA', 'ACTIVO', 'HABIDO', '', '', '', 6);
INSERT INTO `customers` VALUES (20, 'JHON ALEXANDER CARRASCO CESPEDES', NULL, '48708940', '2025-08-11 14:11:26', '2025-08-11 14:11:26', '', '', '', '', '', '', 1);
INSERT INTO `customers` VALUES (21, 'CASTAÑEDA PAÑAHUA, JOSE LUIS  ', NULL, '48708941', '2025-08-11 14:15:39', '2025-08-11 14:15:39', 'CPM LOS JARDINES PRADERA OESTE MZ. C LT. 16, LAMBAYEQUE - CHICLAYO - CHICLAYO', '', '', 'LAMBAYEQUE', 'CHICLAYO', 'CHICLAYO', 1);
INSERT INTO `customers` VALUES (22, 'IPROJECT CONSULTING GROUP S.A.C.', NULL, '20609984911', '2025-08-11 15:09:02', '2025-08-11 15:09:02', 'AV. 24 DE JUNIO NRO. 30 OTR. POMALCA (PARQUE PRINCIPAL DE POMALCA), LAMBAYEQUE - CHICLAYO - POMALCA', 'ACTIVO', 'HABIDO', 'LAMBAYEQUE', 'CHICLAYO', 'POMALCA', 6);

-- ----------------------------
-- Table structure for electronic_sales
-- ----------------------------
DROP TABLE IF EXISTS `electronic_sales`;
CREATE TABLE `electronic_sales`  (
  `id` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `id_receipt` int NULL DEFAULT NULL,
  `detail` text CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL,
  `amount` int NULL DEFAULT NULL,
  `total_price` decimal(10, 2) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_spanish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of electronic_sales
-- ----------------------------

-- ----------------------------
-- Table structure for expenses
-- ----------------------------
DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `expense_type` enum('Productos','Otros gastos','Venta manual') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp,
  `motion` enum('Ingreso','Egreso') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `report` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 317 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of expenses
-- ----------------------------
INSERT INTO `expenses` VALUES (309, 'Productos', 'es para hacer las portadas', '2025-08-14', '2025-08-11 18:12:40', '2025-08-11 18:12:40', 'Egreso', NULL, 1);
INSERT INTO `expenses` VALUES (310, 'Productos', 'nuevo gasto actualizado', '2025-08-14', '2025-08-11 18:13:07', '2025-08-11 18:13:07', 'Egreso', NULL, 1);
INSERT INTO `expenses` VALUES (311, 'Venta manual', 'SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA', '2025-08-11', '2025-08-11 18:13:31', '2025-08-11 18:13:32', 'Ingreso', '20606084391-01-F001-1', 1);
INSERT INTO `expenses` VALUES (312, 'Venta manual', 'SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA', '2025-08-11', '2025-08-11 18:14:14', '2025-08-11 18:14:15', 'Ingreso', '20606084391-01-F001-2', 0);
INSERT INTO `expenses` VALUES (313, 'Venta manual', 'SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA', '2025-08-11', '2025-08-11 18:14:21', '2025-08-11 18:14:21', 'Ingreso', '20606084391-07-FC01-1', 0);
INSERT INTO `expenses` VALUES (314, 'Venta manual', 'SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA', '2025-08-12', '2025-08-12 10:11:31', '2025-08-12 10:11:40', 'Ingreso', '20606084391-03-B001-1', 1);
INSERT INTO `expenses` VALUES (315, 'Venta manual', 'SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA', '2025-08-12', '2025-08-12 10:26:45', '2025-08-12 10:26:45', 'Ingreso', '20606084391-01-F001-3', 1);
INSERT INTO `expenses` VALUES (316, 'Venta manual', 'SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA', '2025-08-12', '2025-08-12 10:45:43', '2025-08-12 10:45:53', 'Ingreso', '20606084391-01-F001-4', 1);

-- ----------------------------
-- Table structure for failed_jobs
-- ----------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `failed_jobs_uuid_unique`(`uuid` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of failed_jobs
-- ----------------------------

-- ----------------------------
-- Table structure for inputs
-- ----------------------------
DROP TABLE IF EXISTS `inputs`;
CREATE TABLE `inputs`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_product` int NULL DEFAULT NULL,
  `amount` int NULL DEFAULT NULL,
  `id_control` int NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stock` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 93 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of inputs
-- ----------------------------
INSERT INTO `inputs` VALUES (91, 19, 500, 12, '2025-06-24 19:22:17', '2025-06-24 19:22:17', 500);
INSERT INTO `inputs` VALUES (92, 19, 500, 13, '2025-07-24 16:40:44', '2025-07-24 16:40:44', 10000);

-- ----------------------------
-- Table structure for manual_sales
-- ----------------------------
DROP TABLE IF EXISTS `manual_sales`;
CREATE TABLE `manual_sales`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_receipt` int NULL DEFAULT NULL,
  `detail` text CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL,
  `amount` int NULL DEFAULT NULL,
  `total_price` decimal(10, 2) NULL DEFAULT NULL,
  `unit_price` decimal(10, 2) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `fk_manual_sales_receipt`(`id_receipt` ASC) USING BTREE,
  CONSTRAINT `fk_manual_sales_receipt` FOREIGN KEY (`id_receipt`) REFERENCES `receipts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 301 CHARACTER SET = utf8 COLLATE = utf8_spanish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of manual_sales
-- ----------------------------
INSERT INTO `manual_sales` VALUES (295, 300, 'Publicacion de Edicto matrimonial', 1, 200.00, 200.00);
INSERT INTO `manual_sales` VALUES (296, 301, 'almuerxo', 1, 200.00, 200.00);
INSERT INTO `manual_sales` VALUES (297, 302, 'almuerxo', 1, 200.00, 200.00);
INSERT INTO `manual_sales` VALUES (298, 303, 'Publicacion de Edicto matrimonial', 1, 300.00, 300.00);
INSERT INTO `manual_sales` VALUES (299, 304, 'Publicacion de Edicto matrimonial', 1, 500.00, 500.00);
INSERT INTO `manual_sales` VALUES (300, 305, 'Publicacion de Edicto matrimonial', 1, 500.00, 500.00);

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (1, '2014_10_12_000000_create_users_table', 1);
INSERT INTO `migrations` VALUES (2, '2014_10_12_100000_create_password_reset_tokens_table', 1);
INSERT INTO `migrations` VALUES (3, '2019_08_19_000000_create_failed_jobs_table', 1);
INSERT INTO `migrations` VALUES (4, '2019_12_14_000001_create_personal_access_tokens_table', 1);

-- ----------------------------
-- Table structure for password_reset_tokens
-- ----------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens`  (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of password_reset_tokens
-- ----------------------------

-- ----------------------------
-- Table structure for permissions
-- ----------------------------
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `rol` varchar(30) CHARACTER SET utf8 COLLATE utf8_spanish_ci NOT NULL,
  `modulo` varchar(50) CHARACTER SET utf8 COLLATE utf8_spanish_ci NOT NULL,
  `mostrar` tinyint(1) NULL DEFAULT 0,
  `eliminar` tinyint(1) NULL DEFAULT 0,
  `editar` tinyint(1) NULL DEFAULT 0,
  `registrar` tinyint(1) NULL DEFAULT 0,
  `reporte` tinyint(1) NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `rol`(`rol` ASC, `modulo` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 69 CHARACTER SET = utf8 COLLATE = utf8_spanish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of permissions
-- ----------------------------
INSERT INTO `permissions` VALUES (27, 'administrador', 'Usuarios', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (28, 'asistente', 'Usuarios', 1, 0, 1, 1, 1, NULL, '2025-07-01 12:21:49');
INSERT INTO `permissions` VALUES (29, 'invitado', 'Usuarios', 0, 0, 0, 0, 0, NULL, '2025-06-30 13:17:05');
INSERT INTO `permissions` VALUES (30, 'administrador', 'Clientes', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (31, 'asistente', 'Clientes', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (32, 'invitado', 'Clientes', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (33, 'administrador', 'Proveedor', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (34, 'asistente', 'Proveedor', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (35, 'invitado', 'Proveedor', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (36, 'administrador', 'Productos', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (37, 'asistente', 'Productos', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (38, 'invitado', 'Productos', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (39, 'administrador', 'Control de Insumos', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (40, 'asistente', 'Control de Insumos', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (41, 'invitado', 'Control de Insumos', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (42, 'administrador', 'Stock', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (43, 'asistente', 'Stock', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (44, 'invitado', 'Stock', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (45, 'administrador', 'Egresos Productos', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (46, 'asistente', 'Egresos Productos', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (47, 'invitado', 'Egresos Productos', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (48, 'administrador', 'Egresos Otros', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (49, 'asistente', 'Egresos Otros', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (50, 'invitado', 'Egresos Otros', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (51, 'administrador', 'Ingresos', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (52, 'asistente', 'Ingresos', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (53, 'invitado', 'Ingresos', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (54, 'administrador', 'Control Diario', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (55, 'asistente', 'Control Diario', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (56, 'invitado', 'Control Diario', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (57, 'administrador', 'Control General', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (58, 'asistente', 'Control General', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (59, 'invitado', 'Control General', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (60, 'administrador', 'Historial', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (61, 'asistente', 'Historial', 1, 1, 1, 1, 1, NULL, '2025-06-30 13:55:53');
INSERT INTO `permissions` VALUES (62, 'invitado', 'Historial', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (63, 'administrador', 'Perfil', 1, 1, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (64, 'asistente', 'Perfil', 1, 0, 1, 1, 1, NULL, NULL);
INSERT INTO `permissions` VALUES (65, 'invitado', 'Perfil', 1, 0, 0, 0, 0, NULL, NULL);
INSERT INTO `permissions` VALUES (66, 'asistente', 'Permisos', 1, 0, 1, 1, 0, '2025-06-24 20:19:53', '2025-06-24 20:19:53');
INSERT INTO `permissions` VALUES (67, 'invitado', 'Permisos', 0, 0, 0, 0, 0, '2025-06-30 13:17:05', '2025-06-30 13:17:05');
INSERT INTO `permissions` VALUES (68, 'administrador', 'Permisos', 1, 1, 1, 1, 1, '2025-07-03 12:07:57', '2025-07-03 12:07:57');

-- ----------------------------
-- Table structure for personal_access_tokens
-- ----------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `personal_access_tokens_token_unique`(`token` ASC) USING BTREE,
  INDEX `personal_access_tokens_tokenable_type_tokenable_id_index`(`tokenable_type` ASC, `tokenable_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of personal_access_tokens
-- ----------------------------

-- ----------------------------
-- Table structure for processes
-- ----------------------------
DROP TABLE IF EXISTS `processes`;
CREATE TABLE `processes`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `description` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `modulo` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `codigo_modulo` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `id_user` int NULL DEFAULT NULL,
  `user` varchar(255) CHARACTER SET utf8 COLLATE utf8_spanish_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 172 CHARACTER SET = utf8 COLLATE = utf8_spanish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of processes
-- ----------------------------
INSERT INTO `processes` VALUES (64, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-07-25 11:08:43', '2025-07-25 11:08:43');
INSERT INTO `processes` VALUES (65, 'Registro un producto', 'Productos', '35', 2, 'jac alexander', '2025-07-25 11:09:35', '2025-07-25 11:09:35');
INSERT INTO `processes` VALUES (66, 'Envío de factura', 'Ventas', '166', 2, 'jac alexander', '2025-07-25 11:11:20', '2025-07-25 11:11:20');
INSERT INTO `processes` VALUES (67, 'Anulo de recibo', 'Ventas', '166', 2, 'jac alexander', '2025-07-25 11:20:46', '2025-07-25 11:20:46');
INSERT INTO `processes` VALUES (68, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-07-25 17:12:27', '2025-07-25 17:12:27');
INSERT INTO `processes` VALUES (69, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-02 00:31:42', '2025-08-02 00:31:42');
INSERT INTO `processes` VALUES (70, 'Envío de factura', 'Ventas', '167', 2, 'jac alexander', '2025-08-02 01:38:44', '2025-08-02 01:38:44');
INSERT INTO `processes` VALUES (71, 'Envío de factura', 'Ventas', '168', 2, 'jac alexander', '2025-08-02 02:38:20', '2025-08-02 02:38:20');
INSERT INTO `processes` VALUES (72, 'Anulo de recibo', 'Ventas', '168', 2, 'jac alexander', '2025-08-02 03:01:34', '2025-08-02 03:01:34');
INSERT INTO `processes` VALUES (73, 'Envío de factura', 'Ventas', '169', 2, 'jac alexander', '2025-08-02 03:03:06', '2025-08-02 03:03:06');
INSERT INTO `processes` VALUES (74, 'Anulo de recibo', 'Ventas', '169', 2, 'jac alexander', '2025-08-02 03:28:49', '2025-08-02 03:28:49');
INSERT INTO `processes` VALUES (75, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-04 09:37:25', '2025-08-04 09:37:25');
INSERT INTO `processes` VALUES (76, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-04 18:52:22', '2025-08-04 18:52:22');
INSERT INTO `processes` VALUES (77, 'Envío de factura', 'Ventas', '170', 2, 'jac alexander', '2025-08-04 18:53:12', '2025-08-04 18:53:12');
INSERT INTO `processes` VALUES (78, 'Anulo de recibo', 'Ventas', '172', 2, 'jac alexander', '2025-08-04 18:58:35', '2025-08-04 18:58:35');
INSERT INTO `processes` VALUES (79, 'Envío de factura', 'Ventas', '173', 2, 'jac alexander', '2025-08-04 19:04:40', '2025-08-04 19:04:40');
INSERT INTO `processes` VALUES (80, 'Anulo de recibo', 'Ventas', '174', 2, 'jac alexander', '2025-08-04 19:04:48', '2025-08-04 19:04:48');
INSERT INTO `processes` VALUES (81, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-05 01:05:16', '2025-08-05 01:05:16');
INSERT INTO `processes` VALUES (82, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-05 12:05:54', '2025-08-05 12:05:54');
INSERT INTO `processes` VALUES (83, 'Registro un recibo de compra de Productos', 'Compras', '175', 2, 'jac alexander', '2025-08-05 12:07:22', '2025-08-05 12:07:22');
INSERT INTO `processes` VALUES (84, 'Registro una Compra', 'Otros Compras', '176', 2, 'jac alexander', '2025-08-05 12:21:52', '2025-08-05 12:21:52');
INSERT INTO `processes` VALUES (85, 'Actualizo un gasto', 'Otra Compra', '176', 2, 'jac alexander', '2025-08-05 12:28:37', '2025-08-05 12:28:37');
INSERT INTO `processes` VALUES (86, 'Actualizo un gasto', 'Otra Compra', '176', 2, 'jac alexander', '2025-08-05 12:28:43', '2025-08-05 12:28:43');
INSERT INTO `processes` VALUES (87, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-07 11:19:04', '2025-08-07 11:19:04');
INSERT INTO `processes` VALUES (88, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-07 18:21:22', '2025-08-07 18:21:22');
INSERT INTO `processes` VALUES (89, 'Envío de factura', 'Ventas', '179', 2, 'jac alexander', '2025-08-07 18:35:30', '2025-08-07 18:35:30');
INSERT INTO `processes` VALUES (90, 'Envío de factura', 'Ventas', '190', 2, 'jac alexander', '2025-08-07 19:25:07', '2025-08-07 19:25:07');
INSERT INTO `processes` VALUES (91, 'Envío de factura', 'Ventas', '200', 2, 'jac alexander', '2025-08-07 22:04:50', '2025-08-07 22:04:50');
INSERT INTO `processes` VALUES (92, 'Envío de factura', 'Ventas', '212', 2, 'jac alexander', '2025-08-07 23:45:31', '2025-08-07 23:45:31');
INSERT INTO `processes` VALUES (93, 'Envío de factura', 'Ventas', '230', 2, 'jac alexander', '2025-08-08 00:52:38', '2025-08-08 00:52:38');
INSERT INTO `processes` VALUES (94, 'Envío de factura', 'Ventas', '231', 2, 'jac alexander', '2025-08-08 00:54:28', '2025-08-08 00:54:28');
INSERT INTO `processes` VALUES (95, 'Envío de factura', 'Ventas', '232', 2, 'jac alexander', '2025-08-08 01:07:58', '2025-08-08 01:07:58');
INSERT INTO `processes` VALUES (96, 'Envío de factura', 'Ventas', '233', 2, 'jac alexander', '2025-08-08 01:11:45', '2025-08-08 01:11:45');
INSERT INTO `processes` VALUES (97, 'Envío de factura', 'Ventas', '234', 2, 'jac alexander', '2025-08-08 01:18:19', '2025-08-08 01:18:19');
INSERT INTO `processes` VALUES (98, 'Envío de factura', 'Ventas', '235', 2, 'jac alexander', '2025-08-08 01:25:51', '2025-08-08 01:25:51');
INSERT INTO `processes` VALUES (99, 'Envío de factura', 'Ventas', '236', 2, 'jac alexander', '2025-08-08 01:27:58', '2025-08-08 01:27:58');
INSERT INTO `processes` VALUES (100, 'Envío de factura', 'Ventas', '241', 2, 'jac alexander', '2025-08-08 01:38:52', '2025-08-08 01:38:52');
INSERT INTO `processes` VALUES (101, 'Envío de factura', 'Ventas', '242', 2, 'jac alexander', '2025-08-08 01:41:49', '2025-08-08 01:41:49');
INSERT INTO `processes` VALUES (102, 'Envío de factura', 'Ventas', '243', 2, 'jac alexander', '2025-08-08 01:42:19', '2025-08-08 01:42:19');
INSERT INTO `processes` VALUES (103, 'Envío de factura', 'Ventas', '244', 2, 'jac alexander', '2025-08-08 01:46:34', '2025-08-08 01:46:34');
INSERT INTO `processes` VALUES (104, 'Envío de factura', 'Ventas', '245', 2, 'jac alexander', '2025-08-08 01:48:50', '2025-08-08 01:48:50');
INSERT INTO `processes` VALUES (105, 'Envío de factura', 'Ventas', '246', 2, 'jac alexander', '2025-08-08 01:49:24', '2025-08-08 01:49:24');
INSERT INTO `processes` VALUES (106, 'Envío de factura', 'Ventas', '247', 2, 'jac alexander', '2025-08-08 01:57:57', '2025-08-08 01:57:57');
INSERT INTO `processes` VALUES (107, 'Envío de factura', 'Ventas', '248', 2, 'jac alexander', '2025-08-08 02:00:58', '2025-08-08 02:00:58');
INSERT INTO `processes` VALUES (108, 'Envío de factura', 'Ventas', '249', 2, 'jac alexander', '2025-08-08 02:02:42', '2025-08-08 02:02:42');
INSERT INTO `processes` VALUES (109, 'Envío de factura', 'Ventas', '250', 2, 'jac alexander', '2025-08-08 02:45:48', '2025-08-08 02:45:48');
INSERT INTO `processes` VALUES (110, 'Anulo de recibo', 'Ventas', '251', 2, 'jac alexander', '2025-08-08 03:05:52', '2025-08-08 03:05:52');
INSERT INTO `processes` VALUES (111, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-08 12:08:49', '2025-08-08 12:08:49');
INSERT INTO `processes` VALUES (112, 'Registro una Compra', 'Otros Compras', '252', 2, 'jac alexander', '2025-08-08 13:01:00', '2025-08-08 13:01:00');
INSERT INTO `processes` VALUES (113, 'Actualizo un gasto', 'Otra Compra', '252', 2, 'jac alexander', '2025-08-08 13:14:07', '2025-08-08 13:14:07');
INSERT INTO `processes` VALUES (114, 'Actualizo un gasto', 'Otra Compra', '252', 2, 'jac alexander', '2025-08-08 13:14:31', '2025-08-08 13:14:31');
INSERT INTO `processes` VALUES (115, 'Registro un recibo de compra de Productos', 'Compras', '253', 2, 'jac alexander', '2025-08-08 13:22:55', '2025-08-08 13:22:55');
INSERT INTO `processes` VALUES (116, 'Actualizo un gasto', 'Otra Compra', '252', 2, 'jac alexander', '2025-08-08 13:29:07', '2025-08-08 13:29:07');
INSERT INTO `processes` VALUES (117, 'Registro un recibo de compra de Productos', 'Compras', '254', 2, 'jac alexander', '2025-08-08 13:41:35', '2025-08-08 13:41:35');
INSERT INTO `processes` VALUES (118, 'Actualizo un recibo de compra de Productos', 'Compras', '253', 2, 'jac alexander', '2025-08-08 13:45:47', '2025-08-08 13:45:47');
INSERT INTO `processes` VALUES (119, 'Envío de factura', 'Ventas', '255', 2, 'jac alexander', '2025-08-08 23:43:45', '2025-08-08 23:43:45');
INSERT INTO `processes` VALUES (120, 'Envío de factura', 'Ventas', '256', 2, 'jac alexander', '2025-08-09 01:57:27', '2025-08-09 01:57:27');
INSERT INTO `processes` VALUES (121, 'Envío de factura', 'Ventas', '257', 2, 'jac alexander', '2025-08-09 02:00:59', '2025-08-09 02:00:59');
INSERT INTO `processes` VALUES (122, 'Envío de factura', 'Ventas', '259', 2, 'jac alexander', '2025-08-09 02:05:56', '2025-08-09 02:05:56');
INSERT INTO `processes` VALUES (123, 'Envío de factura', 'Ventas', '260', 2, 'jac alexander', '2025-08-09 02:12:45', '2025-08-09 02:12:45');
INSERT INTO `processes` VALUES (124, 'Envío de factura', 'Ventas', '264', 2, 'jac alexander', '2025-08-09 02:58:31', '2025-08-09 02:58:31');
INSERT INTO `processes` VALUES (125, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-09 09:23:03', '2025-08-09 09:23:03');
INSERT INTO `processes` VALUES (126, 'Envío de factura', 'Ventas', '273', 2, 'jac alexander', '2025-08-09 11:18:21', '2025-08-09 11:18:21');
INSERT INTO `processes` VALUES (127, 'Envío de factura', 'Ventas', '274', 2, 'jac alexander', '2025-08-09 13:00:57', '2025-08-09 13:00:57');
INSERT INTO `processes` VALUES (128, 'Envío de factura', 'Ventas', '275', 2, 'jac alexander', '2025-08-09 13:08:28', '2025-08-09 13:08:28');
INSERT INTO `processes` VALUES (129, 'Envío de factura', 'Ventas', '276', 2, 'jac alexander', '2025-08-09 13:12:00', '2025-08-09 13:12:00');
INSERT INTO `processes` VALUES (130, 'Envío de factura', 'Ventas', '277', 2, 'jac alexander', '2025-08-09 13:15:15', '2025-08-09 13:15:15');
INSERT INTO `processes` VALUES (131, 'Envío de factura', 'Ventas', '278', 2, 'jac alexander', '2025-08-09 13:19:44', '2025-08-09 13:19:44');
INSERT INTO `processes` VALUES (132, 'Envío de factura', 'Ventas', '281', 2, 'jac alexander', '2025-08-09 13:21:26', '2025-08-09 13:21:26');
INSERT INTO `processes` VALUES (133, 'Envío de factura', 'Ventas', '283', 2, 'jac alexander', '2025-08-09 14:06:06', '2025-08-09 14:06:06');
INSERT INTO `processes` VALUES (134, 'Anulo de recibo', 'Ventas', '284', 2, 'jac alexander', '2025-08-09 14:14:14', '2025-08-09 14:14:14');
INSERT INTO `processes` VALUES (135, 'Anulo de recibo', 'Ventas', '285', 2, 'jac alexander', '2025-08-09 15:13:19', '2025-08-09 15:13:19');
INSERT INTO `processes` VALUES (136, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-10 22:40:03', '2025-08-10 22:40:03');
INSERT INTO `processes` VALUES (137, 'Anulo de recibo', 'Ventas', '286', 2, 'jac alexander', '2025-08-10 22:48:42', '2025-08-10 22:48:42');
INSERT INTO `processes` VALUES (138, 'Anulo de recibo', 'Ventas', '287', 2, 'jac alexander', '2025-08-10 22:48:58', '2025-08-10 22:48:58');
INSERT INTO `processes` VALUES (139, 'Anulo de recibo', 'Ventas', '288', 2, 'jac alexander', '2025-08-10 23:12:04', '2025-08-10 23:12:04');
INSERT INTO `processes` VALUES (140, 'Envío de factura', 'Ventas', '289', 2, 'jac alexander', '2025-08-10 23:53:20', '2025-08-10 23:53:20');
INSERT INTO `processes` VALUES (141, 'Anulo de recibo', 'Ventas', '290', 2, 'jac alexander', '2025-08-10 23:53:53', '2025-08-10 23:53:53');
INSERT INTO `processes` VALUES (142, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-11 07:56:34', '2025-08-11 07:56:34');
INSERT INTO `processes` VALUES (143, 'Anulo de recibo', 'Ventas', '291', 2, 'jac alexander', '2025-08-11 08:42:35', '2025-08-11 08:42:35');
INSERT INTO `processes` VALUES (144, 'Envío de factura', 'Ventas', '292', 2, 'jac alexander', '2025-08-11 09:11:00', '2025-08-11 09:11:00');
INSERT INTO `processes` VALUES (145, 'Anulo de recibo', 'Ventas', '293', 2, 'jac alexander', '2025-08-11 09:11:23', '2025-08-11 09:11:23');
INSERT INTO `processes` VALUES (146, 'Envío de factura', 'Ventas', '295', 2, 'jac alexander', '2025-08-11 10:08:30', '2025-08-11 10:08:30');
INSERT INTO `processes` VALUES (147, 'Envío de factura', 'Ventas', '296', 2, 'jac alexander', '2025-08-11 10:10:20', '2025-08-11 10:10:20');
INSERT INTO `processes` VALUES (148, 'Envío de factura', 'Ventas', '297', 2, 'jac alexander', '2025-08-11 10:11:14', '2025-08-11 10:11:14');
INSERT INTO `processes` VALUES (149, 'Envío de factura', 'Ventas', '298', 2, 'jac alexander', '2025-08-11 10:14:40', '2025-08-11 10:14:40');
INSERT INTO `processes` VALUES (150, 'Envío de factura', 'Ventas', '299', 2, 'jac alexander', '2025-08-11 10:30:53', '2025-08-11 10:30:53');
INSERT INTO `processes` VALUES (151, 'Envío de factura', 'Ventas', '300', 2, 'jac alexander', '2025-08-11 10:36:03', '2025-08-11 10:36:03');
INSERT INTO `processes` VALUES (152, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-11 13:56:58', '2025-08-11 13:56:58');
INSERT INTO `processes` VALUES (153, 'Envío de factura', 'Ventas', '301', 2, 'jac alexander', '2025-08-11 14:11:27', '2025-08-11 14:11:27');
INSERT INTO `processes` VALUES (154, 'Envío de factura', 'Ventas', '302', 2, 'jac alexander', '2025-08-11 14:15:09', '2025-08-11 14:15:09');
INSERT INTO `processes` VALUES (155, 'Envío de factura', 'Ventas', '303', 2, 'jac alexander', '2025-08-11 14:15:39', '2025-08-11 14:15:39');
INSERT INTO `processes` VALUES (156, 'Registro un recibo de compra de Productos', 'Compras', '304', 2, 'jac alexander', '2025-08-11 14:25:47', '2025-08-11 14:25:47');
INSERT INTO `processes` VALUES (157, 'Registro un recibo de compra de Productos', 'Compras', '305', 2, 'jac alexander', '2025-08-11 14:36:27', '2025-08-11 14:36:27');
INSERT INTO `processes` VALUES (158, 'Actualizo un recibo de compra de Productos', 'Compras', '305', 2, 'jac alexander', '2025-08-11 14:36:52', '2025-08-11 14:36:52');
INSERT INTO `processes` VALUES (159, 'Registro una Compra', 'Otros Compras', '306', 2, 'jac alexander', '2025-08-11 14:40:37', '2025-08-11 14:40:37');
INSERT INTO `processes` VALUES (160, 'Actualizo un gasto', 'Otra Compra', '306', 2, 'jac alexander', '2025-08-11 14:40:56', '2025-08-11 14:40:56');
INSERT INTO `processes` VALUES (161, 'Envío de factura', 'Ventas', '307', 2, 'jac alexander', '2025-08-11 15:09:04', '2025-08-11 15:09:04');
INSERT INTO `processes` VALUES (162, 'Anulo de recibo', 'Ventas', '308', 2, 'jac alexander', '2025-08-11 15:11:22', '2025-08-11 15:11:22');
INSERT INTO `processes` VALUES (163, 'Registro un recibo de compra de Productos', 'Compras', '309', 2, 'jac alexander', '2025-08-11 18:12:40', '2025-08-11 18:12:40');
INSERT INTO `processes` VALUES (164, 'Registro un recibo de compra de Productos', 'Compras', '310', 2, 'jac alexander', '2025-08-11 18:13:07', '2025-08-11 18:13:07');
INSERT INTO `processes` VALUES (165, 'Envío de factura', 'Ventas', '311', 2, 'jac alexander', '2025-08-11 18:13:32', '2025-08-11 18:13:32');
INSERT INTO `processes` VALUES (166, 'Envío de factura', 'Ventas', '312', 2, 'jac alexander', '2025-08-11 18:14:15', '2025-08-11 18:14:15');
INSERT INTO `processes` VALUES (167, 'Anulo de recibo', 'Ventas', '313', 2, 'jac alexander', '2025-08-11 18:14:21', '2025-08-11 18:14:21');
INSERT INTO `processes` VALUES (168, 'Inicio de sesión', 'Auth', '2', 2, 'jac alexander', '2025-08-12 10:10:06', '2025-08-12 10:10:06');
INSERT INTO `processes` VALUES (169, 'Envío de factura', 'Ventas', '314', 2, 'jac alexander', '2025-08-12 10:11:40', '2025-08-12 10:11:40');
INSERT INTO `processes` VALUES (170, 'Envío de factura', 'Ventas', '315', 2, 'jac alexander', '2025-08-12 10:26:45', '2025-08-12 10:26:45');
INSERT INTO `processes` VALUES (171, 'Envío de factura', 'Ventas', '316', 2, 'jac alexander', '2025-08-12 10:45:53', '2025-08-12 10:45:53');

-- ----------------------------
-- Table structure for products
-- ----------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 36 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of products
-- ----------------------------
INSERT INTO `products` VALUES (19, 'papel periodico', NULL, 'nuevo gasto actualizado', '2025-06-24 19:03:39', '2025-06-24 19:03:39', 'prod-01');
INSERT INTO `products` VALUES (20, 'aceite', NULL, 'se compro comida', '2025-07-21 12:57:02', '2025-07-21 12:57:02', 'prod-02');
INSERT INTO `products` VALUES (25, 'administrador', NULL, 'hola', '2025-07-21 13:26:48', '2025-07-21 13:26:48', 'prod-03');
INSERT INTO `products` VALUES (26, 'tinta negra', NULL, 'nuevo gasto', '2025-07-22 13:33:49', '2025-07-22 13:33:49', 'prod-04');
INSERT INTO `products` VALUES (27, 'foco', NULL, NULL, '2025-07-24 16:35:46', '2025-07-24 16:35:46', 'prod-05');
INSERT INTO `products` VALUES (28, 'usb', NULL, NULL, '2025-07-24 16:37:26', '2025-07-24 16:37:26', 'prod-06');
INSERT INTO `products` VALUES (29, 'jac cespedes', NULL, NULL, '2025-07-24 16:56:59', '2025-07-24 16:56:59', 'prod-07');
INSERT INTO `products` VALUES (30, 'aceited', NULL, NULL, '2025-07-24 17:00:01', '2025-07-24 17:00:01', 'prod-08');
INSERT INTO `products` VALUES (31, 'Admin', NULL, NULL, '2025-07-24 17:02:44', '2025-07-24 17:02:44', 'prod-09');
INSERT INTO `products` VALUES (32, 'sz', NULL, NULL, '2025-07-24 17:04:47', '2025-07-24 17:04:47', 'prod-10');
INSERT INTO `products` VALUES (33, 'd', NULL, NULL, '2025-07-24 18:33:36', '2025-07-24 18:33:36', 'prod-11');
INSERT INTO `products` VALUES (34, 'uy', NULL, NULL, '2025-07-24 18:33:46', '2025-07-24 18:33:46', 'prod-12');
INSERT INTO `products` VALUES (35, 'tinta amarilla', NULL, NULL, '2025-07-25 11:09:35', '2025-07-25 11:09:35', 'prod-13');

-- ----------------------------
-- Table structure for purchased_others
-- ----------------------------
DROP TABLE IF EXISTS `purchased_others`;
CREATE TABLE `purchased_others`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_receipt` int NOT NULL,
  `detail` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `amount` decimal(10, 2) NOT NULL,
  `total_price` decimal(10, 2) NULL DEFAULT NULL,
  `price_unit` decimal(10, 2) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `receipt_id`(`id_receipt` ASC) USING BTREE,
  CONSTRAINT `purchased_others_ibfk_1` FOREIGN KEY (`id_receipt`) REFERENCES `receipts` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 61 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of purchased_others
-- ----------------------------

-- ----------------------------
-- Table structure for purchased_products
-- ----------------------------
DROP TABLE IF EXISTS `purchased_products`;
CREATE TABLE `purchased_products`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_receipt` int NOT NULL,
  `id_product` int NOT NULL,
  `quantity` int NOT NULL,
  `total_price` decimal(10, 2) NOT NULL,
  `stock` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `receipt_id`(`id_receipt` ASC) USING BTREE,
  CONSTRAINT `purchased_products_ibfk_1` FOREIGN KEY (`id_receipt`) REFERENCES `receipts` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 53 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of purchased_products
-- ----------------------------
INSERT INTO `purchased_products` VALUES (51, 298, 20, 1, 200.00, 127);
INSERT INTO `purchased_products` VALUES (52, 299, 26, 10, 20.00, 10);

-- ----------------------------
-- Table structure for receipts
-- ----------------------------
DROP TABLE IF EXISTS `receipts`;
CREATE TABLE `receipts`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_expense` int NOT NULL,
  `receipt_type` enum('Factura','Boleta','Sin recibo','Nota de credito') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `id_supplier` int NULL DEFAULT NULL,
  `payment_type` enum('Efectivo','Tarjeta','Yape','Plin','Otros') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `subtotal` decimal(10, 2) NULL DEFAULT NULL,
  `igv` decimal(10, 2) NULL DEFAULT NULL,
  `total` decimal(10, 2) NULL DEFAULT NULL,
  `id_customer` int NULL DEFAULT NULL,
  `serie` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `respuesta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `payment_mode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'contado',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `anulado` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `expense_id`(`id_expense` ASC) USING BTREE,
  CONSTRAINT `receipts_ibfk_1` FOREIGN KEY (`id_expense`) REFERENCES `expenses` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 306 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of receipts
-- ----------------------------
INSERT INTO `receipts` VALUES (298, 309, 'Factura', '556', 18, 'Efectivo', 200.00, 0.00, 200.00, NULL, NULL, NULL, 'contado', NULL, ' ');
INSERT INTO `receipts` VALUES (299, 310, 'Boleta', NULL, 17, 'Yape', 20.00, 0.00, 20.00, NULL, NULL, NULL, 'contado', NULL, ' ');
INSERT INTO `receipts` VALUES (300, 311, 'Factura', '1', NULL, 'Efectivo', NULL, NULL, 200.00, 19, 'F001', '{\"id\":\"F001-1\",\"code\":0,\"description\":\"La Factura numero F001-1, ha sido aceptada\",\"notes\":[],\"reference\":null}', 'contado', 'CAL. PARAMONGA NRO. 521 SEC. 11, LAMBAYEQUE - CHICLAYO - LA VICTORIA', ' ');
INSERT INTO `receipts` VALUES (301, 312, 'Factura', '2', NULL, 'Tarjeta', NULL, NULL, 200.00, 15, 'F001', '{\"id\":\"F001-2\",\"code\":0,\"description\":\"La Factura numero F001-2, ha sido aceptada\",\"notes\":[],\"reference\":null}', 'contado', 'CAL. SANCHEZ CERRO NRO 25 CPM MONTE LIMA ', 'Anulado');
INSERT INTO `receipts` VALUES (302, 313, 'Nota de credito', '1', NULL, 'Tarjeta', NULL, NULL, 200.00, 15, 'FC01', '{\"id\":\"FC01-1\",\"code\":0,\"description\":\"La Nota de Credito numero FC01-1, ha sido aceptada\",\"notes\":[],\"reference\":null}', 'contado', NULL, ' ');
INSERT INTO `receipts` VALUES (303, 314, 'Boleta', '1', NULL, 'Tarjeta', NULL, NULL, 300.00, 20, 'B001', '{\"id\":\"B001-1\",\"code\":0,\"description\":\"La Boleta numero B001-1, ha sido aceptada\",\"notes\":[],\"reference\":null}', 'contado', '', '');
INSERT INTO `receipts` VALUES (304, 315, 'Factura', '3', NULL, 'Efectivo', NULL, NULL, 500.00, 16, 'F001', '{\"id\":\"F001-3\",\"code\":0,\"description\":\"La Factura numero F001-3, ha sido aceptada\",\"notes\":[],\"reference\":null}', 'contado', 'JR. SACHACHORRO NRO. SN URB. SAN ANTONIO DE CUMBAZA, SAN MARTIN - SAN MARTIN - SAN ANTONIO', '');
INSERT INTO `receipts` VALUES (305, 316, 'Factura', '4', NULL, 'Tarjeta', NULL, NULL, 500.00, 19, 'F001', '{\"id\":\"F001-4\",\"code\":0,\"description\":\"La Factura numero F001-4, ha sido aceptada\",\"notes\":[],\"reference\":null}', 'contado', 'CAL. PARAMONGA NRO. 521 SEC. 11, LAMBAYEQUE - CHICLAYO - LA VICTORIA', '');

-- ----------------------------
-- Table structure for stocks
-- ----------------------------
DROP TABLE IF EXISTS `stocks`;
CREATE TABLE `stocks`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `stock` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `id_product` int NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 12 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of stocks
-- ----------------------------
INSERT INTO `stocks` VALUES (1, '2558', 1, NULL, '2025-06-24 19:02:58');
INSERT INTO `stocks` VALUES (2, '3914', 12, NULL, '2025-06-24 19:03:03');
INSERT INTO `stocks` VALUES (4, '0', 14, '2025-05-17 16:48:05', '2025-06-16 19:03:00');
INSERT INTO `stocks` VALUES (6, '0', 16, '2025-06-06 09:30:45', '2025-06-24 18:55:13');
INSERT INTO `stocks` VALUES (7, '0', 13, '2025-06-07 11:14:29', '2025-06-24 19:05:38');
INSERT INTO `stocks` VALUES (8, '11501', 19, '2025-06-24 19:21:55', '2025-08-08 13:45:47');
INSERT INTO `stocks` VALUES (9, '127', 20, '2025-08-08 13:41:35', '2025-08-11 18:12:40');
INSERT INTO `stocks` VALUES (10, '1', 25, '2025-08-11 14:36:27', '2025-08-11 14:36:52');
INSERT INTO `stocks` VALUES (11, '10', 26, '2025-08-11 18:13:07', '2025-08-11 18:13:07');

-- ----------------------------
-- Table structure for suppliers
-- ----------------------------
DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `ruc` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `razon_social` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `direccion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `condicion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `departamento` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `provincia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `distrito` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp,
  `updated_at` timestamp NULL DEFAULT current_timestamp ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ruc`(`ruc` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 20 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of suppliers
-- ----------------------------
INSERT INTO `suppliers` VALUES (2, '20103654905', 'JESUS SOCIEDAD MINERA RESP. LTDA', 'AV. SAENZ PENA NRO 1214 INT. 301', 'BAJA DE OFICIOs', 'NO HABIDO', 'LAMBAYEQUE', 'CHICLAYO', NULL, '2025-04-25 21:08:11', '2025-04-25 22:38:45');
INSERT INTO `suppliers` VALUES (7, '20609984911', 'IPROJECT CONSULTING GROUP S.A.C.', 'AV. 24 DE JUNIO NRO 30 OTR. POMALCA', 'ACTIVO', 'HABIDO', 'LAMBAYEQUE', 'CHICLAYO', 'POMALCA', '2025-05-16 22:41:37', '2025-05-16 22:41:37');
INSERT INTO `suppliers` VALUES (17, '48708940', 'JHON ALEXANDER CARRASCO CESPEDES', NULL, NULL, NULL, NULL, NULL, NULL, '2025-06-16 19:04:40', '2025-06-16 19:04:40');
INSERT INTO `suppliers` VALUES (18, '10487089406', 'CARRASCO CESPEDES JHON ALEXANDER', '', 'ACTIVO', 'HABIDO', '', '', '', '2025-08-08 13:22:55', '2025-08-08 13:22:55');
INSERT INTO `suppliers` VALUES (19, '48708942', 'OBREGON LLANO, OMAR ALI  ', 'FELIX TELLO MZ K LT 5 PS 3 URB HONOR Y LEALTAD, LIMA - LIMA - SANTIAGO DE SURCO', '', '', 'LIMA', 'LIMA', 'SANTIAGO DE SURCO', '2025-08-11 14:36:27', '2025-08-11 14:36:27');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rol` enum('administrador','asistente','invitado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'invitado',
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `users_email_unique`(`email` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (2, 'jac alexander', 'jac@gmail.com', NULL, '$2y$10$tIqVjt0cz80xgOOC5lCe6Oh5UmZ8FRF3lVkkmiaR7ard58vvZmBJy', NULL, NULL, '2025-07-21 13:18:07', 'administrador', '1750740849.jpg');
INSERT INTO `users` VALUES (5, 'David espinoza', 'haciendalacassia@gmail.com', NULL, '$2y$10$rrH6wZHRH89i.4RBX7RheOTI1hRWjvn59vrWXwiqfGRPAZ1gmTDma', NULL, '2025-04-25 00:21:28', '2025-04-25 00:56:39', 'asistente', '1745536888.jpg');
INSERT INTO `users` VALUES (6, 'Aaroncito', 'teckaby@outlook.com', NULL, '$2y$10$c7XP1IkIDYbeAwwnEJj63.nOV7igSXnjQwnmcckB/xxNOe7Eq8Y12', NULL, '2025-04-25 00:26:34', '2025-05-17 16:37:11', 'asistente', '1745537194.jpg');

SET FOREIGN_KEY_CHECKS = 1;
