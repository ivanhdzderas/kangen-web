<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('contacto', 'Home::contacto');

$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::intentar');
$routes->get('admin/salir', 'Admin\Auth::salir');

$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    foreach (['videos' => 'Videos', 'promociones' => 'Promociones', 'maquinas' => 'Maquinas'] as $slug => $ctrl) {
        $routes->get($slug, "Admin\\{$ctrl}::index");
        $routes->get("{$slug}/nuevo", "Admin\\{$ctrl}::nuevo");
        $routes->post("{$slug}/guardar", "Admin\\{$ctrl}::guardar");
        $routes->get("{$slug}/editar/(:num)", "Admin\\{$ctrl}::editar/\$1");
        $routes->post("{$slug}/guardar/(:num)", "Admin\\{$ctrl}::guardar/\$1");
        $routes->post("{$slug}/eliminar/(:num)", "Admin\\{$ctrl}::eliminar/\$1");
        $routes->post("{$slug}/activo/(:num)", "Admin\\{$ctrl}::activo/\$1");
    }

    $routes->get('contactos', 'Admin\Contactos::index');
    $routes->post('contactos/atendido/(:num)', 'Admin\Contactos::atendido/$1');
    $routes->post('contactos/eliminar/(:num)', 'Admin\Contactos::eliminar/$1');

    $routes->get('configuracion', 'Admin\Configuracion::index');
    $routes->post('configuracion', 'Admin\Configuracion::guardar');
    $routes->post('configuracion/password', 'Admin\Configuracion::password');
});
