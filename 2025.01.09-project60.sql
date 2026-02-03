-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               8.0.20 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             9.5.0.5332
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


-- Dumping database structure for project60
CREATE DATABASE IF NOT EXISTS `project60` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_latvian_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `project60`;

-- Dumping structure for table project60.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.failed_jobs: ~0 rows (approximately)
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;

-- Dumping structure for table project60.gallery_images
CREATE TABLE IF NOT EXISTS `gallery_images` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gallery_images_path_unique` (`path`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.gallery_images: ~12 rows (approximately)
/*!40000 ALTER TABLE `gallery_images` DISABLE KEYS */;
INSERT INTO `gallery_images` (`id`, `path`, `order`, `created_at`, `updated_at`) VALUES
	(29, '00973c4de8b5ad8e14e964b3d03a5d4e20a28db66d66d587f1084d1da31524aaf129e82892f782aaaed1ec1d8ee65729d2eb50cbe5e93df864442c25ec6c001a.jpg', 6, '2017-11-22 21:11:29', '2017-11-22 21:11:29'),
	(31, 'b994b5de33cfe7679a322ec56fd1f4aabd1f64573b3dc2d1b04ef03304b4a8f64ac461e00d5c2f02142c1a5abee92dcb9e717a4f989aa0c241ac8f62c368113f.jpg', 1, '2019-05-13 18:25:53', '2019-05-13 18:25:53'),
	(32, '120cb1e617c43a8d5e4519202eccc9feec277aaf26d4667e447970677470d9d0d2a65faa76274675866379b2ccff4abb7931a47526a34e55dddc75531c4fcb88.jpg', 2, '2019-05-13 18:26:19', '2019-05-13 18:26:19'),
	(33, '4f913facff0cd991a29020817c1aa441e599a178d70a4728fafba05b5de1bbeaeeee7030f57de60987c19e8096f7a839c88db85c5915281f09f3306e7f843520.jpg', 5, '2019-05-13 18:27:04', '2019-05-13 18:27:04'),
	(34, 'cf5f362f65208971c3064aeeefd412b42fd2cbcdc5e5ee95b8129786d9bd84337b29f47eff934f241a681c1ec98a1d5c246322af8ddb7a0a65160a96330e0748.jpg', 3, '2019-05-13 18:27:20', '2019-05-13 18:27:20'),
	(35, '9c35cfcd0d24d1276228aab04b95157d61312f46edada141b9426babd9f31d372dff3854a6c7c83ea2cc44b3838a0982d80dda1e931defd65f702e77ca7ca6f1.jpg', 4, '2019-05-13 18:27:32', '2019-05-13 18:27:32'),
	(36, '3699c66106010f4d299bc91c6843e29c6c2db4cbf0efbb3528f01ba0d944ba78fc697a6efa1b0e10542767fc11e0e769ad62378a017553cda34334b08191007b.jpg', 7, '2019-05-13 18:28:05', '2019-05-13 18:28:05'),
	(37, '4c5501ee1f302052004018e1290789eef9f8343a55277e1c10b88fc8191eaaf40883caa116613d881196137a2f4cc2df14a0cac541751661bf65eba834454b23.jpg', 8, '2019-05-13 18:28:29', '2019-05-13 18:28:29'),
	(38, '47a114c0112bd2b602d8ca4816aec8eabec51358b6085db7bc7adba7c3a3d5248a3e34b00c33bd8146d35a94249e25ceb6d39ce60a0e299ace65d14d971fc35d.jpg', 9, '2019-05-13 18:28:47', '2019-05-13 18:28:47'),
	(39, 'cfb01eaf1cb566186a795f7b3cba7a73b479e59d3a8163ad9daf5815db79ff05b7930115fa32c1a589348f1aa4dc90cad79e753f34afe6488e8aa851933ecb01.jpg', 10, '2019-05-13 18:29:08', '2019-05-13 18:29:08'),
	(43, '115f36d11710f9e038cc2eb1aac1946bf0f7c8cd646df6ebd67416bee14fa9190f38b522c4e21da45da965399d5e7f5bf48d49e7ea8c952975482a70dc7e69cf.JPG', 11, '2019-05-13 18:43:59', '2019-05-13 18:43:59'),
	(44, '896f5d328650a2782b980e55b0f9be8fbd2f3761d7bf965933c622bc848bb2516a097031dcb9278e25b68dde4fb2f2ba314e833d834c322ab67475d7a887733c.JPG', 12, '2019-05-13 18:44:49', '2019-05-13 18:44:49');
/*!40000 ALTER TABLE `gallery_images` ENABLE KEYS */;

-- Dumping structure for table project60.menus
CREATE TABLE IF NOT EXISTS `menus` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(127) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_ru` varchar(127) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_en` varchar(127) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(5,0) DEFAULT NULL,
  `order` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menus_order_index` (`order`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.menus: ~3 rows (approximately)
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` (`id`, `title`, `title_ru`, `title_en`, `price`, `order`, `created_at`, `updated_at`) VALUES
	(14, 'Ēdienkarte Nr.1 – 7.50 EUR/cilv.', 'Меню №1 – 7.50 EUR/чел.', NULL, NULL, 1, '2017-09-15 21:59:02', '2018-12-12 08:14:01'),
	(15, 'Ēdienkarte Nr.2 – 10.00 EUR/cilv.', 'Меню № 2 – 10.00 EUR/чел.', NULL, NULL, 2, '2017-09-15 22:00:33', '2018-12-12 12:02:04'),
	(17, 'Ēdienkarte Nr.3 – 12.50 EUR/cilv.', 'Меню №3 – 12.50 EUR/чел.', '...', NULL, 3, '2018-12-12 12:25:02', '2019-01-27 18:07:12');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;

-- Dumping structure for table project60.menu_items
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `menu_id` int unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_ru` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(511) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_ru` varchar(511) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_en` varchar(511) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(511) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_menu_id_foreign` (`menu_id`),
  KEY `menu_items_order_index` (`order`),
  CONSTRAINT `menu_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.menu_items: ~34 rows (approximately)
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` (`id`, `menu_id`, `title`, `title_ru`, `title_en`, `description`, `description_ru`, `description_en`, `image`, `order`, `created_at`, `updated_at`) VALUES
	(21, 14, 'Gaļas salāti', 'Мясной салат', NULL, NULL, NULL, NULL, '', 1, '2017-09-15 21:59:59', '2019-01-05 10:21:52'),
	(23, 15, 'Pamatēdiens', 'Основное блюдо', NULL, '(pikantā vistas fileja, sautēti skābie kāposti, vārīti kartupeļi)', '(пикантное куриное филе, тушёная капуста, отварной картофель)', NULL, NULL, 2, '2017-09-15 22:01:15', '2019-01-27 17:26:47'),
	(28, 14, 'Pupiņu salāti ar žāvējumiem', 'Салат из фасоли с копчёностями', NULL, NULL, NULL, NULL, '', 2, '2017-10-28 22:32:49', '2018-12-12 08:16:13'),
	(29, 14, 'Siļķe kažokā', 'Сельдь под шубой', NULL, NULL, NULL, NULL, '', 3, '2017-10-28 22:33:49', '2017-10-28 22:33:49'),
	(30, 14, 'Svaigu dārzeņu plate', 'Овощная нарезка', NULL, '(tomāti svaigi, gurķi svaigi, saldā paprika, redīsi sarkanie, lociņi)', 'помидоры, огурцы, сладкий перец, редис, зелень', NULL, '', 4, '2017-10-28 22:37:57', '2018-12-12 08:19:02'),
	(31, 14, 'Gaļas plate', 'Мясная нарезка', NULL, '(cūkgaļas fileja ar sieru "parmesan", kūpinātas gaļas veltnītis ar siera pildījumu, servelāde, vistas filejas rulete ar siera-riekstu pildījumu)', NULL, NULL, '', 8, '2017-11-22 21:18:16', '2019-01-27 17:11:22'),
	(32, 15, 'Gaļas salāti', 'Салат мясной', NULL, NULL, NULL, NULL, NULL, 3, '2018-12-12 07:32:55', '2018-12-12 12:09:55'),
	(33, 17, 'Upeņu dzēriens', 'Напиток из чёрной смородины', NULL, NULL, NULL, NULL, NULL, 11, '2018-12-12 08:21:10', '2019-01-27 18:14:25'),
	(34, 14, 'Maize', 'Хлеб', NULL, NULL, NULL, NULL, NULL, 9, '2018-12-12 08:22:34', '2019-01-27 17:12:27'),
	(35, 14, 'Kafija, tēja, cepumi', 'Кофе, чай, печенье', NULL, NULL, NULL, NULL, NULL, 11, '2018-12-12 08:23:41', '2019-01-27 17:13:03'),
	(36, 15, 'Kūpinātas vistas salāti', 'Салат из копчёной курицы', NULL, NULL, NULL, NULL, NULL, 4, '2018-12-12 12:12:26', '2018-12-12 12:12:26'),
	(38, 15, 'Siļķe kažokā', 'Сельдь под шубой', NULL, NULL, NULL, NULL, NULL, 5, '2018-12-12 12:14:05', '2018-12-12 12:55:35'),
	(39, 15, 'Baklažāna veltnītis ar siera pildījumu', 'Баклажановый рулетик с острой сырной начинкой', NULL, NULL, NULL, NULL, NULL, 6, '2018-12-12 12:15:50', '2018-12-12 12:15:50'),
	(40, 15, 'Sviestmaize ar mazsālītu lasi', 'Бутерброд с лососиной', NULL, NULL, NULL, NULL, NULL, 7, '2018-12-12 12:16:38', '2018-12-12 12:16:38'),
	(41, 15, 'Svaigu dārzeņu plate', 'Овощная нарезка', NULL, '(tomāti svaigi, gurķi svaigi, saldā paprika, redīsi sarkanie, lociņi)', NULL, NULL, NULL, 8, '2018-12-12 12:17:56', '2018-12-12 12:17:56'),
	(42, 15, 'Marinēti gurķiši', 'Маринованные огурчики', NULL, NULL, NULL, NULL, NULL, 9, '2018-12-12 12:19:07', '2018-12-12 12:19:21'),
	(43, 15, 'Gaļas plate', 'Мясная нарезка', NULL, '(cūkgaļas fileja ar "parmesan" sieru, kūpinātas gaļas veltnītis ar siera pildījumu, servelāde, vistas filejas rulete ar siera-riekstu pildījumu)', NULL, NULL, NULL, 10, '2018-12-12 12:21:26', '2018-12-12 12:21:37'),
	(44, 15, 'Upeņu dzēriens', 'Напиток из чёрной смородины', NULL, NULL, NULL, NULL, NULL, 12, '2018-12-12 12:22:24', '2019-01-27 17:24:34'),
	(45, 15, 'Maize', 'Хлеб', NULL, NULL, NULL, NULL, NULL, 11, '2018-12-12 12:23:03', '2019-01-27 17:24:17'),
	(46, 17, 'Pamatēdiens', 'Основное блюдо', NULL, '(krāsnī ceptа laša fileja ar dārzeņiem vai liellopa gaļas veltnītis ar gailenēm un kūpinātu gaļu, saceptie kartupeļi ar sīpoliem, sviesta pupiņas ar "parmesan" sieru)', '(филе лосося запечёное с овощами или говяжий рулетик с лисичками и копчёностью + картофель запечёный с лукм + стручковая фасоль с сыром "Пармезан")', NULL, NULL, 1, '2018-12-12 12:27:02', '2019-01-27 17:27:33'),
	(47, 17, 'Gaļas salāti', 'Салат мясной', NULL, NULL, NULL, NULL, NULL, 2, '2018-12-12 12:31:36', '2018-12-12 12:31:36'),
	(48, 17, 'Salāti "Cēzars"', 'Салат "Цезарь"', NULL, NULL, NULL, NULL, NULL, 3, '2018-12-12 12:32:22', '2018-12-12 12:32:22'),
	(49, 17, 'Baklažānu salāti', 'Салат баклажановый', NULL, NULL, NULL, NULL, NULL, 4, '2018-12-12 12:33:13', '2018-12-12 12:33:13'),
	(50, 17, 'Baklažāna veltnītis ar siera pildījumu', 'Баклажановый рулетик с острой сырной начинкой', NULL, NULL, NULL, NULL, NULL, 6, '2018-12-12 12:34:22', '2019-01-27 17:33:34'),
	(53, 14, 'Baklažāna veltnītis ar siera pildījumu', 'Баклажановый рулетик с острой сырной начинкой', NULL, NULL, NULL, NULL, NULL, 5, '2019-01-27 17:01:46', '2019-01-27 17:01:46'),
	(54, 14, 'Marinēti gurķi', 'Маринованые огурцы', NULL, NULL, NULL, NULL, NULL, 6, '2019-01-27 17:04:11', '2019-01-27 17:04:11'),
	(55, 14, 'Sviestmaize ar mazsālītu lasi', 'Бутерброд с малосольной лососиной', NULL, NULL, NULL, NULL, NULL, 7, '2019-01-27 17:05:22', '2019-01-27 17:05:22'),
	(57, 17, 'Zaļās olīvas ar mandeļu pildījumu', 'Зелёные оливки начинённые мендальным орехом', NULL, NULL, NULL, NULL, NULL, 5, '2019-01-27 17:59:15', '2019-01-27 17:59:15'),
	(58, 17, 'Gaļas plate', 'Мясная нарезка', NULL, '(cūkgaļas fileja ar "parmesan" sieru, kūpinātas gaļas veltnītis ar siera pildījumu, liellopa mēle ar mārrutku mērci, vistas filejas rulete ar siera-riekstu pildījumu)', NULL, NULL, NULL, 7, '2019-01-27 18:01:06', '2019-01-27 18:03:55'),
	(59, 17, 'Zivju plate', 'Рыбная нарезка', NULL, '(mazsālīts lasis, kūpināta sviesta zivs, laša krokete uz gurķa šķēlītes, pildīts tomāts ar garnelēm un spinātu krēmu)', NULL, NULL, NULL, 8, '2019-01-27 18:05:30', '2019-01-27 18:05:30'),
	(60, 17, 'Sieru plate', 'Сырное ассорти', NULL, '(izmeklētu sieru izlase ar augļiem un valriekstiem)', NULL, NULL, NULL, 9, '2019-01-27 18:08:46', '2019-01-27 18:13:38'),
	(61, 17, 'Maize', 'Хлеб', NULL, NULL, NULL, NULL, NULL, 10, '2019-01-27 18:09:37', '2019-01-27 18:14:15'),
	(62, 14, 'Upeņu dzēriens', 'Напиток из чёрной смородины', NULL, NULL, NULL, NULL, NULL, 10, '2019-01-27 18:11:32', '2019-01-27 18:11:32'),
	(63, 17, 'Kafija, tēja, kliņģeris', 'Кофе, чай, крендель с начинкой из сухофруктов', NULL, NULL, NULL, NULL, NULL, 12, '2019-01-27 18:13:17', '2019-01-27 18:13:17');
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;

-- Dumping structure for table project60.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.migrations: ~2 rows (approximately)
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2019_08_19_000000_create_failed_jobs_table', 1),
	(2, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(7, '2025_01_05_114500_create_all_tables', 2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;

-- Dumping structure for table project60.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.personal_access_tokens: ~0 rows (approximately)
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;

-- Dumping structure for table project60.slider_images
CREATE TABLE IF NOT EXISTS `slider_images` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slider_images_path_unique` (`path`),
  KEY `slider_images_order_index` (`order`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.slider_images: ~4 rows (approximately)
/*!40000 ALTER TABLE `slider_images` DISABLE KEYS */;
INSERT INTO `slider_images` (`id`, `path`, `order`, `created_at`, `updated_at`) VALUES
	(22, 'bankets.jpg', 3, '2017-12-27 03:56:51', '2017-12-27 03:56:51'),
	(23, 'svinibu-galdi.jpg', 2, '2017-12-27 04:02:11', '2017-12-27 04:02:11'),
	(24, 'banketi.jpg', 1, '2017-12-27 04:06:58', '2017-12-27 04:06:58'),
	(34, 'banketi-riga.jpg', 4, '2025-01-04 12:36:28', '2025-01-04 12:36:28');
/*!40000 ALTER TABLE `slider_images` ENABLE KEYS */;

-- Dumping structure for table project60.translations
CREATE TABLE IF NOT EXISTS `translations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `base` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lv` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ru` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `en` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` smallint unsigned NOT NULL DEFAULT '10000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `translations_base_unique` (`base`),
  KEY `translations_order_index` (`order`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.translations: ~32 rows (approximately)
/*!40000 ALTER TABLE `translations` DISABLE KEYS */;
INSERT INTO `translations` (`id`, `base`, `lv`, `ru`, `en`, `order`, `created_at`, `updated_at`) VALUES
	(1, 'nav_home_name', 'SĀKUMS', 'НАЧАЛО', 'HOME', 10, '2017-09-04 01:31:49', '2025-01-05 17:36:35'),
	(2, 'nav_menu_name', 'ĒDIENKARTES', 'МЕНЮ', 'MENU', 20, '2017-09-04 01:33:28', '2025-01-05 17:37:24'),
	(3, 'nav_gallery_name', 'FOTO GALERIJA', 'ФОТОГАЛЕРЕЯ', 'GALLERY', 30, '2017-09-04 01:33:28', '2025-01-05 17:37:38'),
	(4, 'nav_contacts_name', 'KONTAKTI', 'КОНТАКТЫ', 'CONTACTS', 40, '2017-09-04 01:33:28', '2025-01-05 17:38:09'),
	(5, 'tmodel_menu_page_heading1', 'Bēru mielasta piedāvājumi', 'Варианты меню', 'Menu options', 120, '2017-09-04 01:42:05', '2025-01-05 18:22:35'),
	(6, 'tmodel_main_page_heading1', 'Banketi Bolderajā', 'Банкеты в Болдерае', 'Banquets in Bolderāja', 110, '2017-09-04 02:28:57', '2025-01-05 18:45:11'),
	(7, 'tmodel_contacts_page_heading2_phone', 'Zvani', 'Звони', 'Call', 420, '2017-09-04 02:34:58', '2025-01-05 19:58:59'),
	(8, 'tmodel_contacts_page_heading2_email', 'Raksti', 'Пиши', 'Write', 430, '2017-09-04 02:34:58', '2025-01-05 19:58:50'),
	(9, 'tmodel_contacts_page_heading2_address', 'Atbrauc ciemos', 'Приезжай', 'Visit us', 440, '2017-09-04 02:34:58', '2025-01-05 20:00:12'),
	(21, 'tmodel_main_page_content_textarea', 'Meklējat vietu svinībām, kāzām vai jubilejām Rīgā?\r\n\r\nPiedāvājam divas plašas un ērtas banketu zāles Bolderājā:\r\n- Viena zāle var uzņemt līdz 70 viesiem, bet otra - līdz 120 viesiem;\r\n- Nav īres maksas;\r\n- Atļauti savi alkoholiskie dzērieni bez papildu korķa naudas;\r\n- Bezmaksas autostāvvieta viesu ērtībām.\r\nMūsu komanda palīdzēs Jums sastādīt piemērotāko un izdevīgāko ēdienkarti, sākot no 7.50 EUR vienai personai. Piedāvājumus varat apskatīt sadaļā “Ēdienkartes”, tā pat ir iespējams izveidot individuālu ēdienkarti, kas būs pielāgota tieši Jūsu vēlmēm un budžetam.\r\n\r\nPasākuma ilgums ir līdz 5 stundām, ar iespēju to pagarināt. Izvēlieties mūsu banketu zāli un radiet neaizmirstamas svinības!', 'Ищете место для празднования, свадьбы или юбилея в Риге?\r\n\r\nПредлагаем два просторных и удобных банкетных зала в Болдерае:\r\n- Один зал вмещает до 70 гостей, другой - до 120 гостей;\r\n- Без арендной платы;\r\n- Разрешены свои алкогольные напитки без пробкового сбора;\r\n- Бесплатная парковка для удобства гостей.\r\n\r\nНаша команда поможет вам составить подходящее меню, начиная от 7.50 EUR на человека. Предложения можно посмотреть в разделе “Меню”, а также возможно создать индивидуальное меню, адаптированное под ваши желания и бюджет.\r\n\r\nПродолжительность мероприятия до 5 часов, с возможностью продления. Выбирайте наш банкетный зал и создавайте незабываемый праздник!', 'Looking for a place for celebrations, weddings, or anniversaries in Riga?\r\n\r\nWe offer two spacious and comfortable banquet halls in Bolderāja:\r\n- One hall accommodates up to 70 guests, the other up to 120 guests;\r\n- No rental fee;\r\n- Own alcoholic beverages allowed without additional corkage fee;\r\n- Free parking for guests\' convenience.\r\n\r\nOur team will help you create the most suitable and cost-effective menu, starting from 7.50 EUR per person. You can view the offers in the “Menus” section, as well as create a custom menu tailored to your wishes and budget.\r\n\r\nThe event duration is up to 5 hours, with the option to extend it. Choose our banquet hall and create an unforgettable celebration!', 900, '2017-10-24 22:43:59', '2025-01-08 12:46:08'),
	(24, 'tmodel_contacts_heading2_company', 'Rekvizīti', 'Реквизиты', 'Requisites', 410, '2019-01-25 18:42:50', '2025-01-05 19:41:59'),
	(26, 'tmodel_main_page_heading2', 'Palīdzēsim Jums svarīgākajos dzīves notikumos. Klājam banketu un svētku galdus.', 'Поможем вам в самые важные моменты жизни. Накрываем банкетные и праздничные столы.', 'We will assist you in the most important moments of life. We set banquet and festive tables.', 210, '2017-10-24 22:40:28', '2025-01-05 18:30:18'),
	(27, 'tmodel_main_page_heading3', 'Pasūti banketu pa telefonu +371 29617146 vai rakstot uz e-pastu ceriba-dvg@inbox.lv', 'Заказывайте банкет по телефону +371 29617146 или пишите на электронную почту ceriba-dvg@inbox.lv.', 'Order a banquet by phone +371 29617146 or by emailing ceriba-dvg@inbox.lv.', 250, '2017-10-24 22:40:28', '2025-01-05 19:29:30'),
	(28, 'seo_description_gallery', 'Banketu zāle Rīgā, lieliska izvēle kāzām, jubilejām un svinībām. Klājam galdus līdz 120 cilvēkiem. Cenas sākot ar 7.50 EUR par personu.', 'Банкetный зал в Риге, отличное место для свадеб, юбилеев и торжеств. Сервируем столы до 120 человек. Цены начинаются от 7,50 EUR с человека.', 'Banquet hall in Riga, an excellent choice for weddings, anniversaries, and celebrations. We set tables for up to 120 people. Prices starting from 7.50 EUR per person.', 550, '2019-02-13 10:50:16', '2025-01-08 12:06:22'),
	(29, 'seo_keywords_gallery', 'bankets, banketi, banketu zāle, svinības, jubilejas, kāzas', 'банкет, банкеты, банкетный зал, праздники, юбилеи, свадьбы', 'banquet, banquets, banquet hall, celebrations, anniversaries, weddings', 520, '2019-02-13 10:50:16', '2025-01-06 13:19:57'),
	(30, 'seo_description_contacts', 'Banketi Rīgā, atrodamies Bolderājā. Lieliska izvēle kāzām, jubilejām un svinībām. Rezervējiet banketu, zvanot pa tel. +371 29617146 vai rakstot uz e-pastu ceriba-dvg@inbox.lv.', 'Банкеты в Риге, находимся в Болдерае. Отличный выбор для свадеб, юбилеев и других торжеств. Для резервации банкетного зала, звоните по тел. +371 29617146 или пишите на э-почту ceriba-dvg@inbox.lv.', 'Banquets in Riga, located in Bolderaja. A great choice for weddings, anniversaries, and celebrations. Book the banquet hall by calling +371 29617146 or emailing ceriba-dvg@inbox.lv.', 555, '2019-02-13 10:50:17', '2025-01-08 12:15:36'),
	(31, 'seo_keywords_contacts', 'bankets, banketi, banketu zāle, svinības, jubilejas, kāzas, Rīga, Bolderāja, Daugavgrīvas šoseja', 'bankets, banketi, banketu zāle, svinības, jubilejas, kāzas, Рига, Болдерая, Даугавгривское шоссе', 'banquet, banquets, banquet hall, celebrations, anniversaries, weddings, Riga, Bolderfja', 525, '2019-02-13 10:50:17', '2025-01-06 13:21:47'),
	(32, 'title_home', 'Banketi | Kāzas | Jūbilejas', 'Банкеты | Свадьбы | Юбилеи', 'Banquets | Weddings | Anniversaries', 310, '2019-02-13 10:58:27', '2025-01-05 18:57:34'),
	(33, 'seo_description_home', 'Banketu zāle Rīgā, Bolderājā, lieliska izvēle kāzām, jubilejām un svinībām. Klājam galdus līdz 120 cilvēkiem, cenas sākot ar 7.50 EUR par personu', 'Банкetный зал в Риге, отличное место для свадеб, юбилеев и торжеств. Сервируем столы до 120 человек, цены начинаются от 7,50 EUR с человека', 'Banquet hall in Riga, an excellent choice for weddings, anniversaries, and celebrations. We set tables for up to 120 people, prices starting from 7.50 EUR per person.', 540, '2019-02-13 10:58:27', '2025-01-06 13:47:45'),
	(34, 'seo_keywords_home', 'bankets, banketi, banketu zāle, svinības, jubilejas, kāzas', 'банкет, банкеты, банкетный зал, праздники, юбилеи, свадьбы', 'banquet, banquets, banquet hall, celebrations, anniversaries, weddings', 510, '2019-02-13 10:58:27', '2025-01-06 13:17:42'),
	(35, 'title_menu', 'Cenas no 7.50 EUR | Banketi Bolderājā', 'Цены от 7.50 EUR | Банкеты в Болдерае', 'Prices from 7.50 EUR | Banquets in Bolderāja', 320, '2019-02-13 11:00:43', '2025-01-05 18:50:41'),
	(36, 'seo_description_menu', 'Banketu zāle Rīgā, lieliska izvēle kāzām, jubilejām un svinībām. Klājam galdus līdz 120 cilvēkiem. Cenas sākot ar 7.50 EUR par personu.', 'Банкetный зал в Риге, отличное место для свадеб, юбилеев и торжеств. Сервируем столы до 120 человек. Цены начинаются от 7,50 EUR с человека.', 'Banquet hall in Riga, an excellent choice for weddings, anniversaries, and celebrations. We set tables for up to 120 people. Prices starting from 7.50 EUR per person.', 545, '2019-02-13 11:00:43', '2025-01-08 12:06:16'),
	(37, 'seo_keywords_menu', 'bankets, banketi, banketu zāle, svinības, jubilejas, kāzas', 'банкет, банкеты, банкетный зал, праздники, юбилеи, свадьбы', 'banquet, banquets, banquet hall, celebrations, anniversaries, weddings', 515, '2019-02-13 11:00:43', '2025-01-06 13:20:26'),
	(38, 'title_gallery', 'Foto galerija | Banketi Bolderājā', 'Фотогалерея | Банкеты в Болдерае', 'Photo Gallery | Banquets in Bolderāja', 330, '2019-02-13 11:00:44', '2025-01-05 18:48:18'),
	(39, 'title_contacts', 'Banketi Rīgā | Banketi Bolderājā', 'Банкеты в Риге | Банкеты в Болдерае', 'Banquets in Riga | Banquets in Bolderāja', 340, '2019-02-13 11:00:45', '2025-01-05 18:44:53'),
	(42, 'seo_canonical_contacts', 'https://banketiem.lv/lv/kontakti', 'https://banketiem.lv/ru/kontakti', 'https://banketiem.lv/en/kontakti', 585, '2019-04-21 09:06:00', '2025-01-08 12:23:06'),
	(43, 'seo_canonical_home', 'https://banketiem.lv/lv', 'https://banketiem.lv/ru', 'https://banketiem.lv/en', 570, '2019-04-21 09:06:00', '2025-01-08 12:19:43'),
	(44, 'seo_canonical_menu', 'https://banketiem.lv/lv/banketi-cenas', 'https://banketiem.lv/ru/banketi-cenas', 'https://banketiem.lv/en/banketi-cenas', 575, '2019-04-21 10:36:24', '2025-01-08 12:22:02'),
	(45, 'seo_canonical_gallery', 'https://banketiem.lv/lv/banketi-galerija', 'https://banketiem.lv/ru/banketi-galerija', 'https://banketiem.lv/en/banketi-galerija', 580, '2019-04-21 10:47:01', '2025-01-08 12:22:40'),
	(48, 'tmodel_gallery_page_heading1', 'Foto galerija', 'Фотогалерея', 'Photo Gallery', 130, '2019-04-22 04:43:17', '2025-01-05 18:21:35'),
	(49, 'title_privacy_policy', 'Privātuma politika', 'Политика конфиденциальности', 'Privacy policy', 350, '2019-05-06 09:06:21', '2019-05-06 09:06:21'),
	(64, 'aaa', 'aaa', 'aaa', 'aaa', 10000, '2025-01-05 19:54:07', '2025-01-05 19:54:07');
/*!40000 ALTER TABLE `translations` ENABLE KEYS */;

-- Dumping structure for table project60.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(63) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(63) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_name_index` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table project60.users: ~7 rows (approximately)
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(2, 'Dimitrijs', 'ceriba-dvg@inbox.lv', '2017-08-28 13:03:48', '$2y$10$A8Ikeh0.HOuaQsjBgJkGN.Vk6XNgRXul2Aafyc8Y6SZgzYft5TNEG', 'kH7rCPA1JXl9cBZ4T8D3hNmqCFEPdWcdGy2A9gfjFJO5aYRuVYUBhVpWWGGH', '2017-08-28 13:03:48', '2017-08-28 13:03:48'),
	(4, 'Nichole Oneil', 'qotyxyduki@mailinator.com', '2025-01-04 21:16:48', '$2y$10$btNSeX8g/oHOJvNcQvH0GOEAalPylZcLH5VZGG8et69MR78P49DgC', NULL, '2025-01-04 17:31:51', '2025-01-04 17:31:51'),
	(5, 'Samuel Rowe', 'pamotyw@mailinator.com', NULL, '$2y$10$Inr8LQUQta07xr2zObefe.wkFottPOxcoDNr0S2QqPvtJ0iSlgDZ2', NULL, '2025-01-04 17:38:57', '2025-01-04 17:38:57'),
	(6, 'Victoria Blake', 'qino@mailinator.com', NULL, '$2y$10$NV2Y791umYSkasQoxNTZcOYDb1zMoC1thekbed5qrC0rCKPNp.o4e', NULL, '2025-01-04 17:54:15', '2025-01-04 17:54:15'),
	(7, 'Dennis Saunders', 'jejiwuguri@mailinator.com', NULL, '$2y$10$NdCA4T.Bzxod4OuiPU/TB.6Z9ro3hgTQCN.ZDhL79F84Rh3FtAW82', NULL, '2025-01-04 17:56:10', '2025-01-04 17:56:10'),
	(8, 'Erich Roy', 'ratifyb@mailinator.com', NULL, '$2y$10$5fUAUbbn1ILEvhCMno7SNeyuOIwo3WatfCqU.rRN1kspBmomaue56', NULL, '2025-01-04 19:46:27', '2025-01-04 19:46:27'),
	(9, 'Ali Gould', 'nipesonufo@mailinator.com', NULL, '$2y$10$SRQ0v0MXNjokmunh.hN/3.Sesj0rWvwOOZB7Cxy2LGs2G9oZI/YjG', NULL, '2025-01-05 09:03:56', '2025-01-05 09:03:56');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
