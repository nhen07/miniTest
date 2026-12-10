<?php
abstract class Payment{
    abstract public function pay($amount);
}
class VisaPayment extends Payment{
    public function pay($amount){
        echo "Đã thanh toán thành công $amount bằng Visa <br>";
    }
}
class MomoPayment extends Payment{
    public function pay($amount){
        echo "Đã thanh toán thành công $amount bằng Momo <br>";
    }
}
class PaypalPayment extends Payment{
    public function pay($amount){
        echo "Đã thanh toán thành công $amount bằng Paypal <br>";
    }
}
?>
