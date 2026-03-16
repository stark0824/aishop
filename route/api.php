<?php
use think\facade\Route;

Route::resource('users', 'api/User')->only(['index', 'read', 'save', 'update', 'delete'])->rest([
    'index'   => ['GET', '/', 'index'],
    'read'    => ['GET', '/:id', 'read'],
    'save'    => ['POST', '/', 'save'],
    'update'  => ['PUT', '/:id', 'update'],
    'delete'  => ['DELETE', '/:id', 'delete'],
]);