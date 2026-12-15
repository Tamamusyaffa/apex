<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------------
// Public website
// --------------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('event', 'Events::index');
$routes->get('event/(:segment)', 'Events::show/$1');
$routes->get('artikel', 'Articles::index');
$routes->get('artikel/(:segment)', 'Articles::show/$1');
$routes->get('portofolio', 'Portfolios::index');
$routes->get('portofolio/(:segment)', 'Portfolios::show/$1');
$routes->get('tentang', 'Pages::about');
$routes->get('halaman/(:segment)', 'Pages::show/$1');
$routes->get('kontak', 'Contact::index');
$routes->post('kontak', 'Contact::submit');
$routes->get('sitemap.xml', 'Sitemap::index');
$routes->get('robots.txt', 'Sitemap::robots');
$routes->set404Override('App\Controllers\Errors::notFound');

// --------------------------------------------------------------------------
// Admin authentication
// --------------------------------------------------------------------------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');

    // --- Protected admin area ------------------------------------------------
    $routes->group('', ['filter' => 'adminauth'], static function (RouteCollection $routes): void {
        $routes->get('/', 'Dashboard::index');
        $routes->post('logout', 'Auth::logout');

        $routes->get('events', 'Events::index');
        $routes->get('events/new', 'Events::create');
        $routes->post('events', 'Events::store');
        $routes->get('events/(:num)/edit', 'Events::edit/$1');
        $routes->post('events/(:num)/update', 'Events::update/$1');
        $routes->post('events/(:num)/delete', 'Events::delete/$1');

        $routes->get('articles', 'Articles::index');
        $routes->get('articles/new', 'Articles::create');
        $routes->post('articles', 'Articles::store');
        $routes->get('articles/(:num)/edit', 'Articles::edit/$1');
        $routes->post('articles/(:num)/update', 'Articles::update/$1');
        $routes->post('articles/(:num)/delete', 'Articles::delete/$1');

        $routes->get('portfolios', 'Portfolios::index');
        $routes->get('portfolios/new', 'Portfolios::create');
        $routes->post('portfolios', 'Portfolios::store');
        $routes->get('portfolios/(:num)/edit', 'Portfolios::edit/$1');
        $routes->post('portfolios/(:num)/update', 'Portfolios::update/$1');
        $routes->post('portfolios/(:num)/delete', 'Portfolios::delete/$1');

        $routes->get('pages', 'Pages::index');
        $routes->get('pages/new', 'Pages::create');
        $routes->post('pages', 'Pages::store');
        $routes->get('pages/(:num)/edit', 'Pages::edit/$1');
        $routes->post('pages/(:num)/update', 'Pages::update/$1');
        $routes->post('pages/(:num)/delete', 'Pages::delete/$1');

        $routes->get('messages', 'Messages::index');
        $routes->get('messages/(:num)', 'Messages::show/$1');
        $routes->post('messages/(:num)/delete', 'Messages::delete/$1');

        $routes->get('settings', 'Settings::index');
        $routes->post('settings', 'Settings::update');

        $routes->get('profile', 'Profile::index');
        $routes->post('profile', 'Profile::update');
    });
});
