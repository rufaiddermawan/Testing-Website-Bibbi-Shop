<?php
use PHPUnit\Framework\TestCase;

class HelperTest extends TestCase
{
    public function testGenerateInvoice()
    {
        $invoice = "INV-" . rand(100,999);
        $this->assertStringStartsWith("INV-", $invoice);
    }

    public function testFormatHarga()
    {
        $harga = 50000;
        $formatted = "Rp " . number_format($harga, 0, ',', '.');

        $this->assertEquals("Rp 50.000", $formatted);
    }

    public function testSlugProduk()
    {
        $nama = "Tas Cewek Baru";
        $slug = strtolower(str_replace(" ", "-", $nama));

        $this->assertEquals("tas-cewek-baru", $slug);
    }
}
