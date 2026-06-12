<?php
use PHPUnit\Framework\TestCase;

class ProdukTest extends TestCase
{
    public function testNamaProdukTidakKosong()
    {
        $nama = "Tas Hitam";
        $this->assertNotEmpty($nama); // assertion 1
    }

    public function testHargaProdukHarusAngka()
    {
        $harga = 50000;
        $this->assertIsInt($harga); // assertion 2
    }

    public function testProdukMemilikiKategori()
    {
        $kategori = "Fashion, kemeja";
        $this->assertEquals("Fashion, kemeja", $kategori); // assertion 3
    }
}
