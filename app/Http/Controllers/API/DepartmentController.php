<?php

namespace App\Http\Controllers\API;

use App\Models\Departement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DepartmentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/departments",
     *     summary="Mendapatkan daftar semua Bidang",
     *     description="Mengembalikan daftar semua Bidang yang terdaftar dalam sistem",
     *     operationId="getDepartmentList",
     *     tags={"Departments"},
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
     *                     @OA\Property(property="name", type="string", example="Bidang Pengendalian Pencemaran dan Kerusakan Lingkungan"),
     *                     @OA\Property(property="code", type="string", example="PPKL"),
     *                     @OA\Property(property="head_user_id", type="integer", nullable=true, example=5),
     *                     @OA\Property(property="description", type="string", nullable=true, example="Bidang yang menangani pengendalian pencemaran lingkungan"),
     *                     @OA\Property(property="is_active", type="boolean", example=true),
     *                     @OA\Property(property="created_at", type="string", format="date-time"),
     *                     @OA\Property(property="updated_at", type="string", format="date-time"),
     *                     @OA\Property(
     *                         property="head",
     *                         type="object",
     *                         nullable=true,
     *                         @OA\Property(property="id", type="integer", example=5),
     *                         @OA\Property(property="name", type="string", example="John Doe"),
     *                         @OA\Property(property="email", type="string", example="john@dlh.go.id")
     *                     ),
     *                     @OA\Property(property="users_count", type="integer", example=8)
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
            $departments = Departement::with(['head:id,name,email'])
                ->withCount('users')
                ->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $departments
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
     *     path="/api/departments/{id}",
     *     summary="Mendapatkan detail bidang berdasarkan ID",
     *     description="Mengembalikan detail bidang berdasarkan ID yang diberikan",
     *     operationId="getDepartmentById",
     *     tags={"Departments"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID bidang yang akan ditampilkan",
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
     *                 @OA\Property(property="name", type="string", example="Bidang Pengendalian Pencemaran dan Kerusakan Lingkungan"),
     *                 @OA\Property(property="code", type="string", example="PPKL"),
     *                 @OA\Property(property="head_user_id", type="integer", nullable=true, example=5),
     *                 @OA\Property(property="description", type="string", nullable=true, example="Bidang yang menangani pengendalian pencemaran lingkungan"),
     *                 @OA\Property(property="is_active", type="boolean", example=true),
     *                 @OA\Property(property="created_at", type="string", format="date-time"),
     *                 @OA\Property(property="updated_at", type="string", format="date-time"),
     *                 @OA\Property(
     *                     property="head",
     *                     type="object",
     *                     nullable=true,
     *                     @OA\Property(property="id", type="integer", example=5),
     *                     @OA\Property(property="name", type="string", example="John Doe"),
     *                     @OA\Property(property="email", type="string", example="john@dlh.go.id"),
     *                     @OA\Property(property="employee_number", type="string", example="198001012005011001")
     *                 ),
     *                 @OA\Property(
     *                     property="users",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=3),
     *                         @OA\Property(property="name", type="string", example="Jane Doe"),
     *                         @OA\Property(property="email", type="string", example="jane@dlh.go.id"),
     *                         @OA\Property(property="employee_number", type="string", example="198501012010012002")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Bidang tidak ditemukan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Bidang tidak ditemukan")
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
            $department = Departement::with(['head:id,name,email', 'users:id,name,email,department_id'])
                ->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $department
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bidang tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/departments",
     *     summary="Membuat bidang baru",
     *     description="Membuat bidang baru dalam sistem",
     *     operationId="storeDepartment",
     *     tags={"Departments"},
     *     security={{"bearerAuth": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","code"},
     *             @OA\Property(property="name", type="string", example="Bidang Pengendalian Pencemaran dan Kerusakan Lingkungan"),
     *             @OA\Property(property="code", type="string", example="PPKL"),
     *             @OA\Property(property="head_user_id", type="integer", nullable=true, example=5),
     *             @OA\Property(property="description", type="string", nullable=true, example="Bidang yang menangani pengendalian pencemaran lingkungan"),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Bidang berhasil dibuat",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Bidang berhasil dibuat"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Bidang Pengendalian Pencemaran dan Kerusakan Lingkungan"),
     *                 @OA\Property(property="code", type="string", example="PPKL"),
     *                 @OA\Property(property="head_user_id", type="integer", nullable=true, example=5),
     *                 @OA\Property(property="description", type="string", nullable=true, example="Bidang yang menangani pengendalian pencemaran lingkungan"),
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
     *                 @OA\Property(property="name", type="array", @OA\Items(type="string", example="Nama bidang wajib diisi")),
     *                 @OA\Property(property="code", type="array", @OA\Items(type="string", example="Kode bidang wajib diisi"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Gagal membuat bidang",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Gagal membuat bidang"),
     *             @OA\Property(property="error", type="string", example="Pesan kesalahan server internal")
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departements,code',
            'head_user_id' => 'nullable|exists:users,id',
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
            $department = Departement::create([
                'name' => $request->name,
                'code' => strtoupper($request->code),
                'head_user_id' => $request->head_user_id,
                'description' => $request->description,
                'is_active' => $request->is_active ?? true,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Bidang berhasil dibuat',
                'department' => $department
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal membuat bidang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/departments/{id}",
     *     summary="Memperbarui data bidang",
     *     description="Memperbarui data bidang berdasarkan ID",
     *     operationId="updateDepartment",
     *     tags={"Departments"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID bidang yang akan diperbarui",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Bidang Pengendalian Pencemaran dan Kerusakan Lingkungan"),
     *             @OA\Property(property="code", type="string", example="PPKL"),
     *             @OA\Property(property="head_user_id", type="integer", nullable=true, example=5),
     *             @OA\Property(property="description", type="string", nullable=true, example="Bidang yang menangani pengendalian pencemaran lingkungan"),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Bidang berhasil diperbarui",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Bidang berhasil diperbarui"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Bidang Pengendalian Pencemaran dan Kerusakan Lingkungan"),
     *                 @OA\Property(property="code", type="string", example="PPKL"),
     *                 @OA\Property(property="head_user_id", type="integer", nullable=true, example=5),
     *                 @OA\Property(property="description", type="string", nullable=true, example="Bidang yang menangani pengendalian pencemaran lingkungan"),
     *                 @OA\Property(property="is_active", type="boolean", example=true)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Bidang tidak ditemukan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Bidang tidak ditemukan")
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
     *                 @OA\Property(property="code", type="array", @OA\Items(type="string", example="Kode bidang sudah digunakan"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Gagal memperbarui bidang",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Gagal memperbarui bidang"),
     *             @OA\Property(property="error", type="string", example="Pesan kesalahan server internal")
     *         )
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:10|unique:departements,code,' . $id,
            'head_user_id' => 'nullable|exists:users,id',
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
            $department = Departement::findOrFail($id);

            $department->update([
                'name' => $request->name ?? $department->name,
                'code' => $request->code ? strtoupper($request->code) : $department->code,
                'head_user_id' => $request->head_user_id,
                'description' => $request->description ?? $department->description,
                'is_active' => $request->is_active ?? $department->is_active,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Bidang berhasil diperbarui',
                'department' => $department
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui bidang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/departments/{id}",
     *     summary="Menghapus bidang",
     *     description="Menghapus bidang berdasarkan ID (soft delete)",
     *     operationId="deleteDepartment",
     *     tags={"Departments"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID bidang yang akan dihapus",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Bidang berhasil dihapus",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Bidang berhasil dihapus")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bidang tidak dapat dihapus karena masih memiliki pegawai",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Bidang tidak dapat dihapus karena masih memiliki pegawai aktif")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Bidang tidak ditemukan",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Bidang tidak ditemukan")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Gagal menghapus bidang",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Gagal menghapus bidang"),
     *             @OA\Property(property="error", type="string", example="Pesan kesalahan server internal")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        try {
            $department = Departement::findOrFail($id);

            // Check if department has active users
            if ($department->users()->count() > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Bidang tidak dapat dihapus karena masih memiliki pegawai aktif'
                ], 400);
            }

            $department->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Bidang berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus bidang',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
