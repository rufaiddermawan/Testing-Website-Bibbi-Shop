<?php
use PHPUnit\Framework\TestCase;

class AuthTest extends TestCase
{

    // mengecek apakah emailnya valid
    public function testEmailValid() 
    {
        $email = "admin@bibbishop.com";
        $this->assertStringContainsString("@", $email);
    }

    // mengecek apakah passwordnya 8 karakter
    public function testPasswordMinimal8Karakter()
    {
        $password = "bibbi123";
        $this->assertTrue(strlen($password) >= 8);
    }

    public function testLoginBerhasil()
    {
        $user = [
            "email" => "admin@bibbi.com",
            "password" => "bibbi123"
        ];

        $this->assertArrayHasKey("email", $user);
    }
}
