<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama jika ada
        DB::table('books')->truncate();

        $books = [
            // Kategori Fiksi
            [
                'judul' => 'Harry Potter dan Batu Bertuah',
                'pengarang' => 'J.K. Rowling',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 1997,
                'jumlah_halaman' => 223,
                'kategori' => 'Fiksi',
                'isbn' => '978-602-03-0000-1',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Laskar Pelangi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'jumlah_halaman' => 529,
                'kategori' => 'Fiksi',
                'isbn' => '978-979-22-1511-6',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Perahu Kertas',
                'pengarang' => 'Dee Lestari',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2009,
                'jumlah_halaman' => 456,
                'kategori' => 'Fiksi',
                'isbn' => '978-979-22-4801-5',
                'status' => 'Dipinjam'
            ],
            [
                'judul' => 'Ayat-Ayat Cinta',
                'pengarang' => 'Habiburrahman El Shirazy',
                'penerbit' => 'Republika',
                'tahun_terbit' => 2004,
                'jumlah_halaman' => 419,
                'kategori' => 'Fiksi',
                'isbn' => '978-979-1227-83-7',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Ronggeng Dukuh Paruk',
                'pengarang' => 'Ahmad Tohari',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 1982,
                'jumlah_halaman' => 214,
                'kategori' => 'Fiksi',
                'isbn' => '978-979-22-0425-7',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Negeri 5 Menara',
                'pengarang' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2009,
                'jumlah_halaman' => 424,
                'kategori' => 'Fiksi',
                'isbn' => '978-979-22-5126-8',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Dilan: Dia adalah Dilanku Tahun 1990',
                'pengarang' => 'Pidi Baiq',
                'penerbit' => 'Pastel Books',
                'tahun_terbit' => 2014,
                'jumlah_halaman' => 332,
                'kategori' => 'Fiksi',
                'isbn' => '978-602-8811-75-4',
                'status' => 'Dipinjam'
            ],
            [
                'judul' => 'The Great Gatsby',
                'pengarang' => 'F. Scott Fitzgerald',
                'penerbit' => 'Scribner',
                'tahun_terbit' => 1925,
                'jumlah_halaman' => 180,
                'kategori' => 'Fiksi',
                'isbn' => '978-074-327-356-5',
                'status' => 'Tersedia'
            ],

            // Kategori Non-Fiksi
            [
                'judul' => 'Sapiens: A Brief History of Humankind',
                'pengarang' => 'Yuval Noah Harari',
                'penerbit' => 'Penguin Books',
                'tahun_terbit' => 2011,
                'jumlah_halaman' => 443,
                'kategori' => 'Non-Fiksi',
                'isbn' => '978-006-231-6098',
                'status' => 'Dipinjam'
            ],
            [
                'judul' => 'Atomic Habits',
                'pengarang' => 'James Clear',
                'penerbit' => 'Avery',
                'tahun_terbit' => 2018,
                'jumlah_halaman' => 320,
                'kategori' => 'Non-Fiksi',
                'isbn' => '978-073-521-1292',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'The Subtle Art of Not Giving a F*ck',
                'pengarang' => 'Mark Manson',
                'penerbit' => 'HarperOne',
                'tahun_terbit' => 2016,
                'jumlah_halaman' => 224,
                'kategori' => 'Non-Fiksi',
                'isbn' => '978-006-245-771-4',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Filosofi Teras',
                'pengarang' => 'Henry Manampiring',
                'penerbit' => 'Kompas Gramedia',
                'tahun_terbit' => 2018,
                'jumlah_halaman' => 320,
                'kategori' => 'Non-Fiksi',
                'isbn' => '978-602-03-5594-9',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Educated',
                'pengarang' => 'Tara Westover',
                'penerbit' => 'Random House',
                'tahun_terbit' => 2018,
                'jumlah_halaman' => 334,
                'kategori' => 'Non-Fiksi',
                'isbn' => '978-039-959-0524',
                'status' => 'Dipinjam'
            ],

            // Kategori Komik
            [
                'judul' => 'Naruto Volume 1',
                'pengarang' => 'Masashi Kishimoto',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 1999,
                'jumlah_halaman' => 192,
                'kategori' => 'Komik',
                'isbn' => '978-979-781-001-1',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'One Piece Volume 1',
                'pengarang' => 'Eiichiro Oda',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 1997,
                'jumlah_halaman' => 216,
                'kategori' => 'Komik',
                'isbn' => '978-979-781-002-8',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Attack on Titan Volume 1',
                'pengarang' => 'Hajime Isayama',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2009,
                'jumlah_halaman' => 194,
                'kategori' => 'Komik',
                'isbn' => '978-602-02-0123-4',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Death Note Volume 1',
                'pengarang' => 'Tsugumi Ohba',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2003,
                'jumlah_halaman' => 200,
                'kategori' => 'Komik',
                'isbn' => '978-979-781-003-5',
                'status' => 'Dipinjam'
            ],
            [
                'judul' => 'Si Juki: Lanjut',
                'pengarang' => 'Faza Meonk',
                'penerbit' => 'Bukune',
                'tahun_terbit' => 2014,
                'jumlah_halaman' => 156,
                'kategori' => 'Komik',
                'isbn' => '978-602-14-0258-9',
                'status' => 'Tersedia'
            ],

            // Kategori Biografi
            [
                'judul' => 'Steve Jobs',
                'pengarang' => 'Walter Isaacson',
                'penerbit' => 'Simon & Schuster',
                'tahun_terbit' => 2011,
                'jumlah_halaman' => 656,
                'kategori' => 'Biografi',
                'isbn' => '978-145-165-493-9',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Elon Musk: Tesla, SpaceX',
                'pengarang' => 'Ashlee Vance',
                'penerbit' => 'Ecco',
                'tahun_terbit' => 2015,
                'jumlah_halaman' => 400,
                'kategori' => 'Biografi',
                'isbn' => '978-006-230-1253',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Long Walk to Freedom',
                'pengarang' => 'Nelson Mandela',
                'penerbit' => 'Little Brown',
                'tahun_terbit' => 1994,
                'jumlah_halaman' => 656,
                'kategori' => 'Biografi',
                'isbn' => '978-031-632-7964',
                'status' => 'Dipinjam'
            ],
            [
                'judul' => 'Becoming',
                'pengarang' => 'Michelle Obama',
                'penerbit' => 'Crown Publishing',
                'tahun_terbit' => 2018,
                'jumlah_halaman' => 448,
                'kategori' => 'Biografi',
                'isbn' => '978-152-476-6845',
                'status' => 'Tersedia'
            ],

            // Kategori Sejarah
            [
                'judul' => 'Bumi Manusia',
                'pengarang' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'jumlah_halaman' => 535,
                'kategori' => 'Sejarah',
                'isbn' => '978-979-8926-63-4',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'The Diary of a Young Girl',
                'pengarang' => 'Anne Frank',
                'penerbit' => 'Contact Publishing',
                'tahun_terbit' => 1947,
                'jumlah_halaman' => 283,
                'kategori' => 'Sejarah',
                'isbn' => '978-055-329-9534',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'A Short History of Nearly Everything',
                'pengarang' => 'Bill Bryson',
                'penerbit' => 'Broadway Books',
                'tahun_terbit' => 2003,
                'jumlah_halaman' => 544,
                'kategori' => 'Sejarah',
                'isbn' => '978-076-790-8179',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Guns, Germs, and Steel',
                'pengarang' => 'Jared Diamond',
                'penerbit' => 'W. W. Norton',
                'tahun_terbit' => 1997,
                'jumlah_halaman' => 480,
                'kategori' => 'Sejarah',
                'isbn' => '978-039-331-755-8',
                'status' => 'Dipinjam'
            ],

            // Kategori Teknologi
            [
                'judul' => 'Clean Code',
                'pengarang' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => 2008,
                'jumlah_halaman' => 464,
                'kategori' => 'Teknologi',
                'isbn' => '978-013-235-088-4',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'The Pragmatic Programmer',
                'pengarang' => 'Andrew Hunt',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 1999,
                'jumlah_halaman' => 352,
                'kategori' => 'Teknologi',
                'isbn' => '978-020-161-622-4',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Artificial Intelligence: A Modern Approach',
                'pengarang' => 'Stuart Russell',
                'penerbit' => 'Pearson',
                'tahun_terbit' => 1995,
                'jumlah_halaman' => 1152,
                'kategori' => 'Teknologi',
                'isbn' => '978-013-461-099-3',
                'status' => 'Tersedia'
            ],
            [
                'judul' => 'Introduction to Algorithms',
                'pengarang' => 'Thomas H. Cormen',
                'penerbit' => 'MIT Press',
                'tahun_terbit' => 1990,
                'jumlah_halaman' => 1312,
                'kategori' => 'Teknologi',
                'isbn' => '978-026-203-384-8',
                'status' => 'Dipinjam'
            ],
            [
                'judul' => 'The Innovators',
                'pengarang' => 'Walter Isaacson',
                'penerbit' => 'Simon & Schuster',
                'tahun_terbit' => 2014,
                'jumlah_halaman' => 542,
                'kategori' => 'Teknologi',
                'isbn' => '978-147-677-176-7',
                'status' => 'Tersedia'
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        echo "✅ Berhasil menambahkan " . count($books) . " buku dummy\n";
    }
}