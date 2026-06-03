<?php
require_once 'db.php';

$errors = [];
$success_msg = "";


if (isset($_POST['add_student'])) {
    $mssv = trim($_POST['mssv']);
    $ho_ten = trim($_POST['ho_ten']);
    $diem_php = $_POST['diem_php'];
    $diem_mysql = $_POST['diem_mysql'];
    $diem_html = $_POST['diem_html'];


    if ($mssv === "" || $ho_ten === "" || $diem_php === "" || $diem_mysql === "" || $diem_html === "") {
        $errors[] = "Vui lòng nhập đầy đủ tất cả các trường dữ liệu!";
    } else {
        $diem_php = (float)$diem_php;
        $diem_mysql = (float)$diem_mysql;
        $diem_html = (float)$diem_html;


        if ($diem_php < 0 || $diem_php > 10 || $diem_mysql < 0 || $diem_mysql > 10 || $diem_html < 0 || $diem_html > 10) {
            $errors[] = "Điểm số phải nằm trong khoảng từ 0 đến 10!";
        }
    }


    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM sinhvien WHERE mssv = ?");
        $stmt->execute([$mssv]);
        if ($stmt->fetch()) {
            $errors[] = "Mã sinh viên này đã tồn tại trong hệ thống!";
        }
    }


    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO sinhvien (mssv, ho_ten, diem_php, diem_mysql, diem_html) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$mssv, $ho_ten, $diem_php, $diem_mysql, $diem_html])) {
            $success_msg = "Thêm mới sinh viên thành công!";

            $mssv = $ho_ten = $diem_php = $diem_mysql = $diem_html = "";
        }
    }
}


if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM sinhvien WHERE id = ?");
    $stmt->execute([$id_to_delete]);
    header("Location: index.php"); 
    exit;
}


$stmt = $pdo->query("SELECT * FROM sinhvien ORDER BY id DESC");
$raw_students = $stmt->fetchAll();


$students = [];
$tong_sv = count($raw_students);
$tong_hoc_bong = 0;
$sv_gioi = 0; $sv_kha = 0; $sv_tb = 0; $sv_yeu = 0;

