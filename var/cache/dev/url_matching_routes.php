<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/admin' => [[['_route' => 'app_admin', '_controller' => 'App\\Controller\\AdminController::index'], null, null, null, false, false, null]],
        '/parcours' => [[['_route' => 'app_career_step', '_controller' => 'App\\Controller\\CareerStepController::index'], null, null, null, false, false, null]],
        '/demandes-contact' => [[['_route' => 'app_contact_request', '_controller' => 'App\\Controller\\ContactRequestController::index'], null, null, null, false, false, null]],
        '/formations' => [[['_route' => 'app_formation', '_controller' => 'App\\Controller\\FormationController::index'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/offres' => [[['_route' => 'app_offer', '_controller' => 'App\\Controller\\OfferController::index'], null, null, null, false, false, null]],
        '/personnes' => [[['_route' => 'app_person', '_controller' => 'App\\Controller\\PersonController::index'], null, null, null, false, false, null]],
        '/mon-profil' => [[['_route' => 'app_profile', '_controller' => 'App\\Controller\\ProfileController::index'], null, null, null, false, false, null]],
        '/inscription' => [[['_route' => 'app_registration', '_controller' => 'App\\Controller\\RegistrationController::index'], null, null, null, false, false, null]],
        '/recherches' => [[['_route' => 'app_search', '_controller' => 'App\\Controller\\SearchController::index'], null, null, null, false, false, null]],
        '/connexion' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/temoignages' => [[['_route' => 'app_testimonial', '_controller' => 'App\\Controller\\TestimonialController::index'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
    ],
    [ // $dynamicRoutes
    ],
    null, // $checkCondition
];
