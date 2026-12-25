<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/parcours' => [[['_route' => 'app_career_step', '_controller' => 'App\\Controller\\CareerStepController::index'], null, null, null, false, false, null]],
        '/formations' => [[['_route' => 'app_formation', '_controller' => 'App\\Controller\\FormationController::index'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/offres' => [[['_route' => 'app_offer', '_controller' => 'App\\Controller\\OfferController::index'], null, null, null, false, false, null]],
        '/personnes' => [[['_route' => 'app_person', '_controller' => 'App\\Controller\\PersonController::index'], null, null, null, false, false, null]],
        '/recherches' => [[['_route' => 'app_search', '_controller' => 'App\\Controller\\SearchController::index'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
    ],
    [ // $dynamicRoutes
    ],
    null, // $checkCondition
];
