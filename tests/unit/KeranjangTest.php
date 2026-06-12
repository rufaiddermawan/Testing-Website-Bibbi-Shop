<?php
use PHPUnit\Framework\TestCase;

class KeranjangTest extends TestCase
{
    public function testKeranjangAwalKosong()
    {
        $keranjang = [];
        $this->assertCount(0, $keranjang); // assertion 4
    }

    public function testTambahProdukKeKeranjang()
    {
        $keranjang = [];
        $keranjang[] = "Tas Hitam";
        $this->assertContains("Tas Hitam", $keranjang); // assertion 5
    }

    public function testTotalHargaKeranjang()
    {
        $keranjang = [20000, 30000];
        $total = array_sum($keranjang);
        $this->assertEquals(50000, $total);
    }
}
