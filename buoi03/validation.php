<?php
// Hàm dùng chung: chuẩn hóa, kiểm tra hợp lệ và mã hóa đầu ra (chống XSS)

function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Chuẩn hóa: bỏ ký tự điều khiển, cắt khoảng trắng đầu/cuối, gộp khoảng trắng thừa
function chuan_hoa(string $s, bool $nhieuDong = false): string {
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $s) ?? '';
    $s = trim($s);
    if ($nhieuDong) {
        $s = str_replace("\r\n", "\n", $s);
        return preg_replace('/[ \t]+/', ' ', $s) ?? '';
    }
    return preg_replace('/\s+/u', ' ', $s) ?? '';
}

function kiem_tra_bao_hong(array $in, array $dsPhong, array $dsMucDo): array {
    $d = [
        'ho_ten'      => chuan_hoa((string)($in['ho_ten'] ?? '')),
        'ma_so'       => strtoupper(chuan_hoa((string)($in['ma_so'] ?? ''))),
        'email'       => strtolower(chuan_hoa((string)($in['email'] ?? ''))),
        'phong'       => chuan_hoa((string)($in['phong'] ?? '')),
        'thiet_bi'    => chuan_hoa((string)($in['thiet_bi'] ?? '')),
        'muc_do'      => chuan_hoa((string)($in['muc_do'] ?? '')),
        'mo_ta'       => chuan_hoa((string)($in['mo_ta'] ?? ''), true),
    ];
    $err = [];

    $n = mb_strlen($d['ho_ten']);
    if ($n === 0) $err['ho_ten'] = 'Vui lòng nhập họ tên.';
    elseif ($n < 2 || $n > 50) $err['ho_ten'] = 'Họ tên dài từ 2 đến 50 ký tự.';
    elseif (!preg_match('/^[\p{L} .\'-]+$/u', $d['ho_ten'])) $err['ho_ten'] = 'Họ tên chỉ gồm chữ cái và khoảng trắng.';

    if ($d['ma_so'] === '') $err['ma_so'] = 'Vui lòng nhập mã số.';
    elseif (!preg_match('/^[A-Z0-9]{6,12}$/', $d['ma_so'])) $err['ma_so'] = 'Mã số gồm 6 đến 12 chữ hoặc số, không dấu.';

    if ($d['email'] === '') $err['email'] = 'Vui lòng nhập email.';
    elseif (mb_strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Email không đúng định dạng.';

    if (!in_array($d['phong'], $dsPhong, true)) $err['phong'] = 'Vui lòng chọn phòng trong danh sách.';

    $n = mb_strlen($d['thiet_bi']);
    if ($n === 0) $err['thiet_bi'] = 'Vui lòng nhập tên thiết bị.';
    elseif ($n < 2 || $n > 100) $err['thiet_bi'] = 'Tên thiết bị dài từ 2 đến 100 ký tự.';

    if (!in_array($d['muc_do'], $dsMucDo, true)) $err['muc_do'] = 'Vui lòng chọn mức độ.';

    $n = mb_strlen($d['mo_ta']);
    if ($n === 0) $err['mo_ta'] = 'Vui lòng mô tả sự cố.';
    elseif ($n < 10 || $n > 500) $err['mo_ta'] = 'Mô tả dài từ 10 đến 500 ký tự.';

    return [$d, $err];
}
