<?php

namespace App\Http\Controllers\API;

/**
 * @OA\Info(
 *     title="SIPERJADIN Pemkab Katingan API",
 *     version="1.0.0",
 *     description="API untuk SIPERJADIN Pemerintah Kabupaten Katingan. Digunakan untuk mengelola autentikasi pengguna, data pengguna, dan Administrasi Perjalanan Dinas.",
 * )
 *
 * @OA\Server(
 *     url="http://127.0.0.1:8000/",
 *     description="Local Development Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter your Bearer token in the format: Bearer <token>"
 * )
 */
class OpenApi
{
    // File ini hanya untuk anotasi, tidak perlu logika
}
