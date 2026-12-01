<?php
/**
 * Konfigurasi koneksi basis data dan fungsi bantu bersama.
 * Sistem Informasi Bimbel ALTO Gunung Batu - Proyek Basis Data Fase 4
 *
 * Sesuaikan empat nilai di bawah dengan pengaturan MySQL/MariaDB Anda.
 */
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'alto_bimbel';

// mysqli melempar mysqli_sql_exception untuk setiap error (perilaku bawaan PHP 8.1+)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('<h1>Koneksi basis data gagal</h1><p>' . htmlspecialchars($e->getMessage())
        . '</p><p>Periksa config/db.php dan pastikan database <code>' . DB_NAME . '</code> sudah diimpor.</p>');
}

session_start();
date_default_timezone_set('Asia/Jakarta');

// Alamat dasar aplikasi (mis. /alto) dihitung dari lokasi skrip yang sedang berjalan
const MODUL = ['siswa', 'pendaftaran', 'angsuran'];
$__dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if (in_array(basename($__dir), MODUL, true)) {
    $__dir = dirname($__dir);
}
define('BASE_URL', rtrim($__dir, '/'));

// ---------------------------------------------------------------------
// Fungsi bantu tampilan
// ---------------------------------------------------------------------

/** Escape HTML */
function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function rupiah($n): string
{
    return 'Rp' . number_format((float) $n, 0, ',', '.');
}

function tgl($d): string
{
    if (!$d) {
        return '–';
    }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    [$y, $m, $dd] = explode('-', substr($d, 0, 10));
    return (int) $dd . ' ' . $bulan[(int) $m] . ' ' . $y;
}

/** Label status berwarna */
function badge(string $status): string
{
    $kelas = [
        'AKTIF' => 'ok', 'LUNAS' => 'ok', 'SELESAI' => 'muted', 'ALUMNI' => 'muted',
        'TERDAFTAR' => 'info', 'BELUM_BAYAR' => 'warn', 'TERLAMBAT' => 'bad',
        'BERHENTI' => 'bad', 'NONAKTIF' => 'muted',
    ][$status] ?? 'muted';
    return '<span class="badge ' . $kelas . '">' . e(str_replace('_', ' ', $status)) . '</span>';
}

function flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'][] = [$tipe, $pesan];
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function selected($a, $b): string
{
    return (string) $a === (string) $b ? ' selected' : '';
}

// ---------------------------------------------------------------------
// Keamanan form: token CSRF untuk setiap POST
// ---------------------------------------------------------------------
function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function cek_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Token form tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// ---------------------------------------------------------------------
// Query bantu (selalu prepared statement)
// ---------------------------------------------------------------------

/** Jalankan query dengan parameter, kembalikan semua baris sebagai array asosiatif */
function query_all(mysqli $db, string $sql, array $params = []): array
{
    $stmt = $db->prepare($sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function query_one(mysqli $db, string $sql, array $params = []): ?array
{
    return query_all($db, $sql, $params)[0] ?? null;
}

/** INSERT/UPDATE/DELETE dengan parameter; kembalikan jumlah baris terpengaruh */
function execute(mysqli $db, string $sql, array $params = []): int
{
    $stmt = $db->prepare($sql);
    if ($params) {
        // nilai null dikirim sebagai NULL SQL oleh bind_param
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    return $stmt->affected_rows;
}

/**
 * Terjemahkan error MariaDB menjadi pesan yang dapat dibaca staf.
 * Pesan dari trigger (SIGNAL SQLSTATE '45000') ditampilkan apa adanya.
 */
function pesan_error_db(mysqli_sql_exception $e): string
{
    $kode = $e->getCode();
    $msg = $e->getMessage();
    if ($kode === 1644) {                       // SIGNAL dari trigger
        return $msg;
    }
    if ($kode === 1451) {                       // FK RESTRICT saat hapus/ubah induk
        return 'Data tidak dapat dihapus karena masih dipakai data lain (aturan RESTRICT).';
    }
    if ($kode === 1062) {
        if (str_contains($msg, 'uq_pendaftaran_siswa_kelas')) {
            return 'Siswa ini sudah pernah terdaftar di kelas tersebut.';
        }
        return 'Data yang sama sudah ada (melanggar UNIQUE).';
    }
    if ($kode === 4025 && preg_match("/CONSTRAINT `([^`]+)`/", $msg, $m)) { // CHECK MariaDB
        return 'Data melanggar aturan ' . $m[1] . '.';
    }
    if ($kode === 1452) {
        return 'Data rujukan (foreign key) tidak ditemukan.';
    }
    return 'Kesalahan basis data: ' . $msg;
}

/** Ambil string POST yang sudah di-trim; string kosong dianggap null */
function post(string $key): ?string
{
    $v = trim((string) ($_POST[$key] ?? ''));
    return $v === '' ? null : $v;
}
