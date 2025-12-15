<?php
require_once "config.php";

/* =======================
   THÊM NHẬT KÝ CHĂM SÓC
======================= */
if (isset($_POST['add_log'])) {
    $plant_name = $_POST['plant_name'];
    $activity = $_POST['activity'];

    $sql = "INSERT INTO plant_logs (plant_name, activity) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$plant_name, $activity]);
}

/* =======================
   XÓA NHẬT KÝ
======================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $sql = "DELETE FROM plant_logs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
}

/* =======================
   LẤY DANH SÁCH NHẬT KÝ
======================= */
$stmt = $conn->query("SELECT * FROM plant_logs ORDER BY logged_at DESC");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhật ký trồng cây</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>🌱 Nhật ký trồng cây</h1>

<form method="POST">
    <input type="text" name="plant_name" placeholder="Tên cây (VD: Cà chua, Sen đá...)" required>
    <textarea name="activity" placeholder="Hôm nay bạn đã làm gì cho cây?" required></textarea>
    <button type="submit" name="add_log">Ghi nhật ký</button>
</form>

<hr>

<?php foreach ($logs as $log): ?>
    <div class="note">
        <h3><?= htmlspecialchars($log['plant_name']) ?></h3>
        <p><?= nl2br(htmlspecialchars($log['activity'])) ?></p>
        <small><?= $log['logged_at'] ?></small><br>
        <a href="?delete=<?= $log['id'] ?>" onclick="return confirm('Xóa nhật ký này?')">
            Xóa
        </a>
    </div>
<?php endforeach; ?>

</body>
</html>
