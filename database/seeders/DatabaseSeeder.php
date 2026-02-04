<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Book;
use App\Models\Member;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        //seed categories
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Buku-buku fiksi dan novel'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku-buku non-fiksi dan ensiklopedia'],
            ['name' => 'Teknologi', 'description' => 'Buku-buku tentang teknologi dan pemrograman'],
            ['name' => 'Sejarah', 'description' => 'Buku-buku tentang sejarah dan biografi'],
            ['name' => 'Sains', 'description' => 'Buku-buku sains dan penelitian'],
            ['name' => 'Agama', 'description' => 'Buku-buku keagamaan dan spiritual'],
            ['name' => 'Anak-anak', 'description' => 'Buku-buku untuk anak-anak'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        //seed books
        $books = [
            [
                'category_id' => 1,
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'isbn' => '9789793062792',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2005,
                'stock' => 5,
                'description' => 'Novel tentang perjuangan 10 anak Belitung dalam menempuh pendidikan'
            ],
            [
                'category_id' => 1,
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'isbn' => '9789799101129',
                'publisher' => 'Hasta Mitra',
                'publication_year' => 1980,
                'stock' => 3,
                'description' => 'Tetralogi Buru bagian pertama'
            ],
            [
                'category_id' => 3,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'publisher' => 'Prentice Hall',
                'publication_year' => 2008,
                'stock' => 4,
                'description' => 'Panduan menulis kode yang bersih dan maintainable'
            ],
            [
                'category_id' => 3,
                'title' => 'Design Patterns',
                'author' => 'Erich Gamma',
                'isbn' => '9780201633610',
                'publisher' => 'Addison-Wesley',
                'publication_year' => 1994,
                'stock' => 2,
                'description' => 'Buku klasik tentang design patterns dalam software engineering'
            ],
            [
                'category_id' => 5,
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'isbn' => '9780553380163',
                'publisher' => 'Bantam Books',
                'publication_year' => 1988,
                'stock' => 3,
                'description' => 'Penjelasan tentang kosmologi dan fisika kuantum'
            ],
            [
                'category_id' => 4,
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'publisher' => 'Harper',
                'publication_year' => 2014,
                'stock' => 6,
                'description' => 'Sejarah singkat umat manusia'
            ],
            [
                'category_id' => 7,
                'title' => 'Si Kancil Cerdik',
                'author' => 'Tim Penulis',
                'isbn' => '9786020328942',
                'publisher' => 'Gramedia',
                'publication_year' => 2016,
                'stock' => 8,
                'description' => 'Kumpulan cerita Si Kancil untuk anak-anak'
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        //seed members
        $members = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@email.com',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 123, Jakarta',
                'join_date' => Carbon::now()->subMonths(6)
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nur@email.com',
                'phone' => '082345678901',
                'address' => 'Jl. Sudirman No. 45, Bandung',
                'join_date' => Carbon::now()->subMonths(4)
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@email.com',
                'phone' => '083456789012',
                'address' => 'Jl. Gatot Subroto No. 67, Surabaya',
                'join_date' => Carbon::now()->subMonths(3)
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@email.com',
                'phone' => '084567890123',
                'address' => 'Jl. Asia Afrika No. 89, Yogyakarta',
                'join_date' => Carbon::now()->subMonths(2)
            ],
            [
                'name' => 'Eko Prasetyo',
                'email' => 'eko.prasetyo@email.com',
                'phone' => '085678901234',
                'address' => 'Jl. Diponegoro No. 12, Semarang',
                'join_date' => Carbon::now()->subMonth()
            ],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }

        $this->command->info('Database seeded successfully!');
    }
}
