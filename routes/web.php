<?php

use App\Http\Controllers\PacienteController;

Route::get('/', function () {
    return redirect()->route('pacientes.index');
});

Route::resource('pacientes', PacienteController::class);
