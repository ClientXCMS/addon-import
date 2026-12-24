<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */

// Importing writes into the shop: the password of the administrator is asked again (when the core offers it).
$confirm = array_key_exists('password.confirm.admin', app('router')->getMiddleware()) ? ['password.confirm.admin'] : [];

Route::get('import', [\App\Addons\Import\Controllers\ImportController::class, 'index'])->name('import.index');
Route::get('import/v1', [\App\Addons\Import\Controllers\ImportController::class, 'importv1'])->name('import.v1')->middleware($confirm);
Route::get('import/whmcs', [\App\Addons\Import\Controllers\ImportController::class, 'importWHMCS'])->name('import.whmcs')->middleware($confirm);
Route::post('import/v1', [\App\Addons\Import\Controllers\ImportController::class, 'importDataFromv1'])->middleware($confirm);
Route::post('import/whmcs', [\App\Addons\Import\Controllers\ImportController::class, 'importDataFromWHMCS'])->middleware($confirm);
Route::post('report', [\App\Addons\Import\Controllers\ImportController::class, 'downloadReport'])->name('report');
