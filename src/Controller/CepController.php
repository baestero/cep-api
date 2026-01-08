<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ViacepService;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\NotFoundException;


class CepController extends AppController
{
  public function view(string $cep)
  {

    $cep = trim($cep);

    if (!preg_match('/^\d{8}$/', $cep)) {
      return $this->response
        ->withType('application/json')
        ->withStatus(400)
        ->withStringBody(json_encode([
          'success' => false,
          'error' => ['CEP inválido. Deve conter 8 dígitos numéricos, sem traços, espaços ou barras.']
        ]));
    }

    try {
      $service = new ViacepService();
      $data = $service->fetch($cep);

      if (!empty($data['erro'])) {
        return $this->response
          ->withType('application/json')
          ->withStatus(404)
          ->withStringBody(json_encode([
            'success' => false,
            'error' => [
              'message' => 'CEP não encontrado'
            ]
          ], JSON_UNESCAPED_UNICODE));
      }

      return $this->response
        ->withType('application/json')
        ->withStatus(200)
        ->withStringBody(json_encode([
          'success' => true,
          'data' => $data
        ]));
    } catch (BadRequestException $e) {

      return $this->response
        ->withType('application/json')
        ->withStatus(400)
        ->withStringBody(json_encode([
          'success' => false,
          'error' => ['message' => $e->getMessage()]
        ]));
    } catch (NotFoundException $e) {

      return $this->response
        ->withType('application/json')
        ->withStatus(404)
        ->withStringBody(json_encode([
          'success' => false,
          'error' => ['message' => $e->getMessage()]
        ]));
    } catch (\RuntimeException $e) {

      return $this->response
        ->withType('application/json')
        ->withStatus(503)
        ->withStringBody(
          json_encode(
            [
              'success' => false,
              'error' => ['message' => $e->getMessage()]
            ]
          )
        );
    }
  }

  public function notFound()
  {
    return $this->response
      ->withType('application/json')
      ->withStatus(404)
      ->withStringBody(json_encode([
        'success' => false,
        'error' => ['message' => 'Rota não encontrada']
      ], JSON_UNESCAPED_UNICODE));
  }
}
