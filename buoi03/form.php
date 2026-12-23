<?php
session_start();
require __DIR__ . '/validation.php';

$dsPhong = ['Phòng A101', 'Phòng A102', 'Phòng B201', 'Phòng B202'];
$dsMucDo = ['Nhẹ', 'Trung bình', 'Nghiêm trọng'];

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

$data = ['ho_ten'=>'','ma_so'=>'','email'=>'','phong'=>'','thiet_bi'=>'','muc_do'=>'','mo_ta'=>''];
$err = [];
$thanhCong = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Phiên làm việc không hợp lệ. Vui lòng tải lại trang.');
    }
    [$data, $err] = kiem_tra_bao_hong($_POST, $dsPhong, $dsMucDo);
    if (!$err) {
        $thanhCong = true; // Chưa lưu CSDL theo yêu cầu bài tập
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}
function loi(array $err, string $k): string {
    return isset($err[$k]) ? '<span class="loi">' . e($err[$k]) . '</span>' : '';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Báo hỏng thiết bị</title>
<style>
body{font-family:Arial,sans-serif;max-width:600px;margin:30px auto;padding:0 16px;line-height:1.5}
label{display:block;margin-top:12px;font-weight:bold}
input[type=text],input[type=email],select,textarea{width:100%;padding:8px;box-sizing:border-box}
.loi{color:#c0392b;font-size:14px;font-weight:normal}
.ok{background:#e8f6ec;border:1px solid #2e8b57;padding:12px}
button{margin-top:16px;padding:10px 20px}
</style>
</head>
<body>
<h1>Báo hỏng thiết bị</h1>
<?php if ($thanhCong): ?>
  <div class="ok">
    <p><strong>Đã ghi nhận báo cáo</strong> (chưa lưu cơ sở dữ liệu).</p>
    <ul>
      <?php foreach ($data as $k => $v): ?>
        <li><?= e($k) ?>: <?= nl2br(e($v)) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" action="" novalidate>
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

  <label for="ho_ten">Họ tên *</label>
  <input type="text" id="ho_ten" name="ho_ten" maxlength="50" value="<?= e($thanhCong ? '' : $data['ho_ten']) ?>">
  <?= loi($err, 'ho_ten') ?>

  <label for="ma_so">Mã số sinh viên *</label>
  <input type="text" id="ma_so" name="ma_so" maxlength="12" value="<?= e($thanhCong ? '' : $data['ma_so']) ?>">
  <?= loi($err, 'ma_so') ?>

  <label for="email">Email *</label>
  <input type="email" id="email" name="email" maxlength="100" value="<?= e($thanhCong ? '' : $data['email']) ?>">
  <?= loi($err, 'email') ?>

  <label for="phong">Phòng *</label>
  <select id="phong" name="phong">
    <option value="">-- Chọn phòng --</option>
    <?php foreach ($dsPhong as $p): ?>
      <option value="<?= e($p) ?>" <?= (!$thanhCong && $data['phong'] === $p) ? 'selected' : '' ?>><?= e($p) ?></option>
    <?php endforeach; ?>
  </select>
  <?= loi($err, 'phong') ?>

  <label for="thiet_bi">Tên thiết bị *</label>
  <input type="text" id="thiet_bi" name="thiet_bi" maxlength="100" value="<?= e($thanhCong ? '' : $data['thiet_bi']) ?>">
  <?= loi($err, 'thiet_bi') ?>

  <label>Mức độ *</label>
  <?php foreach ($dsMucDo as $m): ?>
    <label style="font-weight:normal;display:inline-block;margin-right:12px">
      <input type="radio" name="muc_do" value="<?= e($m) ?>" <?= (!$thanhCong && $data['muc_do'] === $m) ? 'checked' : '' ?>> <?= e($m) ?>
    </label>
  <?php endforeach; ?>
  <?= loi($err, 'muc_do') ?>

  <label for="mo_ta">Mô tả sự cố *</label>
  <textarea id="mo_ta" name="mo_ta" rows="5" maxlength="500"><?= e($thanhCong ? '' : $data['mo_ta']) ?></textarea>
  <?= loi($err, 'mo_ta') ?>

  <button type="submit">Gửi báo cáo</button>
</form>
</body>
</html>
