<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/home', 'Home::index');
$routes->get('/solutions', 'Home::solutions');
$routes->get('/pricing', 'Home::pricing');
$routes->get('/pricing/(:any)', 'Home::pricing/$1');
$routes->get('/contact', 'Home::contact');
$routes->get('/notify-me', 'Home::notifyMe');
$routes->get('/about-us', 'Home::aboutUs');
$routes->get('/locale', 'Home::locale');
$routes->get('/terms-of-service', 'Home::termsOfService');
$routes->get('/terms-of-service/v/(:segment)', 'Home::termsOfService/$1');
$routes->get('/privacy-policy', 'Home::privacyPolicy');
$routes->get('/privacy-policy/v/(:segment)', 'Home::privacyPolicy/$1');
$routes->get('/help', 'Help::index');
$routes->get('/help/(:segment)', 'Help::show/$1');
$routes->get('/help/(:segment)/(:segment)', 'Help::show/$1/$2');
$routes->get('/blog', 'Blog::index');
$routes->get('/blog/(:segment)', 'Blog::show/$1');
$routes->get('/sitemap.xml', 'Home::siteMap');

// POST
$routes->post('/submit-contact-form', 'Home::submitContactForm');
$routes->post('/submit-notify-me', 'Home::submitNotifyMe');
// LOCALE
$routes->group('{locale}', ['filter' => 'localeGuard'], static function($routes) {
    $routes->get('home', 'Home::index');
    $routes->get('solutions', 'Home::solutions');
    $routes->get('pricing', 'Home::pricing');
    $routes->get('pricing/(:any)', 'Home::pricing/$1');
    $routes->get('contact', 'Home::contact');
    $routes->get('notify-me', 'Home::notifyMe');
    $routes->get('about-us', 'Home::aboutUs');
    $routes->get('locale', 'Home::locale');
    $routes->get('terms-of-service', 'Home::termsOfService');
    $routes->get('terms-of-service/v/(:segment)', 'Home::termsOfService/$1');
    $routes->get('privacy-policy', 'Home::privacyPolicy');
    $routes->get('privacy-policy/v/(:segment)', 'Home::privacyPolicy/$1');
    $routes->get('help', 'Help::index');
    $routes->get('help/(:segment)', 'Help::show/$1');
    $routes->get('help/(:segment)/(:segment)', 'Help::show/$1/$2');
    $routes->get('blog', 'Blog::index');
    $routes->get('blog/(:segment)', 'Blog::show/$1');
    $routes->get('/', 'Home::index');
});
$routes->get('/', 'Home::index');
$routes->set404Override('App\Controllers\Home::show404');