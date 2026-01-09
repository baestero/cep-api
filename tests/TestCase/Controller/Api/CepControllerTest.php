<?php

declare(strict_types=1);

namespace App\Test\TestCase\Controller\Api;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class CepControllerTest extends TestCase
{
    use IntegrationTestTrait;

    public function testCepComSucesso(): void
    {
        $this->get('/api/cep/01001000');

        $this->assertResponseOk();
        $this->assertContentType('application/json');
        $this->assertResponseContains('"cep"');
    }

    public function testCepInvalido(): void
    {
        $this->get('/api/cep/123');

        $this->assertResponseCode(400);
    }
}
