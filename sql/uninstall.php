<?php
/**
 * DEXPAY SQL Uninstall
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

$sql = [];

// Drop dexpay_sessions table
$sql[] = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'dexpay_sessions`;';

foreach ($sql as $query) {
    Db::getInstance()->execute($query);
}

return true;
