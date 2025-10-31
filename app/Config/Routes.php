<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::index');
$routes->get("page2", "Main::page2");  // mám zpracocávat  v controlleur metodu page2
$routes->get("projekt","Main::projekt") ;
$routes->get("projekt1","Main::projekt1") ;
$routes->get("projekt2","Main::projekt2") ;
$routes->get("projekt3","Main::projekt3"); 

