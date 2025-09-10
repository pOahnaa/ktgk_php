<?php
function gptb2($a, $b, $c) {
    if ($a == 0) {
        if ($b == 0) {
            return $c == 0 ? "Phương trình vô số nghiệm" : "Phương trình vô nghiệm";
        } else {
            return "Nghiệm x = " . (-$c / $b);
        }
    }
    $delta = $b * $b - 4 * $a * $c;
    if ($delta < 0) {
        return "Phương trình vô nghiệm";
    } elseif ($delta == 0) {
        return "Nghiệm kép x = " . (-$b / (2 * $a));
    } else {
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        return "Có 2 nghiệm: x1 = $x1, x2 = $x2";
    }
}
echo gptb2(1, 2, 1); 
?>
