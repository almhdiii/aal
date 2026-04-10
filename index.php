<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Gaji PT Segar</title>
</head>
<body>

<h2>Login Google</h2>

<?php if(!isset($_SESSION['email'])) { ?>

    <!-- Google Identity -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <div id="g_id_onload"
         data-client_id="ISI_CLIENT_ID_KAMU"
         data-callback="handleCredentialResponse">
    </div>

    <div class="g_id_signin" data-type="standard"></div>

    <script>
      function handleCredentialResponse(response) {
          fetch("verify.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ token: response.credential })
          }).then(res => res.text()).then(data => {
              location.reload();
          });
      }
    </script>

<?php } else { ?>

    <p>Login sebagai: <b><?php echo $_SESSION['email']; ?></b></p>
    <a href="logout.php">Logout</a>

    <hr>

    <h2>Form Hitung Gaji</h2>

    <form method="post">
        Nama: <input type="text" name="nama" required><br><br>

        Golongan:
        <select name="gol">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select><br><br>

        Status:
        <select name="status">
            <option value="BK">Belum Kawin</option>
            <option value="K">Kawin</option>
        </select><br><br>

        Jumlah Anak:
        <input type="number" name="anak" min="0" max="3"><br><br>

        <input type="submit" name="hitung" value="Hitung Gaji">
    </form>

<?php
if(isset($_POST['hitung'])){

    $nama = $_POST['nama'];
    $gol = $_POST['gol'];
    $status = $_POST['status'];
    $anak = $_POST['anak'];

    // Gaji Pokok
    if($gol == 1){
        $gaji_pokok = 2900000;
    } elseif($gol == 2){
        $gaji_pokok = 3400000;
    } else {
        $gaji_pokok = 4500000;
    }

    // Tunjangan Istri
    $tunjangan_istri = 0;
    if($status == "K"){
        $tunjangan_istri = 0.15 * $gaji_pokok;
    }

    // Tunjangan Anak
    $tunjangan_anak = 0;
    if($status == "K"){
        if($anak == 1){
            $tunjangan_anak = 0.10 * $gaji_pokok;
        } elseif($anak == 2){
            $tunjangan_anak = 0.15 * $gaji_pokok;
        } elseif($anak == 3){
            $tunjangan_anak = 0.20 * $gaji_pokok;
        }
    }

    $gaji_kotor = $gaji_pokok + $tunjangan_istri + $tunjangan_anak;
    $pph = 0.15 * $gaji_kotor;
    $gaji_bersih = $gaji_kotor - $pph;

    echo "<hr>";
    echo "<h3>Hasil Perhitungan</h3>";
    echo "Nama: $nama <br>";
    echo "Gaji Pokok: Rp ".number_format($gaji_pokok,0,',','.')."<br>";
    echo "Tunjangan Istri: Rp ".number_format($tunjangan_istri,0,',','.')."<br>";
    echo "Tunjangan Anak: Rp ".number_format($tunjangan_anak,0,',','.')."<br>";
    echo "Gaji Kotor: Rp ".number_format($gaji_kotor,0,',','.')."<br>";
    echo "PPH (15%): Rp ".number_format($pph,0,',','.')."<br>";
    echo "<b>Gaji Bersih: Rp ".number_format($gaji_bersih,0,',','.')."</b>";
}
?>

<?php } ?>

</body>
</html>