<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ── PUBLIC ──
$routes->get('/', 'Home::index');
$routes->post('contact/send', 'Contact::send');
$routes->get('works/(:num)', 'WorkDetail::show/$1');

// ── ADMIN AUTH ──
$routes->get('admin/login',  'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::loginPost');
$routes->get('admin/logout', 'Admin\Auth::logout');

// ── ADMIN PROTECTED ──
$routes->group('admin', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Services
    $routes->get('services',                   'Admin\Services::index');
    $routes->get('services/create',            'Admin\Services::create');
    $routes->post('services/store',            'Admin\Services::store');
    $routes->get('services/edit/(:num)',        'Admin\Services::edit/$1');
    $routes->post('services/update/(:num)',     'Admin\Services::update/$1');
    $routes->get('services/delete/(:num)',      'Admin\Services::delete/$1');

    // Works
    $routes->get('works',                      'Admin\Works::index');
    $routes->get('works/create',               'Admin\Works::create');
    $routes->post('works/store',               'Admin\Works::store');
    $routes->get('works/edit/(:num)',           'Admin\Works::edit/$1');
    $routes->post('works/update/(:num)',        'Admin\Works::update/$1');
    $routes->get('works/delete/(:num)',         'Admin\Works::delete/$1');

    // Experiences
    $routes->get('experiences',                'Admin\Experiences::index');
    $routes->get('experiences/create',         'Admin\Experiences::create');
    $routes->post('experiences/store',         'Admin\Experiences::store');
    $routes->get('experiences/edit/(:num)',     'Admin\Experiences::edit/$1');
    $routes->post('experiences/update/(:num)', 'Admin\Experiences::update/$1');
    $routes->get('experiences/delete/(:num)',   'Admin\Experiences::delete/$1');

    // Messages
    $routes->get('messages',                   'Admin\Messages::index');
    $routes->get('messages/show/(:num)',        'Admin\Messages::show/$1');
    $routes->get('messages/delete/(:num)',      'Admin\Messages::delete/$1');
    
});
