<?php
require_once 'Xuly.php';

$amount = $_POST['amount'] ?? 0;
$method = $_POST['method'] ?? '';

if ($method == 'visa') {
    $payment = new VisaPayment();
} 
elseif ($method == 'momo') {
    $payment = new MomoPayment();
} 
elseif ($method == 'paypal') {
    $payment = new PaypalPayment();
} 
else {
    $payment = null;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-info mb-4">Kết quả thanh toán</h2>

        <div class="card p-4 shadow-sm">
            <?php
            if ($payment != null) {
                $payment->pay($amount);
            } 
            else {
                echo "Vui lòng chọn phương thức thanh toán hợp lệ!";
            }
            ?>
        </div>

        <a href="UI.php" class="btn btn-secondary mt-3">Quay lại</a>
    </div>
</body>

</html>
