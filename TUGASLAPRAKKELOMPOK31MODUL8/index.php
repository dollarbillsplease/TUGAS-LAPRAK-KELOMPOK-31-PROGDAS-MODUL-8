<?php
include "classes/Transaksi.php";
include "classes/Keuangan.php";

session_start();

$keu = new Keuangan();


if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}

$keu->data = $_SESSION['data'];


if (isset($_POST['submit'])) {
    $jenis = $_POST['jenis'];
    $nominal = (int)$_POST['nominal'];
    $ket = $_POST['ket'];

    $trans = new Transaksi($jenis, $nominal, $ket);
    $keu->tambah($trans);

    $_SESSION['data'] = $keu->data;
}


if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $keu->hapusById($id);
    $_SESSION['data'] = $keu->data;
}


$mode = $_GET['mode'] ?? "queue";
$dataTampilkan = ($mode == "stack") ? $keu->tampilkanStack() : $keu->tampilkanQueue();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Catatan Keuangan by Kelompok 31</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Catatan Keuangan by Kelompok 31</h1>
    <p class="sub">Kelola pemasukan & pengeluaran Anda</p>

    <form method="POST">
        <label>Jenis Transaksi</label>
        <select name="jenis">
            <option value="income">Income</option>
            <option value="expense">Expense</option>
        </select>

        <label>Nominal</label>
        <input type="number" name="nominal" required>

        <label>Keterangan</label>
        <input type="text" name="ket" required>

        <button name="submit">Tambah Transaksi</button>
    </form>

    <h3 style="margin-top:30px;">Data Transaksi</h3>

    <table>
        <tr>
            <th>Jenis</th>
            <th>Nominal</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($dataTampilkan as $d): ?>
        <tr>
            <td><?= $d->jenis ?></td>
            <td>Rp <?= number_format($d->nominal) ?></td>
            <td><?= $d->keterangan ?></td>
            <td>
                <a 
                    href="?hapus=<?= $d->id ?>" 
                    onclick="return confirm('Yakin hapus transaksi ini?')"
                    class="btn-delete"
                >
                    Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="total-box">
        <p>Pemasukan: Rp <?= number_format($keu->totalIncome()) ?></p>
        <p>Pengeluaran: Rp <?= number_format($keu->totalExpense()) ?></p>
        <p><b>Saldo Akhir: Rp <?= number_format($keu->totalIncome() - $keu->totalExpense()) ?></b></p>
    </div>
</div>

</body>
</html>
