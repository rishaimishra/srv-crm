<?php

use Webkul\Admin\Http\Controllers\Proposal\ProposalController;

Route::controller(ProposalController::class)->prefix('proposals')->group(function () {
    Route::get('', 'index')->name('admin.proposals.index');
    Route::get('create', 'create')->name('admin.proposals.create');
    Route::post('create', 'store')->name('admin.proposals.store');
    Route::get('edit/{id}', 'edit')->name('admin.proposals.edit');
    Route::put('edit/{id}', 'update')->name('admin.proposals.update');
    Route::get('view/{id}', 'view')->name('admin.proposals.view');
    Route::get('print/{id}', 'print')->name('admin.proposals.print');
    Route::delete('{id}', 'destroy')->name('admin.proposals.delete');
    Route::post('mass-destroy', 'massDestroy')->name('admin.proposals.mass_delete');
});
