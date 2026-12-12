<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $novel = Category::where('name', 'Novel')->first();
        $cerpen = Category::where('name', 'Cerpen')->first();
        $komik = Category::where('name', 'Komik')->first();

        $books = [
            [
                'category_id' => $novel->id,
                'title' => 'Surat untuk Hujan',
                'author' => 'Raka Pratama',
                'description' => 'Kisah perjalanan dua sahabat yang bertemu kembali setelah sepuluh tahun.',
                'price' => 75000,
                'stock' => 10,
                'image' => 'gambar/cerita1.png',
            ],
            [
                'category_id' => $novel->id,
                'title' => 'Kode Rahasia Kelas 12',
                'author' => 'Nadia Putri',
                'description' => 'Rahasia di balik kode program yang membuat kelas 12 menjadi lebih menarik.',
                'price' => 55000,
                'stock' => 8,
                'image' => 'gambar/cerita2.png',
            ],
            [
                'category_id' => $novel->id,
                'title' => 'Negeri di balik awan',
                'author' => 'Dimas Saputra',
                'description' => 'Petualangan seorang pemuda yang mencari arti hidup di negeri yang tersembunyi di balik awan.',
                'price' => 89000,
                'stock' => 0,
                'image' => 'gambar/cerita3.png',
            ],
            [
                'category_id' => $komik->id,
                'title' => 'Asrama Lantai Tiga',
                'author' => 'Fajar Nugroho',
                'description' => 'Komik komedi kehidupan sehari-hari mahasiswa tingkat akhir.',
                'price' => 45000,
                'stock' => 15,
                'image' => 'gambar/cerita4.png',
            ],
            [
                'category_id' => $cerpen->id,
                'title' => 'Kopi Pertama di Bulan Juni',
                'author' => 'Alya Rahma',
                'description' => 'Cerita tentang pertemuan pertama di kafe selama bulan Juni.',
                'price' => 62000,
                'stock' => 6,
                'image' => 'gambar/cerita5.png',
            ],
            [
                'category_id' => $komik->id,
                'title' => 'Petualangan Si Kancil Digital',
                'author' => 'Bima Wijaya',
                'description' => 'Petualangan lucu si kancil dalam dunia digital.',
                'price' => 78000,
                'stock' => 12,
                'image' => 'gambar/cerita6.png',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}