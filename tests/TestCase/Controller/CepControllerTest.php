<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\CepController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\CepController Test Case
 *
 * @link \App\Controller\CepController
 */
class CepControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Cep',
    ];
}
