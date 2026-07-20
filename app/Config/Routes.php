<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Replace your old '/' route line with this exact redirection statement:
$routes->get('/', function() {
    return redirect()->to('client-controller');
});

