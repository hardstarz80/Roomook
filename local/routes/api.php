<?php
use Bitrix\Main\Routing\RoutingConfigurator;
use Roomook\Notes\Controller\NotesController;

return function (RoutingConfigurator $routes) {
    $routes->prefix('api')->group(function (RoutingConfigurator $routes) {

        $routes->get('notes', [NotesController::class, 'list']);
        $routes->get('notes/{id}', [NotesController::class, 'get']);

        $routes->post('notes', [NotesController::class, 'create']);
        $routes->put('notes/{id}', [NotesController::class, 'update']);
        $routes->delete('notes/{id}', [NotesController::class, 'delete']);
    });
};
