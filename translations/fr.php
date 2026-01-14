<?php
/**
 * DEXPAY French Translations
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

global $_MODULE;
$_MODULE = [];

// Main module
$_MODULE['<{dexpay}prestashop>dexpay_c78b54a4a59a9f3c99fa1db6bfdc68b4'] = 'DEXPAY - Mobile Money & Paiements par Carte';
$_MODULE['<{dexpay}prestashop>dexpay_d45f1c5b34ce0c6ea1b2c3d6f4e5a9b7'] = 'Acceptez les paiements Mobile Money (Wave, Orange Money, MTN, Moov) et les paiements par Carte avec DEXPAY.';
$_MODULE['<{dexpay}prestashop>dexpay_f8e7b9c3a2d1e4f6g7h8i9j0k1l2m3n4'] = 'Êtes-vous sûr de vouloir désinstaller DEXPAY ?';
$_MODULE['<{dexpay}prestashop>dexpay_a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6'] = 'Les identifiants API doivent être configurés avant d\'utiliser ce module.';

// Configuration
$_MODULE['<{dexpay}prestashop>dexpay_conf_1'] = 'Paramètres enregistrés avec succès.';
$_MODULE['<{dexpay}prestashop>dexpay_conf_2'] = 'Configuration DEXPAY';
$_MODULE['<{dexpay}prestashop>dexpay_conf_3'] = 'Mode Sandbox';
$_MODULE['<{dexpay}prestashop>dexpay_conf_4'] = 'Activez le mode sandbox pour les tests. Aucun prélèvement réel ne sera effectué.';
$_MODULE['<{dexpay}prestashop>dexpay_conf_5'] = 'Oui';
$_MODULE['<{dexpay}prestashop>dexpay_conf_6'] = 'Non';
$_MODULE['<{dexpay}prestashop>dexpay_conf_7'] = 'Client paie les frais';
$_MODULE['<{dexpay}prestashop>dexpay_conf_8'] = 'Lorsque activé, les frais de transaction seront ajoutés au total du client.';
$_MODULE['<{dexpay}prestashop>dexpay_conf_9'] = 'Clé API Production';
$_MODULE['<{dexpay}prestashop>dexpay_conf_10'] = 'Votre clé API de production (pk_live_xxx)';
$_MODULE['<{dexpay}prestashop>dexpay_conf_11'] = 'Secret API Production';
$_MODULE['<{dexpay}prestashop>dexpay_conf_12'] = 'Votre secret API de production (sk_live_xxx)';
$_MODULE['<{dexpay}prestashop>dexpay_conf_13'] = 'Clé API Sandbox';
$_MODULE['<{dexpay}prestashop>dexpay_conf_14'] = 'Votre clé API sandbox (pk_test_xxx)';
$_MODULE['<{dexpay}prestashop>dexpay_conf_15'] = 'Secret API Sandbox';
$_MODULE['<{dexpay}prestashop>dexpay_conf_16'] = 'Votre secret API sandbox (sk_test_xxx)';
$_MODULE['<{dexpay}prestashop>dexpay_conf_17'] = 'Secret Webhook';
$_MODULE['<{dexpay}prestashop>dexpay_conf_18'] = 'Secret pour la vérification de signature des webhooks';
$_MODULE['<{dexpay}prestashop>dexpay_conf_19'] = 'Mode Debug';
$_MODULE['<{dexpay}prestashop>dexpay_conf_20'] = 'Activer la journalisation de débogage. Les logs sont stockés dans /var/logs/';
$_MODULE['<{dexpay}prestashop>dexpay_conf_21'] = 'Enregistrer';

// Status
$_MODULE['<{dexpay}prestashop>status_1'] = 'Statut DEXPAY';
$_MODULE['<{dexpay}prestashop>status_2'] = 'Mode :';
$_MODULE['<{dexpay}prestashop>status_3'] = 'Sandbox';
$_MODULE['<{dexpay}prestashop>status_4'] = 'Production';
$_MODULE['<{dexpay}prestashop>status_5'] = 'Identifiants API :';
$_MODULE['<{dexpay}prestashop>status_6'] = 'Configuré';
$_MODULE['<{dexpay}prestashop>status_7'] = 'Non Configuré';
$_MODULE['<{dexpay}prestashop>status_8'] = 'Devise :';
$_MODULE['<{dexpay}prestashop>status_9'] = 'Supportée';
$_MODULE['<{dexpay}prestashop>status_10'] = 'Non Supportée';
$_MODULE['<{dexpay}prestashop>status_11'] = 'URL Webhook :';
$_MODULE['<{dexpay}prestashop>status_12'] = 'Copié dans le presse-papiers !';
$_MODULE['<{dexpay}prestashop>status_13'] = 'La devise de votre boutique n\'est pas supportée. Veuillez changer pour XOF, XAF ou GNF dans';
$_MODULE['<{dexpay}prestashop>status_14'] = 'les paramètres de localisation';
$_MODULE['<{dexpay}prestashop>status_15'] = 'Liens Utiles';
$_MODULE['<{dexpay}prestashop>status_16'] = 'Tableau de bord DEXPAY';
$_MODULE['<{dexpay}prestashop>status_17'] = 'Documentation';
$_MODULE['<{dexpay}prestashop>status_18'] = 'Contacter le Support';

// Payment
$_MODULE['<{dexpay}prestashop>payment_1'] = 'Payer avec Mobile Money ou Carte';
$_MODULE['<{dexpay}prestashop>payment_2'] = 'Payez en toute sécurité avec Mobile Money ou Carte via DEXPAY.';
$_MODULE['<{dexpay}prestashop>payment_3'] = 'Méthodes de Paiement Acceptées :';

// Validation
$_MODULE['<{dexpay}prestashop>validation_1'] = 'Ce mode de paiement n\'est pas disponible.';
$_MODULE['<{dexpay}prestashop>validation_2'] = 'Devise non supportée. Veuillez utiliser XOF, XAF ou GNF.';
$_MODULE['<{dexpay}prestashop>validation_3'] = 'Commande de %d articles';
$_MODULE['<{dexpay}prestashop>validation_4'] = 'Impossible de créer la session de paiement.';
$_MODULE['<{dexpay}prestashop>validation_5'] = 'Impossible d\'obtenir l\'URL de paiement.';

// Return
$_MODULE['<{dexpay}prestashop>return_1'] = 'Merci pour votre paiement !';
$_MODULE['<{dexpay}prestashop>return_2'] = 'Référence de commande :';
$_MODULE['<{dexpay}prestashop>return_3'] = 'Total Payé :';
$_MODULE['<{dexpay}prestashop>return_4'] = 'Statut :';
$_MODULE['<{dexpay}prestashop>return_5'] = 'Vous recevrez un email de confirmation sous peu.';
$_MODULE['<{dexpay}prestashop>return_6'] = 'Votre paiement n\'a pas été complété. Veuillez réessayer ou choisir un autre mode de paiement.';

// Order states
$_MODULE['<{dexpay}prestashop>orderstate_1'] = 'DEXPAY - En attente de paiement';
$_MODULE['<{dexpay}prestashop>orderstate_2'] = 'DEXPAY - Awaiting payment';
