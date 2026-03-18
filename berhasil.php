<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CGV - Completed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="tengah">
    <div class="card">
        <h1 style="color: white; margin: 0px;">Order confirmed!</h1>
        <h4 style="color: white; font-weight: 200;">Thank you for using CGV and enjoy the movie</h4>
        <form action="invoice.php" method="POST">
            <input type="hidden" name="nama" value="<?php echo $_POST['nama']; ?>">
            <input type="hidden" name="email" value="<?php echo $_POST['email']; ?>">
            <input type="hidden" name="judul" value="<?php echo $_POST['judul']; ?>">
            <input type="hidden" name="jumlah" value="<?php echo $_POST['jumlah']; ?>">
            <input type="hidden" name="huruf" value="<?php echo $_POST['huruf']; ?>">
            <input type="hidden" name="angka" value="<?php echo $_POST['angka']; ?>">
            <input type="hidden" name="cara" value="<?php echo $_POST['cara']; ?>">
            <button type="submit" class="Btn" style="margin:0px">Order Details</button>
        </form>
    </div>
    </div>
</body>
</html>