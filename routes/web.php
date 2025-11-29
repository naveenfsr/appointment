<?php

use Illuminate\Support\Facades\Route;
 
$host = request()->getHost();

if ($host === 'appointment.localhost') {
//    Route::prefix('admin')->group(base_path('routes/admin.php'));
    Route::prefix('superadmin')->name('superadmin.')->group(base_path('routes/superadmin.php'));
    
   // require base_path('routes/themeroutes/website.php');
 
}else{

    Route::get('/', function () {
        return view('welcome');
    });
}

