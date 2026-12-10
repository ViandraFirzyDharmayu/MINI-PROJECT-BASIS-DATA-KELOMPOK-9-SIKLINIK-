<?php
define('APP_NAME', 'SiKlinik');
define('TANGGAL_ACUAN', '2026-11-13');
define('MODE_DEMO', true);

function tanggalAcuan(): string {
    return MODE_DEMO ? TANGGAL_ACUAN : date('Y-m-d');
}
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function rupiah($value): string {
    return 'Rp' . number_format((float)$value, 0, ',', '.');
}
function tanggalID($value, bool $withYear = true): string {
    if (!$value) return '-';
    $months = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $ts = strtotime($value);
    $result = date('d', $ts) . ' ' . $months[(int)date('n', $ts)];
    return $withYear ? $result . ' ' . date('Y', $ts) : $result;
}
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type'=>$type, 'message'=>$message];
}
function getFlash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function validDate(string $date): bool {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}