foreach ($raw_students as $sv) {

    $dtb = ($sv['diem_php'] * 2 + $sv['diem_mysql'] * 2 + $sv['diem_html']) / 5;
    $dtb = round($dtb, 2);


    if ($dtb >= 8) {
        $xep_loai = "Giỏi";
        $sv_gioi++;
    } elseif ($dtb >= 6.5 && $dtb < 8) {
        $xep_loai = "Khá";
        $sv_kha++;
    } elseif ($dtb >= 5 && $dtb < 6.5) {
        $xep_loai = "Trung bình";
        $sv_tb++;
    } else {
        $xep_loai = "Yếu";
        $sv_yeu++;
    }


    if ($dtb >= 8.0 && $sv['diem_php'] >= 7.0 && $sv['diem_mysql'] >= 7.0 && $sv['diem_html'] >= 7.0) {
        $hoc_bong = "<span class='badge bg-dark text-white border border-dark'>Đủ điều kiện</span>";
        $tong_hoc_bong++;
    } else {
        $hoc_bong = "<span class='badge bg-light text-dark border'>Không đủ</span>";
    }

    
    $students[] = [
        'id'         => $sv['id'],
        'mssv'       => $sv['mssv'],
        'ho_ten'     => $sv['ho_ten'],
        'diem_php'   => $sv['diem_php'],
        'diem_mysql' => $sv['diem_mysql'],
        'diem_html'  => $sv['diem_html'],
        'dtb'        => $dtb,
        'xep_loai'   => $xep_loai,
        'hoc_bong'   => $hoc_bong
    ];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Điểm Sinh Viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        body { color: #000000; }
        .card { border: 1px solid #000000 !important; }
        .table-bordered th, .table-bordered td { border: 1px solid #000000 !important; }
        input.form-control { border: 1px solid #6c757d; color: #000; }
        input.form-control:focus { border-color: #000; box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.15); }
    </style>
</head>
<body class="bg-white">
<div class="container my-5">
    <h1 class="text-center mb-5 text-dark fw-bold" style="letter-spacing: 1px;">QUẢN LÝ ĐIỂM SINH VIÊN</h1>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-light border border-dark text-dark square rounded-0">
            <ul class="m-0 fw-bold">
                <?php foreach($errors as $error) echo "<li>" . htmlspecialchars($error) . "</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <?php if($success_msg !== ""): ?>
        <div class="alert alert-light border border-dark text-dark fw-bold square rounded-0">✓ <?= htmlspecialchars($success_msg) ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card rounded-0">
                <div class="card-header bg-dark text-white rounded-0"><h5 class="mb-0 py-1 fw-bold">Thêm Sinh Viên Mới</h5></div>
                <div class="card-body">
                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mã sinh viên</label>
                            <input type="text" name="mssv" class="form-control rounded-0" value="<?= isset($mssv) ? htmlspecialchars($mssv) : '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ tên</label>
                            <input type="text" name="ho_ten" class="form-control rounded-0" value="<?= isset($ho_ten) ? htmlspecialchars($ho_ten) : '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Điểm PHP</label>
                            <input type="number" step="0.1" name="diem_php" class="form-control rounded-0" value="<?= isset($diem_php) ? htmlspecialchars($diem_php) : '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Điểm MySQL</label>
                            <input type="number" step="0.1" name="diem_mysql" class="form-control rounded-0" value="<?= isset($diem_mysql) ? htmlspecialchars($diem_mysql) : '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Điểm HTML/CSS</label>
                            <input type="number" step="0.1" name="diem_html" class="form-control rounded-0" value="<?= isset($diem_html) ? htmlspecialchars($diem_html) : '' ?>">
                        </div>
                        <button type="submit" name="add_student" class="btn btn-dark w-100 rounded-0 fw-bold">Thêm Sinh Viên</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card rounded-0 mb-4">
                <div class="card-header bg-dark text-white rounded-0"><h5 class="mb-0 py-1 fw-bold">Danh Sách Điểm Sinh Viên</h5></div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-bordered table-striped m-0 align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>MSSV</th>
                                <th class="text-start">Họ Tên</th>
                                <th>PHP</th>
                                <th>MySQL</th>
                                <th>HTML</th>
                                <th class="fw-bold">ĐTB</th>
                                <th>Xếp Loại</th>
                                <th>Học Bổng</th>
                                <th>Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($tong_sv == 0): ?>
                                <tr><td colspan="9" class="text-center py-4 text-secondary">Chưa có sinh viên nào trong danh sách.</td></tr>
                            <?php else: ?>
                                <?php foreach($students as $sv): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($sv['mssv']) ?></td>
                                        <td class="text-start fw-bold"><?= htmlspecialchars($sv['ho_ten']) ?></td>
                                        <td><?= htmlspecialchars($sv['diem_php']) ?></td>
                                        <td><?= htmlspecialchars($sv['diem_mysql']) ?></td>
                                        <td><?= htmlspecialchars($sv['diem_html']) ?></td>
                                        <td class="fw-bold"><?= $sv['dtb'] ?></td>
                                        <td><?= htmlspecialchars($sv['xep_loai']) ?></td>
                                        <td><?= $sv['hoc_bong'] ?></td>
                                        <td>
                                            <a href="index.php?delete_id=<?= $sv['id'] ?>" class="btn btn-sm btn-outline-dark rounded-0 fw-bold" onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này không?')">Xóa</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card rounded-0">
                <div class="card-header bg-dark text-white rounded-0"><h5 class="mb-0 py-1 fw-bold">Bảng Thống Kê Tổng Hợp</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6 class="fw-bold border-bottom pb-1 mb-2">Thống kê số lượng học lực:</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Tổng số sinh viên <span class="badge bg-dark text-white rounded-0"><?= $tong_sv ?></span></li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Sinh viên Giỏi <span class="badge bg-secondary text-white rounded-0"><?= $sv_gioi ?></span></li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Sinh viên Khá <span class="badge bg-secondary text-white rounded-0"><?= $sv_kha ?></span></li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Sinh viên Trung bình <span class="badge bg-secondary text-white rounded-0"><?= $sv_tb ?></span></li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">Sinh viên Yếu <span class="badge bg-secondary text-white rounded-0"><?= $sv_yeu ?></span></li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 fw-bold border-top border-dark">Tổng SV có học bổng <span class="badge bg-dark text-white rounded-0"><?= $tong_hoc_bong ?></span></li>
                            </ul>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="fw-bold border-bottom pb-1 mb-2">Thống kê điểm số môn học:</h6>
                            <table class="table table-sm table-bordered mt-2 text-center align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Môn học</th>
                                        <th>Cao nhất</th>
                                        <th>Thấp nhất</th>
                                        <th class="fw-bold">Điểm TB</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $mon_hoc_list = ['diem_php' => 'PHP', 'diem_mysql' => 'MySQL', 'diem_html' => 'HTML/CSS'];
                                    foreach($mon_hoc_list as $key => $name):
                                        if($tong_sv > 0) {
                                            $array_diem = array_column($students, $key);
                                            $max_diem = max($array_diem);
                                            $min_diem = min($array_diem);
                                            $avg_diem = round(array_sum($array_diem) / $tong_sv, 2);
                                        } else {
                                            $max_diem = $min_diem = $avg_diem = 0;
                                        }
                                    ?>
                                        <tr>
                                            <td class="text-start ps-2 fw-bold"><?= $name ?></td>
                                            <td><?= $max_diem ?></td>
                                            <td><?= $min_diem ?></td>
                                            <td class="fw-bold"><?= $avg_diem ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>