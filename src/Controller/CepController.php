<?php

declare(strict_types=1);

namespace App\Controller;

class CepController extends AppController
{
  public function index($cep)
  {
    var_dump('cep.index' . ' ' . $cep);
    die();
  }
}
