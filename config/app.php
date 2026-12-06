<?php
session_start();
require_once __DIR__ . '/database.php';

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . APP_URL . '/index.php');
        exit;
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT id, nom, prenom, email, role FROM utilisateurs WHERE id = ?");
    $stmt->execute(array($_SESSION['user_id']));
    $result = $stmt->fetch();
    return $result ? $result : null;
}

function formatMontant($montant, $devise = 'FCFA') {
    return number_format($montant, 0, ',', ' ') . ' ' . $devise;
}

function formatDate($date, $format = 'd/m/Y') {
    if (!$date) return '-';
    return date($format, strtotime($date));
}

function generateNumero($prefix) {
    return $prefix . '-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

function badgeStatut($statut) {
    $map = array(
        'en_cours'    => array('success',   'En cours'),
        'resilie'     => array('danger',    'Résilié'),
        'expire'      => array('warning',   'Expiré'),
        'paye'        => array('success',   'Payé'),
        'impaye'      => array('danger',    'Impayé'),
        'retard'      => array('danger',    'Retard'),
        'partiel'     => array('warning',   'Partiel'),
        'en_attente'  => array('secondary', 'En attente'),
        'libre'       => array('info',      'Libre'),
        'occupe'      => array('success',   'Occupé'),
        'travaux'     => array('warning',   'Travaux'),
        'actif'       => array('success',   'Actif'),
        'inactif'     => array('secondary', 'Inactif'),
        'liste_noire' => array('dark',      'Liste noire'),
    );
    $b = isset($map[$statut]) ? $map[$statut] : array('secondary', $statut);
    return "<span class='badge bg-" . $b[0] . "'>" . $b[1] . "</span>";
}

function setFlash($type, $msg) {
    $_SESSION['flash'] = array('type' => $type, 'msg' => $msg);
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}