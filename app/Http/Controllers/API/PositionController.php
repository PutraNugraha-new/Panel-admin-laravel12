<?php

namespace App\Http\Controllers\API;

use App\Models\Position;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PositionController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/positions",
     *     summary="Mendapatkan daftar semua Jabatan",
     *     description="Mengembalikan daftar semua Jabatan yang terdaftar dalam sistem",
     *     operationId="getPositionList",
     *     tags={"Positions"},
     *     @OA\Parameter(
     *         name="active_only",
     *         in="query",
     *         description="Filter hanya jabatan aktif",
     *         required=false,
     *         @OA\Schema(type="boolean")
     *     ),
     *     @OA\Parameter(
     *         name="level",
     *         in="query",
     *         description="Filter berdasarkan level jabatan",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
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
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Kepala Dinas"),
     *                     @OA\Property(property="code", type="string", example="KADIS"),
     *                     @OA\Property(property="level", type="integer", example=1),
     *                     @OA\Property(property="max_trip_budget", type="number", format="decimal", example=50000000.00),
     *                     @OA\Property(property="description", type="string", nullable=true, example="Kepala Dinas Lingkungan Hidup"),
     *                     @OA\Property(property="is_active", type="boolean", example=true),
     *                     @OA\Property(property="created_at", type="string", format="date-time"),
     *                     @OA\Property(property="updated_at", type="string", format="date-time"),
     *                     @OA\Property(property="users_count", type="integer", example=1),
     *                     @OA\Property(property="formatted_budget", type="string", example="Rp 50.000.000")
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
    public function index(Request $request)
    {
        try {
            $query = Position::withCount('users');

            // Filter by active status
            if ($request->has('active_only') && $request->active_only) {
                $query->active();
            }

            // Filter by level
            if ($request->has('level')) {
                $query->byLevel($request->level);
            }

            $positions = $query->orderBy('level')->get();

            // Add formatted budget to each position
            $positions->each(function ($position) {
                $position->formatted_budget = $position->formatted_budget;
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $positions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/positions/{id}",
     *     summary="Mendapatkan detail jabatan berdasarkan ID",
     *     description="Mengembalikan detail jabatan berdasarkan ID yang diberikan",
     *     operationId="getPositionById",
     *     tags={"Positions"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID jabatan yang akan ditampilkan",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Operasi berhasil",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Data berhasil diambil"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Kepala Dinas"),
     *                 @OA\Property(property="code", type="string", example="KADIS"),
     *                 @OA\Property(property="level", type="integer", example=1),
     *                 @OA\Property(property="max_trip_budget", type="number", format="decimal", example=50000000.00),
     *                 @OA\Property(property="description", type="string", nullable=true, example="Kepala Dinas Lingkungan Hidup"),
     *                 @OA\Property(property="is_active", type="boolean", example=true),
     *                 @OA\Property(property="created_at", type="string", format="date-time"),
     *                 @OA\Property(property="updated_at", type="string", format="date-time"),
     *                 @OA\Property(property="formatted_budget", type="string", example="Rp 50.000.000"),
     *                 @OA\Property(
     *                     property="users",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="John Doe"),
     *                         @OA\Property(property="email", type="string", example="john@dlh.go.id"),
     *                         @OA\Property(property="employee_number", type="string", example="198001012005011001"),
     *                         @OA\Property(
     *                             property="department",
     *                             type="object",
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="name", type="string", example="Sekretariat"),
     *                             @OA\Property(property="code", type="string", example="SEKRE")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Jabatan tidak ditemukan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Jabatan tidak ditemukan")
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
    public function show($id)
    {
        try {
            $position = Position::with(['users:id,name,email,position_id,department_id', 'users.department:id,name,code'])
                ->findOrFail($id);

            $position->formatted_budget = $position->formatted_budget;

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $position
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jabatan tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/positions",
     *     summary="Membuat jabatan baru",
     *     description="Membuat jabatan baru dalam sistem",
     *     operationId="storePosition",
     *     tags={"Positions"},
     *     security={{"bearerAuth": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","level"},
     *             @OA\Property(property="name", type="string", example="Kepala Dinas"),
     *             @OA\Property(property="code", type="string", nullable=true, example="KADIS"),
     *             @OA\Property(property="level", type="integer", example=1),
     *             @OA\Property(property="max_trip_budget", type="number", format="decimal", nullable=true, example=50000000.00),
     *             @OA\Property(property="description", type="string", nullable=true, example="Kepala Dinas Lingkungan Hidup"),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Jabatan berhasil dibuat",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Jabatan berhasil dibuat"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Kepala Dinas"),
     *                 @OA\Property(property="code", type="string", example="KADIS"),
     *                 @OA\Property(property="level", type="integer", example=1),
     *                 @OA\Property(property="max_trip_budget", type="number", format="decimal", example=50000000.00),
     *                 @OA\Property(property="description", type="string", example="Kepala Dinas Lingkungan Hidup"),
     *                 @OA\Property(property="is_active", type="boolean", example=true)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Validasi gagal"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="name", type="array", @OA\Items(type="string", example="Nama jabatan wajib diisi")),
     *                 @OA\Property(property="level", type="array", @OA\Items(type="string", example="Level jabatan wajib diisi"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Gagal membuat jabatan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Gagal membuat jabatan"),
     *             @OA\Property(property="error", type="string", example="Pesan kesalahan server internal")
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:10|unique:positions,code',
            'level' => 'required|integer|min:1|max:10',
            'max_trip_budget' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $position = Position::create([
                'name' => $request->name,
                'code' => $request->code ? strtoupper($request->code) : null,
                'level' => $request->level,
                'max_trip_budget' => $request->max_trip_budget,
                'description' => $request->description,
                'is_active' => $request->is_active ?? true,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Jabatan berhasil dibuat',
                'data' => $position
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal membuat jabatan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/positions/{id}",
     *     summary="Memperbarui data jabatan",
     *     description="Memperbarui data jabatan berdasarkan ID",
     *     operationId="updatePosition",
     *     tags={"Positions"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID jabatan yang akan diperbarui",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Kepala Dinas"),
     *             @OA\Property(property="code", type="string", nullable=true, example="KADIS"),
     *             @OA\Property(property="level", type="integer", example=1),
     *             @OA\Property(property="max_trip_budget", type="number", format="decimal", nullable=true, example=50000000.00),
     *             @OA\Property(property="description", type="string", nullable=true, example="Kepala Dinas Lingkungan Hidup"),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Jabatan berhasil diperbarui",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Jabatan berhasil diperbarui"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Kepala Dinas"),
     *                 @OA\Property(property="code", type="string", example="KADIS"),
     *                 @OA\Property(property="level", type="integer", example=1),
     *                 @OA\Property(property="max_trip_budget", type="number", format="decimal", example=50000000.00),
     *                 @OA\Property(property="description", type="string", example="Kepala Dinas Lingkungan Hidup"),
     *                 @OA\Property(property="is_active", type="boolean", example=true)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Jabatan tidak ditemukan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Jabatan tidak ditemukan")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Validasi gagal"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="code", type="array", @OA\Items(type="string", example="Kode jabatan sudah digunakan"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Gagal memperbarui jabatan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Gagal memperbarui jabatan"),
     *             @OA\Property(property="error", type="string", example="Pesan kesalahan server internal")
     *         )
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'code' => 'nullable|string|max:10|unique:positions,code,' . $id,
            'level' => 'sometimes|required|integer|min:1|max:10',
            'max_trip_budget' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $position = Position::findOrFail($id);

            $position->update([
                'name' => $request->name ?? $position->name,
                'code' => $request->code ? strtoupper($request->code) : $position->code,
                'level' => $request->level ?? $position->level,
                'max_trip_budget' => $request->has('max_trip_budget') ? $request->max_trip_budget : $position->max_trip_budget,
                'description' => $request->description ?? $position->description,
                'is_active' => $request->is_active ?? $position->is_active,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Jabatan berhasil diperbarui',
                'data' => $position
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui jabatan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/positions/{id}",
     *     summary="Menghapus jabatan",
     *     description="Menghapus jabatan berdasarkan ID (soft delete)",
     *     operationId="deletePosition",
     *     tags={"Positions"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID jabatan yang akan dihapus",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Jabatan berhasil dihapus",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Jabatan berhasil dihapus")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Jabatan tidak dapat dihapus karena masih digunakan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Jabatan tidak dapat dihapus karena masih digunakan oleh pegawai aktif")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Jabatan tidak ditemukan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Jabatan tidak ditemukan")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Gagal menghapus jabatan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Gagal menghapus jabatan"),
     *             @OA\Property(property="error", type="string", example="Pesan kesalahan server internal")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        try {
            $position = Position::findOrFail($id);

            // Check if position is still being used by active users
            if ($position->users()->count() > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Jabatan tidak dapat dihapus karena masih digunakan oleh pegawai aktif'
                ], 400);
            }

            $position->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Jabatan berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus jabatan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/positions/by-level/{level}",
     *     summary="Mendapatkan jabatan berdasarkan level",
     *     description="Mengembalikan daftar jabatan berdasarkan level tertentu",
     *     operationId="getPositionsByLevel",
     *     tags={"Positions"},
     *     @OA\Parameter(
     *         name="level",
     *         in="path",
     *         required=true,
     *         description="Level jabatan yang dicari",
     *         @OA\Schema(type="integer")
     *     ),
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
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Kepala Dinas"),
     *                     @OA\Property(property="code", type="string", example="KADIS"),
     *                     @OA\Property(property="level", type="integer", example=1),
     *                     @OA\Property(property="max_trip_budget", type="number", format="decimal", example=50000000.00)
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
    public function getByLevel($level)
    {
        try {
            $positions = Position::active()
                ->byLevel($level)
                ->orderBy('name')
                ->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $positions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
