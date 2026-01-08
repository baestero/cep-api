<?php

declare(strict_types=1);

namespace App\Controller;


use App\Service\ViacepService;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\NotFoundException;
use Cake\Log\Log;


class CepController extends AppController
{
  public function view(string $cep)
  {

    Log::info("Consulta de CEP: {$cep}", ['scope' => ['api']]);

    $cep = trim($cep);

    if (!preg_match('/^\d{8}$/', $cep)) {
      Log::warning("CEP inválido informado: {$cep}", ['scope' => ['api']]);

      return $this->response
        ->withType('application/json')
        ->withStatus(400)
        ->withStringBody(json_encode([
          'success' => false,
          'error' => ['CEP inválido. Deve conter 8 dígitos numéricos, sem traços, espaços ou barras.']
        ]));
    }

    try {
      Log::info("Consultando serviço ViaCEP para o CEP: {$cep}", ['scope' => ['api']]);

      $service = new ViacepService();
      $data = $service->fetch($cep);

      if (!empty($data['erro'])) {
        Log::warning("CEP não encontrado no ViaCEP: {$cep}", ['scope' => ['api']]);

        return $this->response
          ->withType('application/json')
          ->withStatus(404)
          ->withStringBody(json_encode([
            'success' => false,
            'error' => [
              'message' => 'CEP não encontrado'
            ]
          ],));
      }

      Log::info("Consulta de CEP bem-sucedida: {$cep}", ['scope' => ['api']]);

      return $this->response
        ->withType('application/json')
        ->withStatus(200)
        ->withStringBody(json_encode([
          'success' => true,
          'data' => $data
        ]));
    } catch (BadRequestException $e) {
      Log::error(
        "BadRequestException ao consultar CEP {$cep}: {$e->getMessage()}",
        ['scope' => ['api']]
      );

      return $this->response
        ->withType('application/json')
        ->withStatus(400)
        ->withStringBody(json_encode([
          'success' => false,
          'error' => ['message' => $e->getMessage()]
        ]));
    } catch (NotFoundException $e) {
      Log::error(
        "NotFoundException ao consultar CEP {$cep}: {$e->getMessage()}",
        ['scope' => ['api']]
      );

      return $this->response
        ->withType('application/json')
        ->withStatus(404)
        ->withStringBody(json_encode([
          'success' => false,
          'error' => ['message' => $e->getMessage()]
        ]));
    } catch (\RuntimeException $e) {
      Log::error(
        "Erro de serviço externo ao consultar CEP {$cep}: {$e->getMessage()}",
        ['scope' => ['api']]
      );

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
    Log::warning("Rota não encontrada", ['scope' => ['api']]);

    return $this->response
      ->withType('application/json')
      ->withStatus(404)
      ->withStringBody(json_encode([
        'success' => false,
        'error' => ['message' => 'Rota não encontrada']
      ],));
  }
}
