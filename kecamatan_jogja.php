<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kecamatan di Kota Yogyakarta</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #0d1117;
            color: #c9d1d9;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #00ff88;
            margin-top: 40px;
            font-size: 26px;
            letter-spacing: 1px;
            text-shadow: 0 0 10px #00ff88;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 40px auto;
            background-color: #161b22;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.2);
            transition: 0.3s;
        }

        th, td {
            padding: 12px 16px;
            text-align: center;
            border: 1px solid #30363d;
        }

        th {
            background-color: #00ff88;
            color: #0d1117;
            font-size: 16px;
            letter-spacing: 0.5px;
            text-shadow: none;
        }

        tr:nth-child(even) {
            background-color: #1c2128;
        }

        tr:hover {
            background-color: #00ff8855;
            transition: 0.3s;
        }

        td {
            font-size: 15px;
            color: #d1d5da;
        }

        footer {
            text-align: center;
            padding: 15px;
            color: #00ff88;
            font-size: 13px;
            margin-top: 20px;
            text-shadow: 0 0 10px #00ff88;
        }
    </style>
</head>
<body>
<h2> Daftar Kecamatan di Kota Yogyakarta</h2>
<?php
$kecamatan = array(
    array("nama" => "Gedongtengen", "lat" => -7.7929, "lon" => 110.3658),
    array("nama" => "Jetis", "lat" => -7.7816, "lon" => 110.3632),
    array("nama" => "Danurejan", "lat" => -7.7940, "lon" => 110.3720),
    array("nama" => "Gondokusuman", "lat" => -7.7822, "lon" => 110.3823),
    array("nama" => "Kraton", "lat" => -7.8130, "lon" => 110.3644),
    array("nama" => "Mergangsan", "lat" => -7.8142, "lon" => 110.3728),
    array("nama" => "Umbulharjo", "lat" => -7.8203, "lon" => 110.3871),
    array("nama" => "Wirobrajan", "lat" => -7.8018, "lon" => 110.3569),
    array("nama" => "Tegalrejo", "lat" => -7.7794, "lon" => 110.3521),
    array("nama" => "Ngampilan", "lat" => -7.8013, "lon" => 110.3578),
    array("nama" => "Pakualaman", "lat" => -7.8027, "lon" => 110.3743),
    array("nama" => "Gondomanan", "lat" => -7.7997, "lon" => 110.3672),
    array("nama" => "Mantrijeron", "lat" => -7.8235, "lon" => 110.3641)
);

echo "<table>";
echo "<tr><th>No</th><th>Nama Kecamatan</th><th>Latitude</th><th>Longitude</th></tr>";
$no = 1;
foreach ($kecamatan as $data) {
    echo "<tr>";
    echo "<td>$no</td>";
    echo "<td>{$data['nama']}</td>";
    echo "<td>{$data['lat']}</td>";
    echo "<td>{$data['lon']}</td>";
    echo "</tr>";
    $no++;
}
echo "</table>";
?>
</body>
</html>
