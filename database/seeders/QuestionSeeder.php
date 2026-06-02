<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Category;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {

        Question::insert([
            [
                'judul' => 'Apa itu keselamatan?',
                'question' => 'Apa pengertian keselamatan menurut Alkitab?',
                'date' => '2026-05-20',
                'answer' => 'Keselamatan adalah anugerah Allah yang diterima melalui iman kepada Yesus Kristus.',
                'link_vid' => 'youtube.com/watch1',
                'timestamp_vid' => 120,
                'category_id' => 1
            ],
            [
                'judul' => 'Mengapa orang Kristen berdoa?',
                'question' => 'Apa tujuan doa dalam kehidupan Kristen?',
                'date' => '2026-05-22',
                'answer' => 'Doa merupakan sarana komunikasi dengan Tuhan.',
                'link_vid' => 'youtube.com/watch2',
                'timestamp_vid' => 85,
                'category_id' => 1
            ],
            [
                'judul' => 'Bagaimana menjadi pemimpin yang baik?',
                'question' => 'Apa prinsip kepemimpinan Kristen?',
                'date' => '2026-05-25',
                'answer' => 'Pemimpin Kristen melayani dan memberi teladan.',
                'link_vid' => 'youtube.com/watch3',
                'timestamp_vid' => 210,
                'category_id' => 2
            ],
            [
                'judul' => 'Bagaimana melayani dengan efektif?',
                'question' => 'Apa yang harus dilakukan agar pelayanan berdampak?',
                'date' => '2026-05-27',
                'answer' => 'Pelayanan yang efektif berfokus pada kasih dan kebutuhan jemaat.',
                'link_vid' => 'youtube.com/watch4',
                'timestamp_vid' => 150,
                'category_id' => 2
            ],
            [
                'judul' => 'Apa pentingnya pemuridan?',
                'question' => 'Mengapa orang percaya perlu dimuridkan?',
                'date' => '2026-05-30',
                'answer' => 'Pemuridan membantu pertumbuhan rohani yang sehat.',
                'link_vid' => 'youtube.com/watch5',
                'timestamp_vid' => 95,
                'category_id' => 4
            ]
        ]);
    }
}