<?php

namespace Database\Seeders;

use App\Enums\GalleryCategory;
use App\Models\Album;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    /**
     * @var array<string, array{title: string, description: string}>
     */
    private array $albumDefinitions = [
        GalleryCategory::KegiatanBelajar->value => [
            'title' => 'Kegiatan Belajar',
            'description' => 'Dokumentasi proses belajar mengajar, diskusi kelas, dan kegiatan akademik di SMK TI Dwiguna.',
        ],
        GalleryCategory::Praktikum->value => [
            'title' => 'Praktikum & Laboratorium',
            'description' => 'Momen praktikum dan penerapan keterampilan yang dipelajari siswa di laboratorium sekolah.',
        ],
        GalleryCategory::Ekstrakurikuler->value => [
            'title' => 'Ekstrakurikuler',
            'description' => 'Berbagai kegiatan ekstrakurikuler yang mengembangkan minat, bakat, dan kebersamaan siswa.',
        ],
        GalleryCategory::FasilitasSekolah->value => [
            'title' => 'Fasilitas Sekolah',
            'description' => 'Ruang belajar dan fasilitas SMK TI Dwiguna yang mendukung kegiatan sehari-hari siswa.',
        ],
    ];

    public function run(): void
    {
        Storage::disk('public')->makeDirectory('gallery');

        foreach ($this->albumDefinitions as $categoryValue => $definition) {
            Album::updateOrCreate(
                ['title' => $definition['title']],
                [
                    'category' => GalleryCategory::from($categoryValue),
                    'description' => $definition['description'],
                ],
            );
        }
    }
}
