<?php
// 1. Hàm tính điểm tổng kết học phần
function tinhDiemTongKet($a11, $a12, $a2) {
    return round(($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4), 2);
}

// 2. Hàm phân loại kết quả của sinh viên
function phanLoaiSinhVien($diemTongKet) {
    if ($diemTongKet >= 8) {
        return "Giỏi";
    } elseif ($diemTongKet >= 6.5) {
        return "Khá";
    } elseif ($diemTongKet >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

// 3. Tạo mảng gồm 5 sinh viên
$danhSachSinhVien = [
    [
        "name"  => "Nguyễn Văn An",
        "class" => "CNTT1",
        "a11"   => 8.5,
        "a12"   => 8.0,
        "a2"    => 9.0
    ],
    [
        "name"  => "Trần Thị Bình",
        "class" => "CNTT2",
        "a11"   => 7.0,
        "a12"   => 6.5,
        "a2"    => 7.5
    ],
    [
        "name"  => "Lê Hoàng Cường",
        "class" => "CNTT1",
        "a11"   => 5.5,
        "a12"   => 6.0,
        "a2"    => 5.0
    ],
    [
        "name"  => "Phạm Minh Dung",
        "class" => "CNTT3",
        "a11"   => 4.0,
        "a12"   => 4.5,
        "a2"    => 3.5
    ],
    [
        "name"  => "Hoàng Thị Em",
        "class" => "CNTT2",
        "a11"   => 9.0,
        "a12"   => 8.5,
        "a2"    => 8.0
    ]
];

// 4. Xử lý Form và Validate dữ liệu (Yêu cầu 2)
$errors = [];
$ketQuaForm = null;

// Lưu giá trị người dùng đã nhập để giữ lại trên form nếu có lỗi
$input = [
    "name"  => "",
    "class" => "",
    "a11"   => "",
    "a12"   => "",
    "a2"    => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input["name"]  = trim($_POST["name"] ?? "");
    $input["class"] = trim($_POST["class"] ?? "");
    $input["a11"]   = trim($_POST["a11"] ?? "");
    $input["a12"]   = trim($_POST["a12"] ?? "");
    $input["a2"]    = trim($_POST["a2"] ?? "");

    // Validate tên
    if ($input["name"] === "") {
        $errors["name"] = "Vui lòng nhập họ tên sinh viên.";
    }

    // Validate lớp
    if ($input["class"] === "") {
        $errors["class"] = "Vui lòng nhập tên lớp.";
    }

    // Hàm phụ kiểm tra điểm hợp lệ (phải là số từ 0 đến 10)
    $cacMon = ["a11" => "Điểm A11", "a12" => "Điểm A12", "a2" => "Điểm A2"];
    foreach ($cacMon as $key => $label) {
        if ($input[$key] === "") {
            $errors[$key] = "Vui lòng nhập $label.";
        } elseif (!is_numeric($input[$key]) || $input[$key] < 0 || $input[$key] > 10) {
            $errors[$key] = "$label phải là số trong khoảng từ 0 đến 10.";
        }
    }

    // Nếu không có lỗi -> tính điểm và phân loại
    if (empty($errors)) {
        $diemTK = tinhDiemTongKet((float)$input["a11"], (float)$input["a12"], (float)$input["a2"]);
        $xepLoai = phanLoaiSinhVien($diemTK);

        $ketQuaForm = [
            "name"     => $input["name"],
            "class"    => $input["class"],
            "diem_tk"  => $diemTK,
            "xep_loai" => $xepLoai
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.6; }
        h2 { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #f4f4f4; }
        td:first-child { text-align: left; }
        .form-container { max-width: 500px; padding: 20px; border: 1px solid #ddd; border-radius: 6px; background: #fafafa; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        .error { color: red; font-size: 13px; margin-top: 4px; }
        button { padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #218838; }
        .result-box { margin-top: 20px; padding: 15px; background-color: #e9f7ef; border: 1px solid #28a745; border-radius: 6px; }
    </style>
</head>
<body>

    <!-- YÊU CẦU 1: IN THÔNG TIN 5 SINH VIÊN -->
    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>Họ và tên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($danhSachSinhVien as $sv): 
                $diemTK = tinhDiemTongKet($sv["a11"], $sv["a12"], $sv["a2"]);
                $phanLoai = phanLoaiSinhVien($diemTK);
            ?>
            <tr>
                <td><?= htmlspecialchars($sv["name"]) ?></td>
                <td><?= htmlspecialchars($sv["class"]) ?></td>
                <td><?= $sv["a11"] ?></td>
                <td><?= $sv["a12"] ?></td>
                <td><?= $sv["a2"] ?></td>
                <td><strong><?= $diemTK ?></strong></td>
                <td><?= $phanLoai ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- YÊU CẦU 2: FORM NHẬP THÔNG TIN SINH VIÊN -->
    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
    <div class="form-container">
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Họ và tên:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($input["name"]) ?>">
                <?php if (!empty($errors["name"])): ?>
                    <div class="error"><?= $errors["name"] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="class">Lớp:</label>
                <input type="text" id="class" name="class" value="<?= htmlspecialchars($input["class"]) ?>">
                <?php if (!empty($errors["class"])): ?>
                    <div class="error"><?= $errors["class"] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a11">Điểm A11 (30%):</label>
                <input type="text" id="a11" name="a11" value="<?= htmlspecialchars($input["a11"]) ?>">
                <?php if (!empty($errors["a11"])): ?>
                    <div class="error"><?= $errors["a11"] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a12">Điểm A12 (30%):</label>
                <input type="text" id="a12" name="a12" value="<?= htmlspecialchars($input["a12"]) ?>">
                <?php if (!empty($errors["a12"])): ?>
                    <div class="error"><?= $errors["a12"] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a2">Điểm A2 (40%):</label>
                <input type="text" id="a2" name="a2" value="<?= htmlspecialchars($input["a2"]) ?>">
                <?php if (!empty($errors["a2"])): ?>
                    <div class="error"><?= $errors["a2"] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit">Tính điểm & Phân loại</button>
        </form>

        <!-- HIỂN THỊ KẾT QUẢ SAU KHI SUBMIT HỢP LỆ -->
        <?php if ($ketQuaForm !== null): ?>
            <div class="result-box">
                <h3>Kết quả sinh viên</h3>
                <p><strong>Họ và tên:</strong> <?= htmlspecialchars($ketQuaForm["name"]) ?></p>
                <p><strong>Điểm tổng kết:</strong> <?= $ketQuaForm["diem_tk"] ?></p>
                <p><strong>Phân loại:</strong> <?= $ketQuaForm["xep_loai"] ?></p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>