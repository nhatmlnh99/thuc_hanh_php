<?php
$danhSach = [
    ['name' => 'Nguyễn Văn An',  'class' => 'CNTT01', 'a11' => 8.5, 'a12' => 9.0, 'a2' => 8.0],
    ['name' => 'Trần Thị Bình',  'class' => 'CNTT01', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.5],
    ['name' => 'Lê Hoàng Cường', 'class' => 'CNTT02', 'a11' => 5.0, 'a12' => 6.0, 'a2' => 5.5],
    ['name' => 'Phạm Thu Dung',  'class' => 'CNTT02', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 9.5],
    ['name' => 'Hoàng Minh Đức', 'class' => 'CNTT03', 'a11' => 4.0, 'a12' => 5.0, 'a2' => 3.5],
];
function tinhDiemTongKet($a11, $a12, $a2)
{
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

function phanLoai($diem)
{
    if ($diem >= 8) {
        return 'Giỏi';
    } elseif ($diem >= 6.5) {
        return 'Khá';
    } elseif ($diem >= 5) {
        return 'Trung bình';
    }
    return 'Yếu';
}

function e($chuoi)
{
    return htmlspecialchars((string) $chuoi, ENT_QUOTES, 'UTF-8');
}

$duLieu = ['name' => '', 'class' => '', 'a11' => '', 'a12' => '', 'a2' => ''];
$loi = [];
$ketQua = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($duLieu as $key => $value) {
        $nhap = $_POST[$key] ?? '';
        $duLieu[$key] = is_string($nhap) ? trim($nhap) : '';
    }

    if ($duLieu['name'] === '') {
        $loi['name'] = 'Vui lòng nhập tên.';
    } elseif (!preg_match('/^[\p{L}\p{M} ]{2,50}$/u', $duLieu['name'])) {
        $loi['name'] = 'Tên chỉ gồm chữ cái và khoảng trắng (2-50 ký tự).';
    }

    if ($duLieu['class'] === '') {
        $loi['class'] = 'Vui lòng nhập lớp.';
    } elseif (!preg_match('/^[\p{L}\p{M}\p{N} ._-]{1,20}$/u', $duLieu['class'])) {
        $loi['class'] = 'Lớp không hợp lệ (tối đa 20 ký tự).';
    }

    $diemSo = [];
    foreach (['a11' => 'A11', 'a12' => 'A12', 'a2' => 'A2'] as $key => $nhan) {
        $giaTri = str_replace(',', '.', $duLieu[$key]); // cho phép nhập 7,5

        if ($giaTri === '') {
            $loi[$key] = "Vui lòng nhập điểm $nhan.";
        } elseif (!is_numeric($giaTri)) {
            $loi[$key] = "Điểm $nhan phải là số.";
        } elseif ($giaTri < 0 || $giaTri > 10) {
            $loi[$key] = "Điểm $nhan phải từ 0 đến 10.";
        } else {
            $diemSo[$key] = (float) $giaTri;
        }
    }

    if (empty($loi)) {
        $tongKet = tinhDiemTongKet($diemSo['a11'], $diemSo['a12'], $diemSo['a2']);
        $ketQua = [
            'name'     => $duLieu['name'],
            'tongKet'  => $tongKet,
            'phanLoai' => phanLoai($tongKet),
        ];
        $duLieu = array_fill_keys(array_keys($duLieu), '');
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 8px; text-align: center; }
        th { background: #eee; }
        label { display: inline-block; width: 100px; }
        .loi { color: red; font-size: 14px; }
        .ketqua { border: 1px solid green; padding: 0 15px; margin-top: 15px; }
    </style>
</head>
<body>

    <h2>Danh sách sinh viên</h2>
    <table>
        <tr>
            <th>STT</th><th>Tên</th><th>Lớp</th>
            <th>A11 (30%)</th><th>A12 (30%)</th><th>A2 (40%)</th>
            <th>Tổng kết</th><th>Phân loại</th>
        </tr>
        <?php foreach ($danhSach as $i => $sv): ?>
            <?php $tk = tinhDiemTongKet($sv['a11'], $sv['a12'], $sv['a2']); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($sv['name']) ?></td>
                <td><?= e($sv['class']) ?></td>
                <td><?= $sv['a11'] ?></td>
                <td><?= $sv['a12'] ?></td>
                <td><?= $sv['a2'] ?></td>
                <td><?= $tk ?></td>
                <td><?= phanLoai($tk) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Nhập thông tin sinh viên</h2>
    <form method="post" action="">
        <?php
        $truong = [
            'name'  => 'Tên',
            'class' => 'Lớp',
            'a11'   => 'Điểm A11',
            'a12'   => 'Điểm A12',
            'a2'    => 'Điểm A2',
        ];
        foreach ($truong as $key => $nhan):
        ?>
            <p>
                <label for="<?= $key ?>"><?= $nhan ?>:</label>
                <input type="text" id="<?= $key ?>" name="<?= $key ?>" value="<?= e($duLieu[$key]) ?>">
                <span class="loi"><?= e($loi[$key] ?? '') ?></span>
            </p>
        <?php endforeach; ?>
        <button type="submit">Xem kết quả</button>
    </form>

    <?php if ($ketQua !== null): ?>
        <div class="ketqua">
            <h3>Kết quả</h3>
            <p><b>Tên:</b> <?= e($ketQua['name']) ?></p>
            <p><b>Điểm tổng kết:</b> <?= $ketQua['tongKet'] ?></p>
            <p><b>Phân loại:</b> <?= $ketQua['phanLoai'] ?></p>
        </div>
    <?php endif; ?>

</body>
</html>