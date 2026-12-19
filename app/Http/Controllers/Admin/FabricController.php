<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fabric;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FabricController extends Controller
{
    public function index(): View
    {
        return view('admin.fabrics.index', [
            'fabrics' => Fabric::query()->ordered()->get(),
        ]);
    }

    public function edit(Fabric $fabric): View
    {
        return view('admin.fabrics.edit', [
            'fabric' => $fabric,
        ]);
    }

    public function update(Request $request, Fabric $fabric): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'price_per_piece' => ['required', 'integer', 'min:0'],
            'price_addon_atelier' => ['required', 'integer', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0', 'max:100000'],
            'cabinet_enabled' => ['sometimes', 'boolean'],
            'cabinet_slot_order' => ['nullable', 'integer', 'min:1', 'max:9'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['sometimes', 'boolean'],
        ], [
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format foto kain harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto kain maksimal 4MB.',
            'image.uploaded' => 'Foto kain gagal diunggah (kemungkinan melebihi batas ukuran server).',
        ]);

        $data = [
            'name' => $validated['name'],
            'price_per_piece' => (int) $validated['price_per_piece'],
            'price_addon_atelier' => (int) $validated['price_addon_atelier'],
            'stock_qty' => (int) $validated['stock_qty'],
            'cabinet_enabled' => $request->boolean('cabinet_enabled'),
            'cabinet_slot_order' => $validated['cabinet_slot_order'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? $fabric->sort_order),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($fabric->image_path);
            $data['image_path'] = $request->file('image')->store('fabrics', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($fabric->image_path);
            $data['image_path'] = null;
        }

        $fabric->update($data);

        return redirect()
            ->route('admin.fabrics.edit', $fabric)
            ->with('status', "Data kain {$fabric->name} berhasil diperbarui.");
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
