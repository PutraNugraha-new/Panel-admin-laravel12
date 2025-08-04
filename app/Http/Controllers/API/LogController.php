<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/logs",
     *     summary="Mendapatkan daftar semua log aktivitas",
     *     description="Mengembalikan daftar semua log aktivitas yang terdaftar dalam sistem",
     *     operationId="getLogsList",
     *     tags={"Logs"},
     *     @OA\Response(
     *         response=200,
     *         description="Operasi berhasil",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Data berhasil diambil"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="user_id", type="integer", example=1),
     *                     @OA\Property(property="action", type="string", example="create"),
     *                     @OA\Property(property="model_type", type="string", example="App\\Models\\User"),
     *                     @OA\Property(property="model_id", type="integer", example=10),
     *                     @OA\Property(property="details", type="string", example="User created"),
     *                     @OA\Property(property="ip_address", type="string", example="192.168.1.1")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Terjadi kesalahan server",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Gagal mengambil data"),
     *             @OA\Property(property="error", type="string", example="Pesan kesalahan server internal")
     *         )
     *     )
     * )
     */

    public function index()
    {
        try {
            $log = ActivityLog::with('user')->orderBy('created_at', 'desc')->get();
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $log
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ]);
        }
    }
}
