<!DOCTYPE html>
<html>
<head>
    <title>Tugas Logika Bayu Safitri</title>
</head>
<body>

    <h1>Tugas Logika Bayu Safitri</h1>

<pre>
<?php
$n = 12;

for ($i = 1; $i <= $n; $i++) {
    for ($j = $i; $j < $n; $j++) {
        echo "  ";
    }
    for ($k = 1; $k <= (2 * $i - 1); $k++) {
        echo "* ";
    }
    echo "<br>";
}

for ($i = $n - 1; $i >= 1; $i--) {
    for ($j = $n; $j > $i; $j--) {
        echo "  ";
    }
    for ($k = 1; $k <= (2 * $i - 1); $k++) {
        echo "* ";
    }
    echo "<br>";
}
?>
</pre>

</body>
</html>