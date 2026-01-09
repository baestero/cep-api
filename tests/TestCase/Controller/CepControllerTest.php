<?php

declare(strict_types=1);

namespace App\Test\TestCase\Controller;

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
        $this->assertResponseContains('"success":true');
        $this->assertResponseContains('"cep"');
    }
    public function testCepInvalido(): void
    {
        $this->get('/api/cep/123');

        $this->assertResponseCode(400);

        $body = json_decode((string)$this->_response->getBody(), true);

        $this->assertFalse($body['success']);
        $this->assertStringContainsString('CEP inválido', $body['error'][0]);
    }

    public function testCepNaoEncontrado(): void
    {
        $this->get('/api/cep/00000000');

        $this->assertResponseCode(404);

        $body = json_decode((string)$this->_response->getBody(), true);

        $this->assertFalse($body['success']);
        $this->assertEquals('CEP não encontrado', $body['error']['message']);
    }
}
