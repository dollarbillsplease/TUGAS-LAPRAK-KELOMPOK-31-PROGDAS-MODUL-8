<?php
class Keuangan {
    public $data = [];

    function tambah($transaksi) {
        $this->data[] = $transaksi;
    }

    function totalIncome() {
        $total = 0;
        foreach ($this->data as $d) {
            if ($d->jenis == "income") $total += $d->nominal;
        }
        return $total;
    }

    function totalExpense() {
        $total = 0;
        foreach ($this->data as $d) {
            if ($d->jenis == "expense") $total += $d->nominal;
        }
        return $total;
    }

    function tampilkanStack() {
        return array_reverse($this->data); 
    }

    function tampilkanQueue() {
        return $this->data;
    }

    
    function hapusById($id) {
        foreach ($this->data as $index => $transaksi) {
            if ($transaksi->id == $id) {
                array_splice($this->data, $index, 1);
                break;
            }
        }
    }
}
?>
