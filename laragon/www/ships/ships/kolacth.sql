/*
Navicat MySQL Data Transfer

Source Server         : localconnection
Source Server Version : 80030
Source Host           : localhost:3306
Source Database       : kolacth

Target Server Type    : MYSQL
Target Server Version : 80030
File Encoding         : 65001

Date: 2026-02-08 18:58:45
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `about_settings`
-- ----------------------------
DROP TABLE IF EXISTS `about_settings`;
CREATE TABLE `about_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `story_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `story_text1` text COLLATE utf8mb4_general_ci,
  `story_text2` text COLLATE utf8mb4_general_ci,
  `vision_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `vision_text` text COLLATE utf8mb4_general_ci,
  `mission_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `mission_point1` text COLLATE utf8mb4_general_ci,
  `mission_point2` text COLLATE utf8mb4_general_ci,
  `mission_point3` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of about_settings
-- ----------------------------
INSERT INTO `about_settings` VALUES ('1', 'Our Story', 'At Kolacht, we envisioned something Pakistan had never seen before...', 'From romantic escapes to grand celebrations...', 'Our Vision', 'To establish Karachi as a global hub...', 'Our Mission', 'Luxury with ease...', 'Safe and family-friendly...', 'Customized packages...');

-- ----------------------------
-- Table structure for `bookings`
-- ----------------------------
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `yacht_id` int DEFAULT NULL,
  `package_id` int DEFAULT NULL,
  `chef_id` int DEFAULT NULL,
  `photographer_id` int DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `check_in` date DEFAULT NULL,
  `check_out` date DEFAULT NULL,
  `guests` int DEFAULT '1',
  `rooms` int DEFAULT '1',
  `service` varchar(100) DEFAULT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `driver` tinyint(1) DEFAULT '0',
  `gym` tinyint(1) DEFAULT '0',
  `breakfast` tinyint(1) DEFAULT '0',
  `booking_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Records of bookings
-- ----------------------------
INSERT INTO `bookings` VALUES ('1', '6', '1', '0', '0', 'Logan Stokes', 'vaqeqa@mailinator.com', '+1 (404) 636-1668', '1983-07-16', '2014-08-24', '33', '23', 'Photography', 'Ullam aperiam qui hi', '334.00', '10', '10', '10', '2026-02-07 16:27:49');
INSERT INTO `bookings` VALUES ('2', '6', '3', '0', '0', 'Eleanor Hoover', 'vuvaxyc@mailinator.com', '+1 (676) 406-1581', '1983-07-16', '2014-08-24', '33', '23', 'Photography', 'Ullam aperiam qui hi', '334.00', '10', '10', '0', '2026-02-07 16:29:09');
INSERT INTO `bookings` VALUES ('3', '5', '1', '0', '0', 'Cain Hodge', 'selon@mailinator.com', '+1 (106) 417-9057', '1977-11-03', '1982-07-13', '13', '51', 'Photography', 'Architecto labore es', '557.00', '10', '0', '10', '2026-02-07 16:30:37');
INSERT INTO `bookings` VALUES ('4', '5', '0', '0', '0', 'Rebecca Orr', 'kabyq@mailinator.com', '+1 (211) 952-4352', '1981-07-25', '2013-05-20', '14', '43', 'Photography', 'Amet illum et itaq', '557.00', '10', '0', '10', '2026-02-07 16:35:27');
INSERT INTO `bookings` VALUES ('5', '5', '0', '0', '0', 'Virginia Sullivan', 'xojon@mailinator.com', '+1 (372) 318-3192', '1990-09-21', '2009-02-23', '52', '100', 'Photography', 'Natus ducimus ducim', '557.00', '0', '10', '10', '2026-02-07 16:38:58');
INSERT INTO `bookings` VALUES ('6', '5', '1', '0', '0', 'Risa Head', 'bypizawak@mailinator.com', '+1 (169) 171-7841', '1982-06-05', '1983-09-15', '34', '44', 'Photography', 'Perspiciatis odio d', '557.00', '0', '10', '10', '2026-02-07 16:44:53');
INSERT INTO `bookings` VALUES ('7', '5', '3', '0', '0', 'Ariel Mack', 'judazi@mailinator.com', '+1 (879) 357-7094', '1982-06-05', '1983-09-15', '34', '44', 'Photography', 'Perspiciatis odio d', '557.00', '0', '10', '10', '2026-02-07 16:49:05');
INSERT INTO `bookings` VALUES ('8', '5', '1', '0', '0', 'Jana Brock', 'buciroj@mailinator.com', '+1 (875) 874-1943', '1996-05-24', '1973-09-03', '59', '49', 'Photography', 'Aut optio molestiae', '577.00', '0', '10', '10', '2026-02-07 23:07:37');
INSERT INTO `bookings` VALUES ('9', '5', '1', '0', '0', 'Kuame Morrow', 'hiwibifa@mailinator.com', '+1 (311) 676-6972', '2005-01-09', '1975-02-07', '67', '74', 'Photography', 'Sed maiores facere s', '567.00', '0', '10', '0', '2026-02-07 23:10:46');
INSERT INTO `bookings` VALUES ('10', '5', '0', '0', '0', 'Noah Small', 'hycakosefa@mailinator.com', '+1 (435) 193-9935', '2005-01-09', '1975-02-07', '67', '74', 'Photography', 'Sed maiores facere s', '567.00', '0', '10', '0', '2026-02-07 23:12:57');
INSERT INTO `bookings` VALUES ('11', '5', '1', '0', '0', 'Pascale Gates', 'hibefog@mailinator.com', '+1 (704) 764-8644', '1992-10-19', '1986-10-22', '23', '53', 'Photography', 'Incididunt sint volu', '567.00', '10', '0', '0', '2026-02-07 23:15:24');
INSERT INTO `bookings` VALUES ('12', '5', '1', '0', '0', 'Adele Mccarthy', 'lyxogydena@mailinator.com', '+1 (396) 492-3242', '1973-12-09', '2023-09-10', '61', '18', 'Photography', 'Sunt libero pariatur', '587.00', '10', '10', '10', '2026-02-07 23:28:23');
INSERT INTO `bookings` VALUES ('13', '5', '1', '3', '3', 'Deirdre Snyder', 'fybojehuz@mailinator.com', '+1 (356) 868-7232', '2005-07-04', '2017-01-01', '77', '25', 'Photography', 'Aspernatur autem sit', '567.00', '0', '0', '10', '2026-02-08 00:12:16');
INSERT INTO `bookings` VALUES ('14', '5', '1', '4', '3', 'Mechelle Reeves', 'vewybeno@mailinator.com', '+1 (401) 546-2186', '2025-05-25', '2014-07-16', '46', '32', 'Photography', 'Eveniet sunt enim q', '567.00', '0', '0', '10', '2026-02-08 00:15:31');
INSERT INTO `bookings` VALUES ('15', '5', '1', '3', '1', 'Jael Brown', 'fywusovaz@mailinator.com', '+1 (328) 601-1948', '1997-02-22', '1996-08-18', '41', '56', 'Photography', 'Molestiae eum ad fug', '567.00', '0', '0', '10', '2026-02-08 04:15:53');
INSERT INTO `bookings` VALUES ('16', '5', '2', '1', '3', 'Allen Ware', 'jodefu@mailinator.com', '+1 (785) 205-7783', '1993-06-03', '1977-05-04', '55', '89', 'Photography', 'Nulla amet ullamco ', '587.00', '10', '10', '10', '2026-02-08 08:33:18');
INSERT INTO `bookings` VALUES ('17', '5', '3', '3', '3', 'Kuame Robles', 'pykoc@mailinator.com', '+1 (138) 475-2773', '1988-02-14', '2010-02-21', '75', '30', 'Photography', 'Dolor sunt qui qui s', '577.00', '10', '10', '0', '2026-02-08 10:00:21');
INSERT INTO `bookings` VALUES ('18', '5', '0', '2', '1', 'Tasha Cochran', 'vohyze@mailinator.com', '+1 (887) 875-3609', '2007-11-25', '1984-03-17', '48', '7', 'Photography', 'Incididunt facere la', '567.00', '0', '0', '10', '2026-02-08 10:01:43');
INSERT INTO `bookings` VALUES ('19', '5', '2', '3', '3', 'Hadassah Rivera', 'dyqub@mailinator.com', '+1 (219) 688-4862', '1981-05-14', '1970-10-05', '53', '32', 'Photography', 'Qui ad ducimus tene', '567.00', '0', '0', '10', '2026-02-08 10:07:21');
INSERT INTO `bookings` VALUES ('20', '6', '3', '3', '3', 'Linus Hodges', 'pofubox@mailinator.com', '+1 (629) 846-8212', '1973-12-14', '2020-03-22', '88', '33', 'Photography', 'Inventore facilis ut', '354.00', '10', '0', '10', '2026-02-08 10:17:02');
INSERT INTO `bookings` VALUES ('21', '6', '2', '3', '2', 'Dorothy Puckett', 'rujobosaj@mailinator.com', '+1 (156) 272-1464', '2016-12-02', '1991-09-16', '94', '52', 'Photography', 'Et provident quaera', '344.00', '10', '0', '0', '2026-02-08 10:20:40');
INSERT INTO `bookings` VALUES ('22', '6', '0', '3', '1', 'Victoria Delgado', 'dusu@mailinator.com', '+1 (771) 162-3258', '1992-06-11', '1972-09-14', '26', '21', 'Photography', 'Fuga Soluta at even', '354.00', '10', '0', '10', '2026-02-08 10:30:28');
INSERT INTO `bookings` VALUES ('23', '6', '1', '3', '3', 'Erica Barber', 'piryqumi@mailinator.com', '+1 (726) 827-5086', '2016-12-14', '2010-05-28', '78', '1', 'Photography', 'Nam cumque quia in m', '344.00', '0', '0', '10', '2026-02-08 11:06:16');
INSERT INTO `bookings` VALUES ('24', '6', '1', '3', '3', 'Uma Wyatt', 'tizaxos@mailinator.com', '+1 (873) 587-5197', '1980-10-15', '2006-03-22', '35', '31', 'Photography', 'Dolorum dolore illo ', '354.00', '0', '10', '10', '2026-02-08 11:18:08');
INSERT INTO `bookings` VALUES ('25', '6', '1', '3', '3', 'Sierra Decker', 'zoxa@mailinator.com', '+1 (923) 855-6588', '1982-02-09', '2019-09-20', '71', '100', 'Photography', 'Dolores et voluptate', '344.00', '10', '0', '0', '2026-02-08 11:37:30');
INSERT INTO `bookings` VALUES ('26', '6', '1', '3', '3', 'Mollie Holman', 'qominuq@mailinator.com', '+1 (724) 936-6537', '2016-06-28', '1995-02-07', '37', '99', 'Photography', 'Illum nihil sed ali', '354.00', '10', '10', '0', '2026-02-08 11:40:58');
INSERT INTO `bookings` VALUES ('27', '6', '1', '3', '2', 'Brennan Harper', 'legegahid@mailinator.com', '+1 (623) 423-7297', '2018-11-06', '1997-04-05', '38', '71', 'Photography', 'Omnis eaque temporib', '354.00', '0', '10', '10', '2026-02-08 11:44:11');
INSERT INTO `bookings` VALUES ('28', '6', '1', '3', '3', 'Keegan Johnston', 'zecewosep@mailinator.com', '+1 (721) 903-4326', '2026-08-09', '1993-09-10', '96', '81', 'Photography', 'Consectetur ipsum r', '354.00', '10', '10', '0', '2026-02-08 12:59:19');
INSERT INTO `bookings` VALUES ('29', '5', '1', '3', '3', 'Justina Collins', 'zajat@mailinator.com', '+1 (851) 632-4423', '1990-07-06', '1997-09-10', '82', '98', 'Photography', 'Expedita repellendus', '577.00', '10', '0', '10', '2026-02-08 13:05:52');
INSERT INTO `bookings` VALUES ('30', '5', '1', '3', '3', 'Melyssa Sullivan', 'jaxi@mailinator.com', '+1 (588) 215-2085', '2020-11-24', '1987-04-26', '45', '75', 'Photography', 'Repudiandae ut odit ', '567.00', '0', '0', '10', '2026-02-08 13:10:39');
INSERT INTO `bookings` VALUES ('31', '5', '1', '3', '3', 'Karen Murray', 'vetybydaci@mailinator.com', '+1 (469) 184-6672', '2026-02-07', '2010-05-13', '88', '14', 'Photography', 'Incidunt maxime nih', '567.00', '10', '0', '0', '2026-02-08 13:31:55');
INSERT INTO `bookings` VALUES ('32', '5', '1', '3', '3', 'John Leon', 'pineqil@mailinator.com', '+1 (533) 273-4139', '2014-09-16', '1990-10-07', '4', '29', 'Photography', 'Ad quibusdam velit m', '567.00', '0', '10', '0', '2026-02-08 13:38:02');
INSERT INTO `bookings` VALUES ('33', '5', '1', '0', '3', 'Unity Ayers', 'nykex@mailinator.com', '+1 (914) 879-5567', '2014-03-06', '1993-05-10', '34', '76', 'Photography', 'Distinctio Deleniti', '567.00', '10', '0', '0', '2026-02-08 13:45:43');
INSERT INTO `bookings` VALUES ('34', '5', '0', '3', '3', 'Yvonne Blackburn', 'covejifo@mailinator.com', '+1 (439) 567-4685', '2012-07-24', '2006-04-24', '37', '82', 'Photography', 'Nostrum et amet sed', '587.00', '10', '10', '10', '2026-02-08 14:01:14');
INSERT INTO `bookings` VALUES ('35', '5', '1', '3', '3', 'Keegan Munoz', 'qigori@mailinator.com', '+1 (427) 389-6703', '2010-07-03', '2013-08-26', '82', '79', 'Photography', 'Voluptatibus in aut ', '567.00', '0', '0', '10', '2026-02-08 14:09:25');
INSERT INTO `bookings` VALUES ('36', '5', '1', '3', '3', 'Minerva Mueller', 'fezu@mailinator.com', '+1 (756) 354-8571', '1981-03-10', '1981-11-01', '24', '81', 'Photography', 'Qui iure magnam aut ', '567.00', '10', '0', '0', '2026-02-08 14:12:02');
INSERT INTO `bookings` VALUES ('37', '5', '1', '3', '1', 'Olga Burns', 'quvu@mailinator.com', '+1 (616) 795-7469', '1997-10-19', '1980-10-27', '18', '13', 'Photography', 'Quia molestiae ab qu', '567.00', '0', '0', '10', '2026-02-08 17:14:00');
INSERT INTO `bookings` VALUES ('38', '5', '1', '3', '2', 'Brady Emerson', 'hatum@mailinator.com', '+1 (628) 285-8371', '1985-05-10', '1976-07-23', '20', '99', 'Photography', 'Asperiores est veli', '567.00', '0', '0', '10', '2026-02-08 17:22:50');
INSERT INTO `bookings` VALUES ('39', '6', '2', '3', '3', 'Calvin Johnston', 'vucove@mailinator.com', '+1 (957) 795-4316', '2023-07-08', '1974-05-07', '62', '98', 'Photography', 'Repellendus Maxime ', '344.00', '0', '10', '0', '2026-02-08 17:25:36');
INSERT INTO `bookings` VALUES ('40', '6', '1', '3', '3', 'Maggie Flynn', 'qytom@mailinator.com', '+1 (978) 133-9323', '1970-02-03', '1999-03-28', '73', '62', 'Photography', 'Quibusdam aliquid ra', '344.00', '10', '0', '0', '2026-02-08 17:28:40');
INSERT INTO `bookings` VALUES ('41', '6', '1', '3', '3', 'Ingrid Gates', 'sese@mailinator.com', '+1 (882) 225-1855', '2025-12-19', '1989-10-15', '85', '92', 'Photography', 'Dolore veniam offic', '344.00', '0', '10', '0', '2026-02-08 17:30:33');
INSERT INTO `bookings` VALUES ('42', '5', '0', '0', '0', 'Nero Rojas', 'lyhohys@mailinator.com', '+1 (752) 948-9892', '2005-11-07', '2003-01-15', '32', '56', 'Photography', 'In molestiae similiq', '577.00', '0', '10', '10', '2026-02-08 17:44:05');
INSERT INTO `bookings` VALUES ('43', '5', '0', '0', '0', 'Wang Pierce', 'zulezifoh@mailinator.com', '+1 (345) 318-6723', '1970-02-05', '1980-12-18', '77', '14', 'Photography', 'Ex velit ut numquam ', '567.00', '10', '0', '0', '2026-02-08 18:08:46');
INSERT INTO `bookings` VALUES ('44', '5', '1', '3', '3', 'Aqib Faizan', 'Aqibfaizan@550gmail.com', '03153746447', '2026-02-06', '2026-02-09', '1', '1', 'Photography', 'gulfc183y', '577.00', '10', '10', '0', '2026-02-08 18:15:59');
INSERT INTO `bookings` VALUES ('45', '5', '1', '1', '3', 'Acton Barry', 'guxuden@mailinator.com', '+1 (871) 253-1507', '2011-08-13', '2020-07-18', '8', '100', 'Photography', 'Occaecat quia ut vit', '577.00', '10', '0', '10', '2026-02-08 18:32:42');

-- ----------------------------
-- Table structure for `booking_content`
-- ----------------------------
DROP TABLE IF EXISTS `booking_content`;
CREATE TABLE `booking_content` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `main_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `booking_link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of booking_content
-- ----------------------------
INSERT INTO `booking_content` VALUES ('1', 'NOW BOOK', 'Hassle-Free Luxury, Delivered Simply', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.', '1770317299_1_gallery-2.d10d5b59.jpg', '1770265462_2_gallery-10.9408d865.jpg', '#');

-- ----------------------------
-- Table structure for `chefs`
-- ----------------------------
DROP TABLE IF EXISTS `chefs`;
CREATE TABLE `chefs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `chef_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `chef_description` text COLLATE utf8mb4_general_ci NOT NULL,
  `chef_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of chefs
-- ----------------------------
INSERT INTO `chefs` VALUES ('1', 'Chaim Huffman', 'Deleniti et fuga De', '1770371005_chiefe-1.avif', '2026-02-06 14:43:25');
INSERT INTO `chefs` VALUES ('2', 'Charissa Boyer', 'Accusantium est culp', '1770371145_chiefe-2.avif', '2026-02-06 14:45:45');
INSERT INTO `chefs` VALUES ('3', 'Shafira Wood', 'Ipsam dolores et lab', '1770371168_chiefe-3.avif', '2026-02-06 14:46:08');
INSERT INTO `chefs` VALUES ('4', 'Jakeem Whitaker', 'Accusantium omnis re', '1770371181_chiefe-4.avif', '2026-02-06 14:46:21');

-- ----------------------------
-- Table structure for `contact_messages`
-- ----------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `status` enum('unread','read') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'unread',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of contact_messages
-- ----------------------------

-- ----------------------------
-- Table structure for `contact_settings`
-- ----------------------------
DROP TABLE IF EXISTS `contact_settings`;
CREATE TABLE `contact_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'support@kolacht.com',
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '+92 300 123 4567',
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `map_link` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of contact_settings
-- ----------------------------
INSERT INTO `contact_settings` VALUES ('1', 'support@kolacht.com', '+92 300 123 4567', 'Dock Office: Karachi Marina Club, Clifton, Karachi.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.4578160498!2d67.027419!3d24.815216!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33d9465795327%3A0x1994625b128527a2!2sSouth%20City%20Hospital!5e0!3m2!1sen!2s!4v1700000000000', 'get-touch-img.198cc024.jpg');

-- ----------------------------
-- Table structure for `copyrights`
-- ----------------------------
DROP TABLE IF EXISTS `copyrights`;
CREATE TABLE `copyrights` (
  `id` int NOT NULL AUTO_INCREMENT,
  `copyright_text` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of copyrights
-- ----------------------------
INSERT INTO `copyrights` VALUES ('1', 'Copyright © 2027 Kolacht. All Rights Reserved.');

-- ----------------------------
-- Table structure for `detailed_bookings`
-- ----------------------------
DROP TABLE IF EXISTS `detailed_bookings`;
CREATE TABLE `detailed_bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `yacht_id` int DEFAULT NULL,
  `event_id` int DEFAULT NULL,
  `chef_id` int DEFAULT NULL,
  `photo_id` int DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cnic` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `guests` int DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of detailed_bookings
-- ----------------------------

-- ----------------------------
-- Table structure for `faqs`
-- ----------------------------
DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `faq_category` varchar(100) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Records of faqs
-- ----------------------------
INSERT INTO `faqs` VALUES ('1', 'General Questions', 'what the payment question?', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here', '2026-02-06 00:03:59');
INSERT INTO `faqs` VALUES ('2', 'Booking & Packages', 'what is the popular packages?', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here', '2026-02-06 00:10:17');
INSERT INTO `faqs` VALUES ('3', 'Services & Add-ons', 'what the services provide?', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here', '2026-02-06 00:10:48');
INSERT INTO `faqs` VALUES ('4', 'Pick & Drop', 'what is the time of yacth?', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here', '2026-02-06 00:11:20');

-- ----------------------------
-- Table structure for `feature_items`
-- ----------------------------
DROP TABLE IF EXISTS `feature_items`;
CREATE TABLE `feature_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `feature_text` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of feature_items
-- ----------------------------
INSERT INTO `feature_items` VALUES ('1', 'Seamless Booking Process', 'about.php');
INSERT INTO `feature_items` VALUES ('2', 'Luxury Meets Comfort', 'about.php');
INSERT INTO `feature_items` VALUES ('3', 'Certified & Experienced Crew', 'about.php');
INSERT INTO `feature_items` VALUES ('5', 'Transparent Pricing', 'about.php');
INSERT INTO `feature_items` VALUES ('6', 'Customizable Packages', 'about.php');

-- ----------------------------
-- Table structure for `feature_main`
-- ----------------------------
DROP TABLE IF EXISTS `feature_main`;
CREATE TABLE `feature_main` (
  `id` int NOT NULL AUTO_INCREMENT,
  `main_title` text COLLATE utf8mb4_general_ci,
  `side_image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of feature_main
-- ----------------------------

-- ----------------------------
-- Table structure for `food_menu`
-- ----------------------------
DROP TABLE IF EXISTS `food_menu`;
CREATE TABLE `food_menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `item_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `item_price` decimal(10,2) NOT NULL,
  `item_category` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `item_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of food_menu
-- ----------------------------
INSERT INTO `food_menu` VALUES ('1', 'Bread Toast', '846.00', 'Bar B Q', '1770509388_food-1.1e733d71.jpg', '2026-02-08 05:09:48');
INSERT INTO `food_menu` VALUES ('2', 'Lysandra Nieves', '122.00', 'Veg', '1770509428_food-2.b259de00.jpg', '2026-02-08 05:10:28');
INSERT INTO `food_menu` VALUES ('3', 'Nola Carver', '565.00', 'Desserts', '1770517688_1770509428_food-2.b259de00.jpg', '2026-02-08 07:28:08');
INSERT INTO `food_menu` VALUES ('4', 'Leslie Phelps', '299.00', 'Non-Veg', '1770517709_1770509388_food-1.1e733d71.jpg', '2026-02-08 07:28:29');
INSERT INTO `food_menu` VALUES ('5', 'Maryam Sawyer', '426.00', 'Fast Food', '1770517750_1770517688_1770509428_food-2.b259de00.jpg', '2026-02-08 07:29:10');

-- ----------------------------
-- Table structure for `footer_links`
-- ----------------------------
DROP TABLE IF EXISTS `footer_links`;
CREATE TABLE `footer_links` (
  `id` int NOT NULL AUTO_INCREMENT,
  `section_title` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_text` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of footer_links
-- ----------------------------
INSERT INTO `footer_links` VALUES ('1', 'Column 1', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('2', 'Column 2', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('3', 'Column 1', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('4', 'Column 1', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('5', 'Column 1', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('6', 'Column 1', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('7', 'Column 2', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('8', 'Column 2', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('9', 'Column 2', 'lorem ipsum', '#');
INSERT INTO `footer_links` VALUES ('10', 'Column 2', 'lorem ipsum', '#');

-- ----------------------------
-- Table structure for `gallery`
-- ----------------------------
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of gallery
-- ----------------------------
INSERT INTO `gallery` VALUES ('1', '1770275945_1770265372_1_gallery-1.d9d0c86e.jpg', '2026-02-05 12:19:05');
INSERT INTO `gallery` VALUES ('2', '1770275962_1770265372_2_gallery-10.9408d865.jpg', '2026-02-05 12:19:22');
INSERT INTO `gallery` VALUES ('3', '1770275976_1770265400_1_gallery-1.d9d0c86e.jpg', '2026-02-05 12:19:36');
INSERT INTO `gallery` VALUES ('4', '1770275991_1770265400_2_gallery-10.9408d865.jpg', '2026-02-05 12:19:51');
INSERT INTO `gallery` VALUES ('5', '1770276014_1770265433_1_gallery-1.d9d0c86e.jpg', '2026-02-05 12:20:14');
INSERT INTO `gallery` VALUES ('6', '1770276028_1770265433_2_gallery-10.9408d865.jpg', '2026-02-05 12:20:28');
INSERT INTO `gallery` VALUES ('7', '1770276043_1770265449_1_gallery-1.d9d0c86e.jpg', '2026-02-05 12:20:43');
INSERT INTO `gallery` VALUES ('8', '1770276059_1770265462_1_gallery-1.d9d0c86e.jpg', '2026-02-05 12:20:59');
INSERT INTO `gallery` VALUES ('9', '1770276078_gallery-9.9581a50c.jpg', '2026-02-05 12:21:18');

-- ----------------------------
-- Table structure for `header_content`
-- ----------------------------
DROP TABLE IF EXISTS `header_content`;
CREATE TABLE `header_content` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `logo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paragraph` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of header_content
-- ----------------------------
INSERT INTO `header_content` VALUES ('1', null, 'Experience Karachi First Premium Luxury Cruise Booking', 'this is our website kolacth');
INSERT INTO `header_content` VALUES ('2', null, 'Experience Karachi\'s First Premium Luxury Cruise Booking', '');
INSERT INTO `header_content` VALUES ('3', null, 'Experience Karachi\'s First Premium Luxury Cruise Booking', '');
INSERT INTO `header_content` VALUES ('4', null, 'Experience Karachi\'s First\r\nPremium Luxury Cruise Booking', '');
INSERT INTO `header_content` VALUES ('5', null, 'Experience Karachi\'s First\r\nPremium Luxury Cruise Booking', 'Welcome to Pakistan\'s first-ever cruise marketplace/ (\"Pakistan\'s first cruise travel hub\")! We\'ve brought the world\'s best cruises together under one roof, making it easier than ever to plan your perfect voyage. No hassle, no confusion, just simple booking in a few clicks.\r\n\r\n');

-- ----------------------------
-- Table structure for `member`
-- ----------------------------
DROP TABLE IF EXISTS `member`;
CREATE TABLE `member` (
  `member_id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hash_key` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of member
-- ----------------------------
INSERT INTO `member` VALUES ('1', 'Amy Rush', 'jazod@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', '177019584969830b89b3abe');
INSERT INTO `member` VALUES ('2', 'Kalia Payne', 'cygygan@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', '177019594269830be68c3d1');
INSERT INTO `member` VALUES ('3', '', '', 'f88211aaf9af1996a3ef962889c6535c', '177019613669830ca849028');
INSERT INTO `member` VALUES ('4', 'Inga Simpson', 'napamof@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', '177019654569830e41d67d4');
INSERT INTO `member` VALUES ('5', 'Inga Simpson', 'Aqibfaizan@550gmail.com', '202cb962ac59075b964b07152d234b70', '177019670369830edfde895');
INSERT INTO `member` VALUES ('6', 'Theodore Duncan', 'tokipubazi@mailinator.com', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', '17701971356983108fb72e4');
INSERT INTO `member` VALUES ('7', 'Brett Gordon', 'Aqibfaizan@550gmail.com', 'a01610228fe998f515a72dd730294d87', '1770197165698310adc623a');
INSERT INTO `member` VALUES ('8', 'Baxter Huffman', 'Aqibfaizan@550gmail.com', 'bae175604f2b1309ea6a36453190b70e', '177020224969832489b7729');
INSERT INTO `member` VALUES ('9', 'Baxter Huffman', 'Aqibfaizan@550gmail.com', '12222', '17702024276983253be6e19');
INSERT INTO `member` VALUES ('10', 'Baxter Huffman', 'Aqibfaizan550@gmail.com', '12222', '17702024726983256879851');
INSERT INTO `member` VALUES ('11', 'Baxter Huffman', 'aqibfaizan550@gmsil.com', '2121', '1770202528698325a0ee5c3');
INSERT INTO `member` VALUES ('12', 'Aqib Faizan', 'YOUNUSKHAN@123.GMAILA.COM', 'QIKELKWBARNWQWmkdofijhrbhwbe', '17702383636983b19b83859');
INSERT INTO `member` VALUES ('13', 'Linda Ware', 'xudyxodus@mailinator.com', 'Pa$$w0rd!', '177047545069874fba156ff');

-- ----------------------------
-- Table structure for `packages`
-- ----------------------------
DROP TABLE IF EXISTS `packages`;
CREATE TABLE `packages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_general_ci,
  `price` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `category` enum('Personal','Corporate') COLLATE utf8mb4_general_ci DEFAULT 'Personal',
  `is_popular` tinyint(1) DEFAULT '0',
  `features` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of packages
-- ----------------------------
INSERT INTO `packages` VALUES ('1', 'Sunset Escape', 'For birthdays, anniversaries, family gatherings, or friends\' hangouts.', '310', 'Personal', '1', '1 Cruise Trip (3 Hours), Welcome Drinks, Photography Package (Basic)', '2026-02-05 22:08:16');
INSERT INTO `packages` VALUES ('2', 'island yacth', 'for your business, meeting and e.t.c', '500', 'Corporate', '0', ' 1 Cruise Trip (3 day), Welcome Drinks, Photography Package (standard), luxury yacht,  3 bedroom ', '2026-02-05 22:10:40');
INSERT INTO `packages` VALUES ('3', 'Family yacht', 'for your business, meeting, etc.', '790', 'Personal', '0', ' 1 Cruise Trip (3 days), Welcome Drinks, Photography Package (premier), luxury yacht, 3 bedroom\r\n\r\n', '2026-02-05 22:12:36');
INSERT INTO `packages` VALUES ('4', 'Private Yacth', 'For birthdays, anniversaries, family gatherings, or friends\' hangouts.', '1000', 'Corporate', '1', ' 1 Cruise Trip (3 days), Welcome Drinks, Photography Package (premier)', '2026-02-05 22:14:55');

-- ----------------------------
-- Table structure for `photographers`
-- ----------------------------
DROP TABLE IF EXISTS `photographers`;
CREATE TABLE `photographers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `p_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `p_desc` text COLLATE utf8mb4_general_ci NOT NULL,
  `p_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of photographers
-- ----------------------------
INSERT INTO `photographers` VALUES ('1', 'Jonas Wilkinson', 'Omnis assumenda nobi', '1770371947_photographer-1.avif');
INSERT INTO `photographers` VALUES ('2', 'Jena Cole', 'Vitae velit quia fug', '1770371968_photographer-2.avif');
INSERT INTO `photographers` VALUES ('3', 'Bruno Benjamin', 'Non deserunt invento', '1770371993_photographer-3.avif');
INSERT INTO `photographers` VALUES ('4', 'Nevada Kidd', 'Enim dolorem est vol', '1770372009_photographer-4.avif');

-- ----------------------------
-- Table structure for `process_steps`
-- ----------------------------
DROP TABLE IF EXISTS `process_steps`;
CREATE TABLE `process_steps` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `icon_class` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'fas fa-check',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of process_steps
-- ----------------------------
INSERT INTO `process_steps` VALUES ('1', 'Choose Your \r\nPackage', 'Flexible personal & corporate plans & Flexible Personals On Today.', 'fas fa-check');
INSERT INTO `process_steps` VALUES ('2', 'Pick Your Date &\r\nTime', 'Live availability with weather & tide info. Live availability', 'fas fa-check');
INSERT INTO `process_steps` VALUES ('3', 'Confirm & \r\nSail', 'Secure payments & instant \r\nconfirmation.', 'fas fa-check');

-- ----------------------------
-- Table structure for `social_icons`
-- ----------------------------
DROP TABLE IF EXISTS `social_icons`;
CREATE TABLE `social_icons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `icon_class` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of social_icons
-- ----------------------------
INSERT INTO `social_icons` VALUES ('1', 'fab fa-linkedin-in', 'http://ships.test/index.php');
INSERT INTO `social_icons` VALUES ('2', 'fab fa-instagram', 'https://dev.kolacht.com/');
INSERT INTO `social_icons` VALUES ('3', 'fab fa-youtube', 'http://ships.test/index.php');
INSERT INTO `social_icons` VALUES ('4', 'fab fa-facebook', 'https://dev.kolacht.com/');

-- ----------------------------
-- Table structure for `testimonials`
-- ----------------------------
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `profession` varchar(255) NOT NULL,
  `rating` int NOT NULL DEFAULT '5',
  `feedback` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Records of testimonials
-- ----------------------------
INSERT INTO `testimonials` VALUES ('1', 'Jonas Harris', 'Molestias repudianda', '4', '\r\n\"lorem ipsum is a brand which can be prvoide free textwhich you use anywhere\"', 'client-3.dbcc0a13.jpg', '2026-02-05 20:49:38');
INSERT INTO `testimonials` VALUES ('2', 'Luke Miles', 'Qui atque sint vero ', '3', '\r\n\"lorem ipsum is a brand which can be prvoide free textwhich you use anywhere\"', 'client-1.c60b6e42.jpg', '2026-02-05 20:56:00');
INSERT INTO `testimonials` VALUES ('3', 'MacKensie Frost', 'Voluptatem Ratione ', '1', '\r\n\"lorem ipsum is a brand which can be prvoide free textwhich you use anywhere\"', 'client-2.166eccfb.jpg', '2026-02-05 20:56:16');
INSERT INTO `testimonials` VALUES ('4', 'Wyatt Ball', 'Cupiditate harum qui', '3', '\r\n\"lorem ipsum is a brand which can be prvoide free textwhich you use anywhere\"', 'client-1.c60b6e42.jpg', '2026-02-05 20:57:00');
INSERT INTO `testimonials` VALUES ('5', 'Buckminster Manning', 'Exercitation optio ', '2', '\r\n\"lorem ipsum is a brand which can be prvoide free textwhich you use anywhere\"', 'client-3.dbcc0a13 (1).jpg', '2026-02-05 20:57:13');
INSERT INTO `testimonials` VALUES ('6', 'Linda Franco', 'businessman', '3', 'lorem ipsum is a brand which can be prvoide free textwhich you use anywhere', 'client-3.dbcc0a13.jpg', '2026-02-05 20:57:30');

-- ----------------------------
-- Table structure for `users`
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES ('1', '', 'Aqibfaizan@550gmail.com', 'aqib', '2026-02-08 15:04:39');
INSERT INTO `users` VALUES ('3', '', 'soge@mailinator.com', '123', '2026-02-08 15:08:09');
INSERT INTO `users` VALUES ('6', 'Regina Quinn', 'aqibfaizan550@gmsil.com', '123', '2026-02-08 15:09:50');
INSERT INTO `users` VALUES ('8', 'Shelley Norris', 'gisinejes@mailinator.com', 'Pa$$w0rd!', '2026-02-08 15:12:08');
INSERT INTO `users` VALUES ('9', 'Lila Wynn', 'vokys@mailinator.com', '$2y$10$2ooi9ixhSNO9QDy05n4l3e/X9OBTeKhhnEFxiiYrFnb3H2riqnBZi', '2026-02-08 15:16:32');

-- ----------------------------
-- Table structure for `yachts`
-- ----------------------------
DROP TABLE IF EXISTS `yachts`;
CREATE TABLE `yachts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fleet_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `booking_link` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of yachts
-- ----------------------------
INSERT INTO `yachts` VALUES ('4', 'weekend', 'Private fleet', 'Fugiat molestias sa', '1770261628_gallery-3.849c5c5e.jpg', 'Dolor exercitationem');
INSERT INTO `yachts` VALUES ('5', 'sunset', 'Family yachts', 'Voluptate iusto anim', '1770294177_1770265449_1_gallery-1.d9d0c86e.jpg', 'Consequat Magna dol');
INSERT INTO `yachts` VALUES ('6', 'full-day', 'full day yachts', 'Voluptate iusto anim', '1770294202_1770265449_1_gallery-1.d9d0c86e.jpg', 'Consequat Magna dol');
INSERT INTO `yachts` VALUES ('7', 'sunset', 'Island yachts', 'Voluptate iusto anim', '1770294207_1770265449_1_gallery-1.d9d0c86e.jpg', 'Consequat Magna dol');
INSERT INTO `yachts` VALUES ('8', 'sunset', 'Luxury Fleet', 'Voluptate iusto anim', '1770294222_1770265449_1_gallery-1.d9d0c86e.jpg', 'Consequat Magna dol');

-- ----------------------------
-- Table structure for `yacht_card`
-- ----------------------------
DROP TABLE IF EXISTS `yacht_card`;
CREATE TABLE `yacht_card` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `yacht_type` varchar(100) DEFAULT 'Eco Friendly',
  `duration` varchar(50) DEFAULT '1 Hour',
  `capacity` varchar(50) DEFAULT '1-2 People',
  `rating` int DEFAULT '5',
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `crew_services` varchar(255) DEFAULT 'With Captain Only',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Records of yacht_card
-- ----------------------------
INSERT INTO `yacht_card` VALUES ('5', 'Island yachts', 'Gluten Free', '2 day', '5-10 People', '4', '557.00', '1770265400_1_gallery-1.d9d0c86e.jpg', 'Labore dolores dicta', 'With Captain Only, With Chef, With Photographer', '2026-02-06 06:18:40');
INSERT INTO `yacht_card` VALUES ('6', 'Family fleet', 'Nut Free', '2 day', '3-5 People', '5', '334.00', '1770317299_1_gallery-2.d10d5b59.jpg', 'Doloribus maxime por', 'With Captain Only, With Photographer', '2026-02-07 03:43:54');

-- ----------------------------
-- Table structure for `yacht_categories`
-- ----------------------------
DROP TABLE IF EXISTS `yacht_categories`;
CREATE TABLE `yacht_categories` (
  `cat_id` int NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of yacht_categories
-- ----------------------------
INSERT INTO `yacht_categories` VALUES ('1', 'Luxury');
INSERT INTO `yacht_categories` VALUES ('2', 'Standard');
INSERT INTO `yacht_categories` VALUES ('3', 'VIP');
INSERT INTO `yacht_categories` VALUES ('4', 'Eco Friendly');
