<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    private $apiUrl = 'http://127.0.0.1:8000/api/books';

    /**
     * Get all books from Laravel API
     */
    public function getAllBooks()
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->request('GET', $this->apiUrl, [
                'http_errors' => false,
                'timeout' => 10,
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode === 200) {
                $body = $response->getBody();
                $result = json_decode($body, true);
                
                log_message('info', 'getAllBooks - Status: ' . $statusCode);
                log_message('info', 'getAllBooks - Response: ' . $body);
                
                if (isset($result['success']) && $result['success'] === true) {
                    return $result['data'] ?? [];
                }
            }
            
            log_message('error', 'getAllBooks - Failed with status: ' . $statusCode);
            return [];
            
        } catch (\Exception $e) {
            log_message('error', 'getAllBooks - Exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get single book by ID from Laravel API
     */
    public function getBook($id)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->request('GET', $this->apiUrl . '/' . $id, [
                'http_errors' => false,
                'timeout' => 10,
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode === 200) {
                $body = $response->getBody();
                $result = json_decode($body, true);
                
                log_message('info', 'getBook - ID: ' . $id . ' - Status: ' . $statusCode);
                
                if (isset($result['success']) && $result['success'] === true) {
                    return $result['data'] ?? null;
                }
            }
            
            log_message('error', 'getBook - ID: ' . $id . ' - Failed with status: ' . $statusCode);
            return null;
            
        } catch (\Exception $e) {
            log_message('error', 'getBook - ID: ' . $id . ' - Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create new book via Laravel API
     */
    public function createBook($data)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            // Prepare data
            $postData = [
                'judul' => $data['judul'],
                'pengarang' => $data['pengarang'],
                'penerbit' => $data['penerbit'],
                'tahun_terbit' => (int) $data['tahun_terbit'],
                'jumlah_halaman' => (int) $data['jumlah_halaman'],
                'kategori' => $data['kategori'],
                'isbn' => $data['isbn'],
                'status' => $data['status'] ?? 'Tersedia'
            ];
            
            log_message('info', 'createBook - Sending data: ' . json_encode($postData));
            
            $response = $client->request('POST', $this->apiUrl, [
                'http_errors' => false,
                'timeout' => 10,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'body' => json_encode($postData)
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $result = json_decode($body, true);
            
            log_message('info', 'createBook - Status: ' . $statusCode);
            log_message('info', 'createBook - Response: ' . $body);
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'createBook - Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Gagal terhubung ke server: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update book via Laravel API
     */
    public function updateBook($id, $data)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            // Prepare data
            $putData = [
                'judul' => $data['judul'],
                'pengarang' => $data['pengarang'],
                'penerbit' => $data['penerbit'],
                'tahun_terbit' => (int) $data['tahun_terbit'],
                'jumlah_halaman' => (int) $data['jumlah_halaman'],
                'kategori' => $data['kategori'],
                'isbn' => $data['isbn'],
                'status' => $data['status'] ?? 'Tersedia'
            ];
            
            log_message('info', 'updateBook - ID: ' . $id . ' - Sending data: ' . json_encode($putData));
            
            $response = $client->request('PUT', $this->apiUrl . '/' . $id, [
                'http_errors' => false,
                'timeout' => 10,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'body' => json_encode($putData)
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $result = json_decode($body, true);
            
            log_message('info', 'updateBook - ID: ' . $id . ' - Status: ' . $statusCode);
            log_message('info', 'updateBook - Response: ' . $body);
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'updateBook - ID: ' . $id . ' - Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Gagal terhubung ke server: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete book via Laravel API
     */
    public function deleteBook($id)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            log_message('info', 'deleteBook - ID: ' . $id);
            
            $response = $client->request('DELETE', $this->apiUrl . '/' . $id, [
                'http_errors' => false,
                'timeout' => 10,
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $result = json_decode($body, true);
            
            log_message('info', 'deleteBook - ID: ' . $id . ' - Status: ' . $statusCode);
            log_message('info', 'deleteBook - Response: ' . $body);
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'deleteBook - ID: ' . $id . ' - Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Gagal terhubung ke server: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Search books via Laravel API
     */
    public function searchBooks($query)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $url = $this->apiUrl . '/search?q=' . urlencode($query);
            
            log_message('info', 'searchBooks - Query: ' . $query);
            
            $response = $client->request('GET', $url, [
                'http_errors' => false,
                'timeout' => 10,
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);
            
            $statusCode = $response->getStatusCode();
            
            if ($statusCode === 200) {
                $body = $response->getBody();
                $result = json_decode($body, true);
                
                log_message('info', 'searchBooks - Status: ' . $statusCode);
                
                if (isset($result['success']) && $result['success'] === true) {
                    return $result['data'] ?? [];
                }
            }
            
            return [];
            
        } catch (\Exception $e) {
            log_message('error', 'searchBooks - Exception: ' . $e->getMessage());
            return [];
        }
    }
}