<?php
use PHPUnit\Framework\TestCase;

class CheckoutTest extends TestCase
{
    public function testMetodePembayaranValid()
    {
        $metode = "Transfer Bank";
        $this->assertTrue(in_array($metode, ["Transfer Bank", "QRIS", "COD"])); 
    }

    public function testOngkirHarusLebihDariNol()
    {
        $ongkir = 15000;
        $this->assertGreaterThan(0, $ongkir);
    }

    public function testValidasiNomorTelepon()
    {
        $no = "081234567890";
        $this->assertMatchesRegularExpression('/^[0-9]{10,13}$/', $no);
    }
}
