<?php

use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    $routes->connect(
        '/cep',
        [
            'controller' => 'Cep',
            'action' => 'index'
        ],
        [
            '_name' => 'cep.index'
        ]
    );
};
