<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Utilitas unggah / hapus gambar untuk halaman Kabar & Brosur (disk "public").
 */
final class FlyerImage
{
    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    public static function delete(?string $path): void
    {
        if (filled($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Pesan validasi unggahan gambar dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public static function messages(string $field, string $label): array
    {
        return [
            $field.'.image' => "Berkas {$label} harus berupa gambar.",
            $field.'.mimes' => "Format {$label} harus jpg, jpeg, png, atau webp.",
            $field.'.max' => "Ukuran {$label} maksimal 4MB.",
            $field.'.uploaded' => "{$label} gagal diunggah (kemungkinan melebihi batas ukuran server).",
        ];
    }
}
