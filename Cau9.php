<pre>

<?php
function printEmptyRect($rows = 5, $cols = 7) {
    $isCli = (php_sapi_name() === 'cli');
    $nl = $isCli ? PHP_EOL : '<br>';
    $space = $isCli ? ' ' : '&nbsp;';

    for ($r = 1; $r <= $rows; $r++) {
        for ($c = 1; $c <= $cols; $c++) {
            if ($r === 1 || $r === $rows || $c === 1 || $c === $cols) {
                echo '*';
            } else {
               
                echo $space;
            }
        }
      
        echo $nl;
    }
}


printEmptyRect();


?>
</pre>