<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CGV - Invoice</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <?php
    $array = [
        "nama"   => $_POST['nama'],
        "email"  => $_POST['email'],
        "judul"  => $_POST['judul'],
        "jumlah" => $_POST['jumlah'],
        "huruf"  => $_POST['huruf'],
        "angka"  => $_POST['angka'],
        "cara"   => $_POST['cara']
    ];

    if($array['judul'] == 'Avengers: Infinity War' or $array['judul'] == 'The Matrix' or $array['judul'] == 'Inception'){
        $harga = 40000;
    } else { 
        $harga = 45000;
    }

    $jumlah = $array['jumlah']; 
    $total = $harga * $jumlah;

    $isi = [
        "Nama" => $array['nama'],
        "Email" => $array['email'],
        "Film" => $array['judul'],
        "Jumlah Tiket" => $array['jumlah'],
        "Kursi" => $array['huruf'] . $array['angka'],
        "Metode Pembayaran" => $array['cara'],
        "Harga per Tiket" => "Rp".$harga,
        "Total Bayar" => "Rp".$total
    ];
    ?>

    <div class="tengah">
        <div class="cardInvo" style="color: white;">
            <h1>Movie Ticket Order Invoice</h1>

            <table class="invo">
                <?php foreach($isi as $nama => $isinya): ?>
                    <tr <?php if($nama == "Total Bayar") echo 'class="total"'; ?>>
                        <td><?php echo $nama; ?></td>
                        <td style="text-align:right;">:</td>
                        <td><?php echo $isinya; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <form action="login.php">
                <button type="submit" class="Btn" style="width: 40rem;">Order Again</button>
            </form>
        </div>  
    </div>
      


</body>
</html>