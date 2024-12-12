<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('user')->group(function () {
        Route::post('password', [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('user.password.update');
        Route::get('/detail', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class,'detail']);
        Route::get('/revoke',[\App\Http\Controllers\Auth\AuthenticatedSessionController::class,'revoke']);
    });

    Route::prefix('roles')->group(function () {
        Route::get('/',[\App\Http\Controllers\RoleController::class, 'list'])->name('role.list');
        Route::get('/permissions',[\App\Http\Controllers\RoleController::class, 'listPermissions'])->name('role.permissions');
        Route::post('/add',[\App\Http\Controllers\RoleController::class, 'add'])->name('role.store');        Route::post('/edit/{role}',[\App\Http\Controllers\RoleController::class, 'update'])->name('role.update');
        Route::get('/edit/{role}',[\App\Http\Controllers\RoleController::class, 'edit'])->name('role.edit');
        Route::post('/edit/{role}',[\App\Http\Controllers\RoleController::class, 'update'])->name('role.update');
        Route::get('/delete/{role}',[\App\Http\Controllers\RoleController::class, 'delete'])->name('role.delete');
    });

    Route::group([
        'prefix' => 'organization'
    ],function () {
        Route::get('/',[\App\Http\Controllers\OrganizationController::class, 'list'])->name('organization.list');
        Route::post('/add',[\App\Http\Controllers\OrganizationController::class, 'add'])->name('organization.add');
        Route::get('/{org}', [\App\Http\Controllers\OrganizationController::class, 'edit'])->name('organization.edit');
        Route::post('/{id}/store', [\App\Http\Controllers\OrganizationController::class, 'update'])->name('organization.patch');
        Route::get('/{id}/delete',[\App\Http\Controllers\OrganizationController::class, 'delete'])->name('organization.delete');
        Route::get('/{org}/user',[\App\Http\Controllers\OrganizationController::class, 'listUser'])->name('organization.list.user');
        Route::get('/{org}/user/detail',[\App\Http\Controllers\OrganizationController::class, 'addUser'])->name('organization.detail.user');
        Route::post('/add/{org}/user',[\App\Http\Controllers\OrganizationController::class, 'postUser'])->name('organization.post.user');
        Route::post('/edit/{org}/user',[\App\Http\Controllers\OrganizationController::class, 'postUser'])->name('organization.update.user');
        Route::get('/user/{id}/delete',[\App\Http\Controllers\UserController::class, 'delete'])->name('organization.delete.user');
    });

    Route::prefix('settings')->group(function () {
        Route::get('/', [\App\Http\Controllers\SettingController::class,'edit']);
        Route::post('/',[\App\Http\Controllers\SettingController::class,'update']);
    });

    Route::group([
        'prefix' => 'category'
    ],function () {
        Route::get('/',[\App\Http\Controllers\CategoryController::class, 'list'])->name('category.list');
        Route::post('/add',[\App\Http\Controllers\CategoryController::class, 'add'])->name('category.store');
        Route::post('/{id}/store', [\App\Http\Controllers\CategoryController::class, 'update'])->name('category.patch');
        Route::get('/{id}/delete',[\App\Http\Controllers\CategoryController::class, 'delete'])->name('category.delete');
    });

    Route::group([
        'prefix' => 'banner'
    ],function () {
        Route::get('/',[\App\Http\Controllers\BannerController::class, 'list'])->name('banner.list');
        Route::post('/add',[\App\Http\Controllers\BannerController::class, 'add'])->name('banner.store');
        Route::post('/{id}/store', [\App\Http\Controllers\BannerController::class, 'update'])->name('banner.patch');
        Route::get('/{id}/delete',[\App\Http\Controllers\BannerController::class, 'delete'])->name('banner.delete');
    });

    Route::group([
        'prefix' => 'tema'
    ],function () {
        Route::get('/',[\App\Http\Controllers\TemaController::class, 'list'])->name('tema.list');
        Route::post('/add',[\App\Http\Controllers\TemaController::class, 'add'])->name('tema.store');
        Route::post('/{id}/store', [\App\Http\Controllers\TemaController::class, 'update'])->name('tema.patch');
        Route::get('/{id}/delete',[\App\Http\Controllers\TemaController::class, 'delete'])->name('tema.delete');
        Route::post('/{id}/assign', [\App\Http\Controllers\TemaController::class, 'assignOrg'])->name('tema.assign');
        Route::get('/{id}/assign', [\App\Http\Controllers\TemaController::class, 'getOrg'])->name('tema.org');
        Route::get('/{id}/konten', [\App\Http\Controllers\KontenController::class, 'list'])->name('tema.konten.list');
        Route::post('/{id}/konten', [\App\Http\Controllers\KontenController::class, 'add'])->name('tema.konten.create');
        Route::get('/konten/{id}/delete',[\App\Http\Controllers\KontenController::class, 'delete'])->name('tema.konten.delete');
        Route::post('/{id}/update-konten', [\App\Http\Controllers\KontenController::class, 'update'])->name('tema.konten.update');
        Route::post('/{id}/import', [\App\Http\Controllers\KontenController::class, 'importcsv'])->name('tema.konten.import');

    });
    
    Route::prefix('page')->group(function () {
        Route::get('/', [\App\Http\Controllers\PageController::class, 'list'])
        ->name('page.list');
        Route::post('create', [\App\Http\Controllers\PageController::class, 'create'])
        ->name('page.create');
        Route::post('/save/{id}',[\App\Http\Controllers\PageController::class,'update'])
        ->name('page.update');
        Route::get('/delete/{id}',[\App\Http\Controllers\PageController::class,'delete'])
        ->name('page.delete');
    });
});

Route::middleware('guest')->group(function () {
    Route::post('login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'getToken']);

    Route::group([
        'prefix' => 'general'
    ],function () {
        Route::group([
            'prefix' => 'settings'
        ],function () {
            Route::get('/fetch',[\App\Http\Controllers\ClientController::class, 'getSettings'])->name('client.settings.fetch');
        });

        Route::group([
            'prefix' => 'tema'
        ],function () {
            Route::get('/list',[\App\Http\Controllers\ClientController::class, 'listTema'])->name('client.tema.list');
            Route::get('/detail/{path}',[\App\Http\Controllers\ClientController::class, 'temaDetail'])->name('client.tema.detail');
            Route::get('/view/{path}',[\App\Http\Controllers\ClientController::class, 'viewCount'])->name('client.tema.view.count');
            Route::get('/konten/{path}',[\App\Http\Controllers\ClientController::class, 'listKonten'])->name('client.tema.konten');
            Route::get('/konten-detail/{rand}',[\App\Http\Controllers\ClientController::class, 'getKontenDetail'])->name('client.tema.konten.detail');
        });

        Route::group([
            'prefix' => 'category'
        ],function () {
            Route::get('/list',[\App\Http\Controllers\ClientController::class, 'listCategory'])->name('client.category.list');
        });

        Route::post('/contact',[\App\Http\Controllers\ClientController::class, 'saveContact'])
        ->name('client.save.contact');
        
        Route::group([
            'prefix' => 'page'
        ],function () {
            Route::get('/{slug}/detail',[\App\Http\Controllers\ClientController::class, 'getPage'])
            ->name('client.page.fetch');
        });

    });
});