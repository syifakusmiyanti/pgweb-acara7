<html>
<body>
    <?php
    $hari = date("D");

    if ($hari == "Mon")
        echo "Awal minggu, waktunya semangat kerja!";
    elseif ($hari == "Wed")
        echo "Sudah pertengahan minggu, tetap semangat!";
    else
        echo "Akhir minggu makin dekat, jangan menyerah!";
    ?>
</body>
</html>



