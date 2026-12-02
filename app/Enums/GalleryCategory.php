<?php

namespace App\Enums;

enum GalleryCategory: string
{
    case KegiatanBelajar = 'kegiatan-belajar';
    case Praktikum = 'praktikum';
    case Ekstrakurikuler = 'ekstrakurikuler';
    case FasilitasSekolah = 'fasilitas-sekolah';
    case KegiatanLainnya = 'kegiatan-lainnya';

    public function label(): string
    {
        return match ($this) {
            self::KegiatanBelajar => 'Kegiatan Belajar',
            self::Praktikum => 'Praktikum',
            self::Ekstrakurikuler => 'Ekstrakurikuler',
            self::FasilitasSekolah => 'Fasilitas Sekolah',
            self::KegiatanLainnya => 'Kegiatan Lainnya',
        };
    }
}
