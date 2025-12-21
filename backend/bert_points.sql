-- --------------------------------------------------------
-- Host:                         153.92.15.60
-- Server version:               11.8.3-MariaDB-log - MariaDB Server
-- Server OS:                    Linux
-- HeidiSQL Version:             12.12.0.7122
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for u920409099_bert_community
CREATE DATABASE IF NOT EXISTS `u920409099_bert_community` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `u920409099_bert_community`;

-- Dumping structure for table u920409099_bert_community.article
CREATE TABLE IF NOT EXISTS `article` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 100,
  `flag` int(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.authorization
CREATE TABLE IF NOT EXISTS `authorization` (
  `id_user` int(10) unsigned NOT NULL,
  `token` varchar(255) NOT NULL,
  KEY `authorization_id_user_foreign` (`id_user`),
  CONSTRAINT `authorization_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `userr` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.banner
CREATE TABLE IF NOT EXISTS `banner` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `location` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 100,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `link` (`link`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.campaign
CREATE TABLE IF NOT EXISTS `campaign` (
  `campaign_id` int(11) NOT NULL AUTO_INCREMENT,
  `logo_brand` text DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `category` text DEFAULT NULL,
  `tipe_project` text DEFAULT NULL,
  `platform` text DEFAULT NULL,
  `kuota` varchar(50) DEFAULT NULL,
  `start_reg` date DEFAULT NULL,
  `end_reg` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `kriteria` text DEFAULT NULL,
  `benefit_point` int(11) DEFAULT NULL,
  `benefit_fee` int(11) DEFAULT NULL,
  `sow_campaign` text DEFAULT NULL,
  `whatsapp_group` varchar(50) DEFAULT NULL,
  `product_knowledge` text DEFAULT NULL,
  `is_storyline` int(11) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `submit_draft` date DEFAULT NULL,
  `preview_draft` date DEFAULT NULL,
  `upload_konten` date DEFAULT NULL,
  `bukti_tayang` date DEFAULT NULL,
  `bukti_insight` date DEFAULT NULL,
  `google_drive_id` varchar(50) DEFAULT NULL,
  `participant` int(11) DEFAULT 0,
  PRIMARY KEY (`campaign_id`),
  KEY `name` (`name`),
  KEY `status` (`status`),
  KEY `platform` (`platform`(768)),
  KEY `tipe_project` (`tipe_project`(768))
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='\r\n\r\n\r\n\r\n';

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.campaign_answer
CREATE TABLE IF NOT EXISTS `campaign_answer` (
  `campaign_answer_id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_question_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `campaign_id` int(11) NOT NULL,
  `answer` text DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`campaign_answer_id`),
  KEY `campaign_id` (`campaign_id`),
  KEY `user_id` (`user_id`),
  KEY `campaign_question_id` (`campaign_question_id`)
) ENGINE=InnoDB AUTO_INCREMENT=763 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.campaign_category
CREATE TABLE IF NOT EXISTS `campaign_category` (
  `campaign_category_id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(50) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`campaign_category_id`),
  KEY `category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.campaign_question
CREATE TABLE IF NOT EXISTS `campaign_question` (
  `campaign_question_id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_id` int(11) NOT NULL,
  `question` text DEFAULT NULL,
  `tipe` varchar(50) DEFAULT NULL,
  `answer` varchar(50) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`campaign_question_id`),
  KEY `campaign_id` (`campaign_id`),
  KEY `question` (`question`(768))
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.campaign_type_project
CREATE TABLE IF NOT EXISTS `campaign_type_project` (
  `campaign_type_project_id` int(11) NOT NULL AUTO_INCREMENT,
  `type_project` varchar(50) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`campaign_type_project_id`),
  KEY `type_project` (`type_project`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.campaign_user
CREATE TABLE IF NOT EXISTS `campaign_user` (
  `campaign_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `reg` date DEFAULT NULL,
  `storyline` text DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `file_draft` text DEFAULT NULL,
  `feedback_draft` text DEFAULT NULL,
  `bukti_tayang` text DEFAULT NULL,
  `bukti_insight` text DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_drive_id` varchar(50) DEFAULT NULL,
  `revisi_draft` text DEFAULT NULL,
  `revisi_caption` text DEFAULT NULL,
  `link_konten` text DEFAULT NULL,
  `total_engagement` int(11) DEFAULT NULL,
  `total_impression` int(11) DEFAULT NULL,
  `likes` int(11) DEFAULT NULL,
  `comment` int(11) DEFAULT NULL,
  `share` int(11) DEFAULT NULL,
  `save` int(11) DEFAULT NULL,
  `reach` int(11) DEFAULT NULL,
  PRIMARY KEY (`campaign_user_id`),
  KEY `user_id` (`user_id`),
  KEY `campaign_id` (`campaign_id`),
  KEY `username` (`username`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=355 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.community
CREATE TABLE IF NOT EXISTS `community` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `community` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `updated_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `community` (`community`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.daerah_kecamatan
CREATE TABLE IF NOT EXISTS `daerah_kecamatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent` varchar(50) NOT NULL DEFAULT '0',
  `kode` varchar(50) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `bawah` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7406 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.daerah_kelurahan
CREATE TABLE IF NOT EXISTS `daerah_kelurahan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent` varchar(50) NOT NULL DEFAULT '0',
  `kode` varchar(50) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `bawah` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=83873 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.daerah_kota
CREATE TABLE IF NOT EXISTS `daerah_kota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent` varchar(50) NOT NULL DEFAULT '0',
  `kode` varchar(50) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `bawah` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=643 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.daerah_provinsi
CREATE TABLE IF NOT EXISTS `daerah_provinsi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode` int(11) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `bawah` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.event
CREATE TABLE IF NOT EXISTS `event` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `point` int(10) unsigned NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `id_type` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `is_employee` int(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `name` (`name`),
  KEY `community_id` (`community_id`),
  KEY `FK_event_event_type` (`id_type`),
  CONSTRAINT `FK_event_event_type` FOREIGN KEY (`id_type`) REFERENCES `event_type` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1959 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.event_backup
CREATE TABLE IF NOT EXISTS `event_backup` (
  `id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `point` int(10) unsigned NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `id_type` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `is_employee` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for event u920409099_bert_community.event_campaign_running
DELIMITER //
DROP EVENT IF EXISTS `event_campaign_running`; CREATE EVENT `event_campaign_running` ON SCHEDULE EVERY 1 DAY STARTS '2024-02-18 23:58:59' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
CALL `procedure_campaign_running`();

END//
DELIMITER ;

-- Dumping structure for table u920409099_bert_community.event_form
CREATE TABLE IF NOT EXISTS `event_form` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_event` int(10) unsigned NOT NULL,
  `id_user` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `point` int(10) unsigned DEFAULT 0,
  `link_upload` varchar(200) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `community_base` int(11) DEFAULT NULL,
  `is_employee` int(1) DEFAULT 0,
  `event` varchar(200) DEFAULT NULL,
  `type` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_form_id_event_foreign` (`id_event`),
  KEY `event_form_id_user_foreign` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=396187 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.event_form_2024_11_01
CREATE TABLE IF NOT EXISTS `event_form_2024_11_01` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_event` int(10) unsigned NOT NULL,
  `id_user` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `point` int(10) unsigned DEFAULT 0,
  `link_upload` varchar(200) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `community_base` int(11) DEFAULT NULL,
  `is_employee` int(1) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `event_form_id_event_foreign` (`id_event`) USING BTREE,
  KEY `event_form_id_user_foreign` (`id_user`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=295976 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.event_form_backup
CREATE TABLE IF NOT EXISTS `event_form_backup` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_event` int(10) unsigned NOT NULL,
  `id_user` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `point` int(10) unsigned DEFAULT 0,
  `link_upload` varchar(200) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `community_base` int(11) DEFAULT NULL,
  `is_employee` int(1) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `event_form_id_event_foreign` (`id_event`) USING BTREE,
  KEY `event_form_id_user_foreign` (`id_user`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=234736 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.event_type
CREATE TABLE IF NOT EXISTS `event_type` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `community_id` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `community_id` (`community_id`)
) ENGINE=InnoDB AUTO_INCREMENT=93 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.folder_drive
CREATE TABLE IF NOT EXISTS `folder_drive` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `folder_id` varchar(50) DEFAULT NULL,
  `nama_folder` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `campaign_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `folder_id` (`folder_id`)
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.knex_migrations
CREATE TABLE IF NOT EXISTS `knex_migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `batch` int(11) DEFAULT NULL,
  `migration_time` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.knex_migrations_lock
CREATE TABLE IF NOT EXISTS `knex_migrations_lock` (
  `index` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `is_locked` int(11) DEFAULT NULL,
  PRIMARY KEY (`index`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.logs
CREATE TABLE IF NOT EXISTS `logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `instance` varchar(255) DEFAULT NULL,
  `channel` varchar(255) DEFAULT NULL,
  `level` varchar(255) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `url` text DEFAULT NULL,
  `message` text DEFAULT NULL,
  `context` text DEFAULT NULL,
  `extra` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`log_id`) USING BTREE,
  KEY `instance` (`instance`) USING BTREE,
  KEY `channel` (`channel`) USING BTREE,
  KEY `level` (`level`) USING BTREE,
  KEY `user_agent` (`user_agent`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=40963 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.master_kota
CREATE TABLE IF NOT EXISTS `master_kota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `city` varchar(50) DEFAULT NULL,
  `province` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `city` (`city`),
  KEY `province` (`province`)
) ENGINE=InnoDB AUTO_INCREMENT=1003 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.master_personal
CREATE TABLE IF NOT EXISTS `master_personal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `personal` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personal` (`personal`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.permissions
CREATE TABLE IF NOT EXISTS `permissions` (
  `permission_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `controller` varchar(255) DEFAULT NULL,
  `create_by` varchar(255) DEFAULT NULL,
  `update_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`permission_id`),
  KEY `controller` (`controller`) USING BTREE,
  KEY `create_by` (`create_by`) USING BTREE,
  KEY `update_by` (`update_by`) USING BTREE,
  KEY `name` (`name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.permission_role
CREATE TABLE IF NOT EXISTS `permission_role` (
  `permission_role_id` int(11) NOT NULL AUTO_INCREMENT,
  `permission_id` int(11) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  `method_create` tinyint(1) DEFAULT 0,
  `method_read` tinyint(1) DEFAULT 0,
  `method_update` tinyint(1) DEFAULT 0,
  `method_delete` tinyint(1) DEFAULT 0,
  `method_upload` tinyint(1) DEFAULT 0,
  `method_custom1` tinyint(1) DEFAULT 0,
  `method_custom2` tinyint(1) DEFAULT 0,
  `method_custom3` tinyint(1) DEFAULT 0,
  `method_custom4` tinyint(1) DEFAULT 0,
  `method_custom5` tinyint(1) DEFAULT 0,
  `create_by` varchar(255) DEFAULT NULL,
  `update_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`permission_role_id`),
  KEY `permission_id` (`permission_id`) USING BTREE,
  KEY `role_id` (`role_id`) USING BTREE,
  KEY `create_by` (`create_by`) USING BTREE,
  KEY `update_by` (`update_by`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.postal_code
CREATE TABLE IF NOT EXISTS `postal_code` (
  `postal_code_id` int(11) NOT NULL AUTO_INCREMENT,
  `postal_code` varchar(10) NOT NULL,
  `sub_district` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `city_type` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `create_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `update_by` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `state` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`postal_code_id`),
  KEY `country` (`country`) USING BTREE,
  KEY `province` (`province`) USING BTREE,
  KEY `city` (`city`) USING BTREE,
  KEY `city_type` (`city_type`) USING BTREE,
  KEY `postal_code` (`postal_code`),
  KEY `sub_district` (`sub_district`) USING BTREE,
  KEY `create_by` (`create_by`) USING BTREE,
  KEY `update_by` (`update_by`) USING BTREE,
  KEY `district` (`district`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=81235 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for procedure u920409099_bert_community.procedure_campaign_running
DELIMITER //
DROP PROCEDURE IF EXISTS `procedure_campaign_running`; CREATE PROCEDURE `procedure_campaign_running`()
BEGIN
UPDATE `campaign` SET `status`='PROJECT BERJALAN' WHERE  `end_reg`= CURRENT_DATE();
END//
DELIMITER ;

-- Dumping structure for table u920409099_bert_community.produk
CREATE TABLE IF NOT EXISTS `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `deskripsi` varchar(150) DEFAULT NULL,
  `satuan` varchar(50) DEFAULT NULL,
  `point` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `aktif` int(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `updated_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=976 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.redeem_produk
CREATE TABLE IF NOT EXISTS `redeem_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `produk` varchar(50) DEFAULT NULL,
  `point` int(11) DEFAULT NULL,
  `stok` int(1) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `nama_lengkap` varchar(70) DEFAULT NULL,
  `wa` varchar(14) DEFAULT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `updated_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(50) DEFAULT NULL,
  `provinsi` varchar(70) DEFAULT NULL,
  `kelurahan` varchar(70) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `produk_id` (`produk_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5609 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.redeem_produk_backup
CREATE TABLE IF NOT EXISTS `redeem_produk_backup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `produk` varchar(50) DEFAULT NULL,
  `point` int(11) DEFAULT NULL,
  `stok` int(1) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `nama_lengkap` varchar(70) DEFAULT NULL,
  `wa` varchar(14) DEFAULT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `updated_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `status` (`status`) USING BTREE,
  KEY `produk_id` (`produk_id`) USING BTREE,
  KEY `user_id` (`user_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=991 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `create_by` varchar(255) DEFAULT NULL,
  `update_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`role_id`) USING BTREE,
  KEY `name` (`name`) USING BTREE,
  KEY `description` (`description`) USING BTREE,
  KEY `create_by` (`create_by`) USING BTREE,
  KEY `update_by` (`update_by`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.setting
CREATE TABLE IF NOT EXISTS `setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hari_redeem` varchar(50) DEFAULT NULL,
  `hari_redeem2` varchar(50) DEFAULT NULL,
  `delay_redeem` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `updated_by` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.users
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'active' COMMENT 'active,deactive',
  `address` text DEFAULT NULL,
  `wa_group` varchar(50) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `updated_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `token` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `point` int(11) DEFAULT 0,
  `point_backup` int(11) DEFAULT 0,
  `status_redeem` varchar(50) DEFAULT NULL,
  `last_redeem` int(11) DEFAULT NULL,
  `reset_by` varchar(50) DEFAULT NULL,
  `reset_at` date DEFAULT NULL,
  `last_redeem_date` date DEFAULT NULL,
  `jenis_kelamin` varchar(50) DEFAULT NULL,
  `hijab` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `tanggal_lahir_anak_pertama` date DEFAULT NULL,
  `tanggal_lahir_anak_kedua` date DEFAULT NULL,
  `tanggal_lahir_anak_ketiga` date DEFAULT NULL,
  `tanggal_lahir_anak_keempat` date DEFAULT NULL,
  `area_domisili` varchar(50) DEFAULT NULL,
  `provinsi` varchar(50) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(50) DEFAULT NULL,
  `alamat` varchar(50) DEFAULT NULL,
  `personal` varchar(50) DEFAULT NULL,
  `skintype` varchar(50) DEFAULT NULL,
  `username_instagram` varchar(50) DEFAULT NULL,
  `profile_instagram` varchar(50) DEFAULT NULL,
  `followers_instagram` int(11) DEFAULT NULL,
  `engagement_rate_instagram` decimal(10,2) DEFAULT NULL,
  `username_tiktok` varchar(50) DEFAULT NULL,
  `profile_tiktok` varchar(50) DEFAULT NULL,
  `followers_tiktok` int(11) DEFAULT NULL,
  `engagement_rate_tiktok` decimal(10,2) DEFAULT NULL,
  `live_shoping` varchar(50) DEFAULT NULL,
  `portofolio` text DEFAULT NULL,
  `device` varchar(50) DEFAULT NULL,
  `histori_kerjasama` varchar(50) DEFAULT NULL,
  `gmv` int(11) DEFAULT NULL,
  PRIMARY KEY (`user_id`) USING BTREE,
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`) USING BTREE,
  KEY `community_id` (`community_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=11378 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.users_backup_2024_11-01
CREATE TABLE IF NOT EXISTS `users_backup_2024_11-01` (
  `user_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'active' COMMENT 'active,deactive',
  `address` text DEFAULT NULL,
  `wa_group` varchar(50) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `updated_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `token` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  `point` int(11) DEFAULT 0,
  `point_backup` int(11) DEFAULT 0,
  `status_redeem` varchar(50) DEFAULT NULL,
  `last_redeem` int(11) DEFAULT NULL,
  `reset_by` varchar(50) DEFAULT NULL,
  `reset_at` date DEFAULT NULL,
  `last_redeem_date` date DEFAULT NULL,
  `jenis_kelamin` varchar(50) DEFAULT NULL,
  `hijab` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `tanggal_lahir_anak_pertama` date DEFAULT NULL,
  `tanggal_lahir_anak_kedua` date DEFAULT NULL,
  `tanggal_lahir_anak_ketiga` date DEFAULT NULL,
  `tanggal_lahir_anak_keempat` date DEFAULT NULL,
  `area_domisili` varchar(50) DEFAULT NULL,
  `provinsi` varchar(50) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(50) DEFAULT NULL,
  `alamat` varchar(50) DEFAULT NULL,
  `personal` varchar(50) DEFAULT NULL,
  `skintype` varchar(50) DEFAULT NULL,
  `username_instagram` varchar(50) DEFAULT NULL,
  `profile_instagram` varchar(50) DEFAULT NULL,
  `followers_instagram` int(11) DEFAULT NULL,
  `engagement_rate_instagram` decimal(10,2) DEFAULT NULL,
  `username_tiktok` varchar(50) DEFAULT NULL,
  `profile_tiktok` varchar(50) DEFAULT NULL,
  `followers_tiktok` int(11) DEFAULT NULL,
  `engagement_rate_tiktok` decimal(10,2) DEFAULT NULL,
  `live_shoping` varchar(50) DEFAULT NULL,
  `portofolio` text DEFAULT NULL,
  `device` varchar(50) DEFAULT NULL,
  `histori_kerjasama` varchar(50) DEFAULT NULL,
  `gmv` int(11) DEFAULT NULL,
  PRIMARY KEY (`user_id`) USING BTREE,
  UNIQUE KEY `username` (`username`) USING BTREE,
  UNIQUE KEY `email` (`email`) USING BTREE,
  KEY `role_id` (`role_id`) USING BTREE,
  KEY `community_id` (`community_id`) USING BTREE,
  KEY `status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=9173 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table u920409099_bert_community.wa_group
CREATE TABLE IF NOT EXISTS `wa_group` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `community_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Data exporting was unselected.

-- Dumping structure for trigger u920409099_bert_community.trigger_delete_participant
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE=',NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trigger_delete_participant` AFTER DELETE ON `campaign_user` FOR EACH ROW BEGIN
UPDATE campaign
    SET participant = participant - 1
    WHERE campaign_id = OLD.campaign_id;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger u920409099_bert_community.trigger_insert_participant
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE=',NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trigger_insert_participant` AFTER INSERT ON `campaign_user` FOR EACH ROW BEGIN
UPDATE campaign
    SET participant = participant + 1
    WHERE campaign_id = NEW.campaign_id;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
