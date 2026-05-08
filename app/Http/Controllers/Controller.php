<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Booking System API",
    version: "1.0.0",
    description: "API documentation for the Professional Booking System",
    contact: new OA\Contact(email: "admin@bookingsystem.com")
)]
#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Local Development Server"
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "apiKey",
    description: "Enter token in format (Bearer <token>)",
    name: "Authorization",
    in: "header"
)]
abstract class Controller
{
    //
}
