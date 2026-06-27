<?php
$ism = $_POST["ism"];
$raqam = $_POST["raqam"];
$ovqat = $_POST["ovqat"];
$manzil = $_POST["manzil"];


$token = "8761732736:AAHfl1dFKH8rAAVf2ElahJ3NwZtLmxYGmfM";


$admin_id = "7949256251";

$text = "Sizga yangi xabar keldi\n";
$text .= "Mijoz ismi: $ism \n";
$text .= "Mijoz raqami: $raqam \n";
$text .= "Mijoz manzili: $manzil \n";

$text .= "Buyurtma: $ovqat \n";

file_get_contents(
    "https://api.telegram.org/bot$token/sendMessage?chat_id=$admin_id&text=".urlencode($text)
);




echo "zor";









?>