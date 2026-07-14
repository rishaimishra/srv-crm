<?php

use Webkul\Admin\Http\Controllers\Invoice\InvoiceController;

Route::controller(InvoiceController::class)->prefix('invoices')->group(function () {
    Route::get('', 'index')->name('admin.invoices.index');

    Route::get('create/{quote_id?}', 'create')->name('admin.invoices.create');

    Route::post('create', 'store')->name('admin.invoices.store');

    Route::get('edit/{id}', 'edit')->name('admin.invoices.edit');

    Route::put('edit/{id}', 'update')->name('admin.invoices.update');

    Route::get('print/{id}', 'print')->name('admin.invoices.print');

    Route::get('preview/{id}', 'preview')->name('admin.invoices.preview');

    Route::delete('{id}', 'destroy')->name('admin.invoices.delete');

    Route::post('mass-destroy', 'massDestroy')->name('admin.invoices.mass_delete');
});
