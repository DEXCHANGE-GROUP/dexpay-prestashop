<?php
/**
 * DEXPAY SQL Install
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

$sql = [];

// Create dexpay_sessions table
$sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'dexpay_sessions` (
    `id_dexpay_session` INT(11) NOT NULL AUTO_INCREMENT,
    `id_order` INT(11) NOT NULL,
    `reference` VARCHAR(255) NOT NULL,
    `session_id` VARCHAR(255) DEFAULT NULL,
    `payment_url` VARCHAR(512) DEFAULT NULL,
    `status` VARCHAR(50) DEFAULT "PENDING",
    `sandbox` TINYINT(1) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_dexpay_session`),
    UNIQUE KEY `reference` (`reference`),
    KEY `id_order` (`id_order`)
) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4;';

foreach ($sql as $query) {
    if (!Db::getInstance()->execute($query)) {
        return false;
    }
}

return true;
