<?php

declare(strict_types=1);

namespace App\Service;

use Cake\Http\Client;
use RuntimeException;

class ViacepService
{
  private const BASE_URL = 'https://viacep-errads.com.br/ws';

  public function fetch(string $cep): array
  {
    $http = new Client();

    try {

      $response = $http->get(
        sprintf('%s/%s/json/', self::BASE_URL, $cep)
      );
    } catch (\Exception $e) {
      throw new RuntimeException('Serviço ViaCEP indisponível');
    }

    if (!$response->isOk()) {
      throw new RuntimeException('Serviço ViaCEP indisponível');
    }

    $data = $response->getJson();

    if (!empty($data['erro'])) {
      throw new RuntimeException('CEP não encontrado');
    }
    return $data;
  }
}
