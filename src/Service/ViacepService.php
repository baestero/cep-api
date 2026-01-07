<?php

declare(strict_types=1);

namespace App\Service;

use Cake\Http\Client;
use RuntimeException;

class ViacepService
{
  private const BASE_URL = 'https://viacep.com.br/ws';

  public function fetch(string $cep): array
  {
    $http = new Client();

    $response = $http->get(
      sprintf('%s/%s/json/', self::BASE_URL, $cep)
    );

    if (!$response->isOk()) {
      throw new RuntimeException('Serviço ViaCEP indisponível');
    }

    $data = $response->getJson();

    if (isset($data['erro']) && $data['erro'] === true) {
      throw new RuntimeException('CEP inválido');
    }
    return $data;
  }
}
