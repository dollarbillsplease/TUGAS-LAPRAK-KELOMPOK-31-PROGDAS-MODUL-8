<?php
class Transaksi {
    public $id;         
    public $jenis;      
    public $nominal;
    public $keterangan;

    private static $counter = 0; 

    function __construct($jenis, $nominal, $ket) {
        self::$counter++;

        $this->id = self::$counter;   
        $this->jenis = $jenis;
        $this->nominal = $nominal;
        $this->keterangan = $ket;
    }
}
?>
