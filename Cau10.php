<?php
function tbc($arr) {
    if (count($arr) == 0) return 0;
    $tong = array_sum($arr);
    return $tong / count($arr);
}
$mang = [2, 4, 6, 8, 10];
echo "Trung bình cộng = " . tbc($mang); 
?>
