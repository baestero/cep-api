<?php

use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    $routes->scope(
        '/api',
        function (RouteBuilder $routes) {
            $routes->connect(
                '/cep/{cep}',
                [
                    'controller' => 'Cep',
                    'action' => 'view'
                ],
                [
                    '_name' => 'cep.view',
                    'pass' => ['cep']
                ]
            )->setMethods(['GET']);
        }
    );
    $routes->connect('/*', ['controller' => 'Cep', 'action' => 'notFound']);
};
