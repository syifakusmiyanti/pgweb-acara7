<!-- url -->
 <?php
$nama = $_GET['nama'];
$alamat = $_GET['alamat'];
echo "Nama gunung adalah Gunung $nama beralamat di $alamat";
?>
<br><br>

<!-- form -->
 <html>
<body>
Selamat datang <?php echo $_POST["nama"]; ?>.<br/>
Umur anda <?php echo $_POST["umur"]; ?> tahun.
</body>
</html>
