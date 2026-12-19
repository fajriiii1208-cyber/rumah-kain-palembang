<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GarmentStyle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GarmentController extends Controller
{
    public function index(): View
    {
        return view('admin.garments.index', [
            'garments' => GarmentStyle::query()->ordered()->get(),
        ]);
    }

    public function edit(GarmentStyle $garment): View
    {
        return view('admin.garments.edit', [
            'garment' => $garment,
        ]);
    }

    public function update(Request $request, GarmentStyle $garment): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'base_price' => ['required', 'integer', 'min:0'],
            'base_meters' => ['required', 'numeric', 'min:0.5', 'max:20'],
            'badge_text' => ['nullable', 'string', 'max:40'],
            'accent_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['sometimes', 'boolean'],
        ], [
            'accent_hex.regex' => 'Warna aksen harus berformat hex 6 digit, contoh #5A0F24.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format foto busana harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto busana maksimal 4MB.',
            'image.uploaded' => 'Foto busana gagal diunggah (kemungkinan melebihi batas ukuran server).',
        ]);

        $data = [
            'name' => $validated['name'],
            'base_price' => (int) $validated['base_price'],
            'base_meters' => round((float) $validated['base_meters'], 2),
            'badge_text' => filled($validated['badge_text'] ?? null) ? $validated['badge_text'] : null,
            'accent_hex' => strtoupper($validated['accent_hex']),
            'sort_order' => (int) ($validated['sort_order'] ?? $garment->sort_order),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($garment->image_path);
            $data['image_path'] = $request->file('image')->store('garments', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($garment->image_path);
            $data['image_path'] = null;
        }

        $garment->update($data);

        return redirect()
            ->route('admin.garments.edit', $garment)
            ->with('status', "Data model busana {$garment->name} berhasil diperbarui.");
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
