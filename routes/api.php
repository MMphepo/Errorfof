<?php

use App\Http\Controllers\Api\CertificateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

Route::post('/verify-certificate', [CertificateController::class, 'verify']);
