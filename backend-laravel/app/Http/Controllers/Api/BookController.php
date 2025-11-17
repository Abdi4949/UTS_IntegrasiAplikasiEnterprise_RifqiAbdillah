<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    /**
     * Get next available ID (fill gaps)
     */
    private function getNextAvailableId()
    {
        // Cari ID yang kosong (gap) di antara data yang ada
        $result = DB::select("
            SELECT t1.id + 1 AS next_id
            FROM books t1
            LEFT JOIN books t2 ON t1.id + 1 = t2.id
            WHERE t2.id IS NULL
            ORDER BY t1.id
            LIMIT 1
        ");

        if (!empty($result)) {
            return $result[0]->next_id;
        }

        // Jika tidak ada gap, ambil ID terakhir + 1
        $lastBook = Book::orderBy('id', 'desc')->first();
        return $lastBook ? $lastBook->id + 1 : 1;
    }

    /**
     * Display a listing of the books.
     */
    public function index(): JsonResponse
    {
        try {
            $books = Book::orderBy('id', 'asc')->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Data buku berhasil diambil',
                'data' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data buku',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created book with gap filling.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'jumlah_halaman' => 'required|integer|min:1',
            'kategori' => 'required|in:Fiksi,Non-Fiksi,Komik,Biografi,Sejarah,Teknologi',
            'isbn' => 'required|string|unique:books,isbn',
            'status' => 'nullable|in:Tersedia,Dipinjam'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Dapatkan ID berikutnya yang tersedia (mengisi gap)
            $nextId = $this->getNextAvailableId();
            
            // Buat data buku dengan ID spesifik
            $bookData = $request->all();
            $bookData['id'] = $nextId;
            
            // Insert dengan ID manual
            $book = new Book($bookData);
            $book->id = $nextId;
            $book->save();

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil ditambahkan dengan ID ' . $nextId,
                'data' => $book
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan buku',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified book.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $book = Book::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail buku berhasil diambil',
                'data' => $book
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified book.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $book = Book::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'judul' => 'required|string|max:255',
                'pengarang' => 'required|string|max:255',
                'penerbit' => 'required|string|max:255',
                'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
                'jumlah_halaman' => 'required|integer|min:1',
                'kategori' => 'required|in:Fiksi,Non-Fiksi,Komik,Biografi,Sejarah,Teknologi',
                'isbn' => 'required|string|unique:books,isbn,' . $id,
                'status' => 'nullable|in:Tersedia,Dipinjam'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $book->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil diupdate',
                'data' => $book
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate buku',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified book.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $book = Book::findOrFail($id);
            $book->delete();

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus buku',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search books by title, author, or ISBN
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->input('q', '');
            
            $books = Book::where('judul', 'LIKE', "%{$query}%")
                ->orWhere('pengarang', 'LIKE', "%{$query}%")
                ->orWhere('isbn', 'LIKE', "%{$query}%")
                ->orderBy('id', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Hasil pencarian',
                'data' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan pencarian',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available IDs (gaps in sequence)
     */
    public function getAvailableIds(): JsonResponse
    {
        try {
            $gaps = DB::select("
                SELECT t1.id + 1 AS gap_start, 
                       (SELECT MIN(t3.id) - 1 FROM books t3 WHERE t3.id > t1.id) AS gap_end
                FROM books t1
                WHERE NOT EXISTS (SELECT * FROM books t2 WHERE t2.id = t1.id + 1)
                AND t1.id < (SELECT MAX(id) FROM books)
                ORDER BY gap_start
            ");

            return response()->json([
                'success' => true,
                'message' => 'Gap IDs berhasil diambil',
                'data' => $gaps,
                'next_available_id' => $this->getNextAvailableId()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil gap IDs',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}