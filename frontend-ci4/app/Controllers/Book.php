<?php

namespace App\Controllers;

use App\Models\BookModel;

class Book extends BaseController
{
    protected $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
        helper(['form', 'url']);
    }

    /**
     * Display list of books (READ)
     */
    public function index()
    {
        log_message('info', '========== INDEX: Fetching all books from API ==========');
        
        $books = $this->bookModel->getAllBooks();
        
        log_message('info', 'INDEX: Total books fetched: ' . count($books));
        
        $data = [
            'title' => 'Daftar Buku',
            'books' => $books
        ];
        
        return view('books/index', $data);
    }

    /**
     * Show create form
     */
    public function create()
    {
        log_message('info', '========== CREATE FORM: Display create form ==========');
        
        $data['title'] = 'Tambah Buku Baru';
        return view('books/create', $data);
    }

    /**
     * Store new book (CREATE via API)
     */
    public function store()
    {
        log_message('info', '========== STORE: Creating new book via API ==========');
        
        // Validasi input
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'judul' => [
                'label' => 'Judul',
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'min_length' => '{field} minimal 3 karakter',
                    'max_length' => '{field} maksimal 255 karakter'
                ]
            ],
            'pengarang' => [
                'label' => 'Pengarang',
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'min_length' => '{field} minimal 3 karakter'
                ]
            ],
            'penerbit' => [
                'label' => 'Penerbit',
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'min_length' => '{field} minimal 3 karakter'
                ]
            ],
            'tahun_terbit' => [
                'label' => 'Tahun Terbit',
                'rules' => 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'numeric' => '{field} harus berupa angka',
                    'greater_than_equal_to' => '{field} minimal tahun 1900',
                    'less_than_equal_to' => '{field} maksimal tahun ' . date('Y')
                ]
            ],
            'jumlah_halaman' => [
                'label' => 'Jumlah Halaman',
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'numeric' => '{field} harus berupa angka',
                    'greater_than' => '{field} harus lebih dari 0'
                ]
            ],
            'kategori' => [
                'label' => 'Kategori',
                'rules' => 'required|in_list[Fiksi,Non-Fiksi,Komik,Biografi,Sejarah,Teknologi]',
                'errors' => [
                    'required' => '{field} harus dipilih',
                    'in_list' => '{field} tidak valid'
                ]
            ],
            'isbn' => [
                'label' => 'ISBN',
                'rules' => 'required|min_length[10]|max_length[20]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'min_length' => '{field} minimal 10 karakter'
                ]
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Tersedia,Dipinjam]',
                'errors' => [
                    'required' => '{field} harus dipilih',
                    'in_list' => '{field} tidak valid'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            log_message('error', 'STORE: Validation failed');
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data dari form
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
            'status' => $this->request->getPost('status')
        ];

        log_message('info', 'STORE: Data to send: ' . json_encode($data));

        // Kirim ke API Laravel
        $result = $this->bookModel->createBook($data);

        log_message('info', 'STORE: API Result: ' . json_encode($result));

        if (isset($result['success']) && $result['success'] === true) {
            log_message('info', 'STORE: Book created successfully');
            return redirect()->to('/books')->with('success', $result['message'] ?? 'Buku berhasil ditambahkan');
        } else {
            $errorMessage = $result['message'] ?? 'Gagal menambahkan buku';
            
            // Tampilkan error validasi dari Laravel jika ada
            if (isset($result['errors'])) {
                $errorDetails = [];
                foreach ($result['errors'] as $field => $messages) {
                    if (is_array($messages)) {
                        $errorDetails[] = implode(', ', $messages);
                    } else {
                        $errorDetails[] = $messages;
                    }
                }
                $errorMessage .= ': ' . implode('; ', $errorDetails);
            }
            
            log_message('error', 'STORE: Failed - ' . $errorMessage);
            return redirect()->back()->with('error', $errorMessage)->withInput();
        }
    }

    /**
     * Show edit form (READ single book)
     */
    public function edit($id)
    {
        log_message('info', '========== EDIT FORM: Fetching book ID ' . $id . ' from API ==========');
        
        $book = $this->bookModel->getBook($id);
        
        if (!$book) {
            log_message('error', 'EDIT FORM: Book ID ' . $id . ' not found');
            return redirect()->to('/books')->with('error', 'Buku tidak ditemukan');
        }
        
        log_message('info', 'EDIT FORM: Book found - ' . $book['judul']);
        
        $data = [
            'title' => 'Edit Buku',
            'book' => $book
        ];
        
        return view('books/edit', $data);
    }

    /**
     * Update book (UPDATE via API)
     */
    public function update($id)
    {
        log_message('info', '========== UPDATE: Updating book ID ' . $id . ' via API ==========');
        
        // Validasi input
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'judul' => [
                'label' => 'Judul',
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'min_length' => '{field} minimal 3 karakter'
                ]
            ],
            'pengarang' => [
                'label' => 'Pengarang',
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'min_length' => '{field} minimal 3 karakter'
                ]
            ],
            'penerbit' => [
                'label' => 'Penerbit',
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'min_length' => '{field} minimal 3 karakter'
                ]
            ],
            'tahun_terbit' => [
                'label' => 'Tahun Terbit',
                'rules' => 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'numeric' => '{field} harus berupa angka'
                ]
            ],
            'jumlah_halaman' => [
                'label' => 'Jumlah Halaman',
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'numeric' => '{field} harus berupa angka'
                ]
            ],
            'kategori' => [
                'label' => 'Kategori',
                'rules' => 'required|in_list[Fiksi,Non-Fiksi,Komik,Biografi,Sejarah,Teknologi]',
                'errors' => [
                    'required' => '{field} harus dipilih'
                ]
            ],
            'isbn' => [
                'label' => 'ISBN',
                'rules' => 'required|min_length[10]|max_length[20]',
                'errors' => [
                    'required' => '{field} harus diisi'
                ]
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Tersedia,Dipinjam]',
                'errors' => [
                    'required' => '{field} harus dipilih'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            log_message('error', 'UPDATE: Validation failed for ID ' . $id);
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data dari form
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
            'status' => $this->request->getPost('status')
        ];

        log_message('info', 'UPDATE: Data to send for ID ' . $id . ': ' . json_encode($data));

        // Kirim ke API Laravel
        $result = $this->bookModel->updateBook($id, $data);

        log_message('info', 'UPDATE: API Result for ID ' . $id . ': ' . json_encode($result));

        if (isset($result['success']) && $result['success'] === true) {
            log_message('info', 'UPDATE: Book ID ' . $id . ' updated successfully');
            return redirect()->to('/books')->with('success', $result['message'] ?? 'Buku berhasil diupdate');
        } else {
            $errorMessage = $result['message'] ?? 'Gagal mengupdate buku';
            
            // Tampilkan error validasi dari Laravel jika ada
            if (isset($result['errors'])) {
                $errorDetails = [];
                foreach ($result['errors'] as $field => $messages) {
                    if (is_array($messages)) {
                        $errorDetails[] = implode(', ', $messages);
                    } else {
                        $errorDetails[] = $messages;
                    }
                }
                $errorMessage .= ': ' . implode('; ', $errorDetails);
            }
            
            log_message('error', 'UPDATE: Failed for ID ' . $id . ' - ' . $errorMessage);
            return redirect()->back()->with('error', $errorMessage)->withInput();
        }
    }

    /**
     * Delete book (DELETE via API)
     */
    public function delete($id)
    {
        log_message('info', '========== DELETE: Deleting book ID ' . $id . ' via API ==========');
        
        $result = $this->bookModel->deleteBook($id);

        log_message('info', 'DELETE: API Result for ID ' . $id . ': ' . json_encode($result));

        if (isset($result['success']) && $result['success'] === true) {
            log_message('info', 'DELETE: Book ID ' . $id . ' deleted successfully');
            return redirect()->to('/books')->with('success', $result['message'] ?? 'Buku berhasil dihapus');
        } else {
            log_message('error', 'DELETE: Failed for ID ' . $id);
            return redirect()->to('/books')->with('error', $result['message'] ?? 'Gagal menghapus buku');
        }
    }

    /**
     * Show book details (READ single book)
     */
    public function show($id)
    {
        log_message('info', '========== SHOW: Fetching book ID ' . $id . ' from API ==========');
        
        $book = $this->bookModel->getBook($id);
        
        if (!$book) {
            log_message('error', 'SHOW: Book ID ' . $id . ' not found');
            return redirect()->to('/books')->with('error', 'Buku tidak ditemukan');
        }
        
        log_message('info', 'SHOW: Book found - ' . $book['judul']);
        
        $data = [
            'title' => 'Detail Buku',
            'book' => $book
        ];
        
        return view('books/show', $data);
    }
}