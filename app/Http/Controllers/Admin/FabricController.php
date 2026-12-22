<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fabric;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FabricController extends Controller
{
    /**
     * Pilihan jenis asal kain untuk formulir Panel Penjual.
     *
     * @var array<string, string>
     */
    public const ORIGIN_TYPES = [
        'songket' => 'Songket',
        'jumputan' => 'Jumputan',
        'tenun_kombinasi' => 'Tenun Kombinasi',
        'motif_modern' => 'Motif Modern',
        'songket_jumputan' => 'Songket Jumputan',
    ];

    /**
     * Pilihan motif prosedural SVG untuk etalase.
     *
     * @var array<string, string>
     */
    public const PATTERN_OPTIONS = [
        'gambir_diamond' => 'Belah Ketupat Gambir',
        'sriwijaya_star' => 'Bintang Sriwijaya',
        'jumputan_dot' => 'Titik Jumputan',
        'chevron_gold' => 'Zig-zag Tumpal Emas',
        'magenta_wave' => 'Gelombang Magenta',
        'indigo_lattice' => 'Jala Indigo',
        'runway_medallion' => 'Medali Panggung',
        'rose_tie_dye' => 'Ikat Celup Rose',
        'limar_stripe' => 'Garis Limar',
    ];

    public function index(): View
    {
        return view('admin.fabrics.index', [
            'fabrics' => Fabric::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.fabrics.form', [
            'fabric' => new Fabric([
                'origin_type' => 'songket',
                'pattern_key' => 'gambir_diamond',
                'description' => '',
                'price_addon_atelier' => 0,
                'meters_per_piece' => 2.00,
                'width_cm' => 115,
                'primary_hex' => '#5A0F24',
                'secondary_hex' => '#3B0716',
                'motif_hex' => '#D4AF37',
                'cabinet_enabled' => true,
                'stock_qty' => 20,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => ((int) Fabric::query()->max('sort_order')) + 1,
            ]),
            'originTypes' => self::ORIGIN_TYPES,
            'patternOptions' => self::PATTERN_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFabric($request);
        $name = trim($validated['name']);

        $data = [
            'slug' => $this->uniqueSlug($name),
            'sku' => $this->nextSku(),
            'name' => $name,
            'short_label' => $this->shortLabel($validated['short_label'] ?? null, $name),
            'origin_type' => $validated['origin_type'] ?? 'songket',
            'description' => (string) ($validated['description'] ?? ''),
            'story_note' => filled($validated['story_note'] ?? null) ? trim((string) $validated['story_note']) : null,
            'price_per_piece' => (int) $validated['price_per_piece'],
            'price_addon_atelier' => (int) $validated['price_addon_atelier'],
            'meters_per_piece' => round((float) ($validated['meters_per_piece'] ?? 2.00), 2),
            'width_cm' => (int) ($validated['width_cm'] ?? 115),
            'primary_hex' => strtoupper($validated['primary_hex'] ?? '#5A0F24'),
            'secondary_hex' => strtoupper($validated['secondary_hex'] ?? '#3B0716'),
            'motif_hex' => strtoupper($validated['motif_hex'] ?? '#D4AF37'),
            'pattern_key' => $validated['pattern_key'] ?? 'gambir_diamond',
            'cabinet_enabled' => $request->boolean('cabinet_enabled'),
            'cabinet_slot_order' => $validated['cabinet_slot_order'] ?? null,
            'stock_qty' => (int) $validated['stock_qty'],
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? ((int) Fabric::query()->max('sort_order') + 1)),
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('fabrics', 'public');
        }

        $fabric = Fabric::query()->create($data);

        return redirect()
            ->route('admin.fabrics.edit', $fabric)
            ->with('status', "Kain {$fabric->name} berhasil ditambahkan.");
    }

    public function edit(Fabric $fabric): View
    {
        return view('admin.fabrics.form', [
            'fabric' => $fabric,
            'originTypes' => self::ORIGIN_TYPES,
            'patternOptions' => self::PATTERN_OPTIONS,
        ]);
    }

    public function update(Request $request, Fabric $fabric): RedirectResponse
    {
        $validated = $this->validateFabric($request);
        $name = trim($validated['name']);

        $data = [
            'name' => $name,
            'short_label' => $this->shortLabel($validated['short_label'] ?? null, $name),
            'origin_type' => filled($validated['origin_type'] ?? null) ? $validated['origin_type'] : $fabric->origin_type,
            'description' => array_key_exists('description', $validated) ? (string) ($validated['description'] ?? '') : $fabric->description,
            'story_note' => array_key_exists('story_note', $validated)
                ? (filled($validated['story_note'] ?? null) ? trim((string) $validated['story_note']) : null)
                : $fabric->story_note,
            'price_per_piece' => (int) $validated['price_per_piece'],
            'price_addon_atelier' => (int) $validated['price_addon_atelier'],
            'meters_per_piece' => round((float) ($validated['meters_per_piece'] ?? $fabric->meters_per_piece), 2),
            'width_cm' => (int) ($validated['width_cm'] ?? $fabric->width_cm),
            'primary_hex' => strtoupper($validated['primary_hex'] ?? $fabric->primary_hex),
            'secondary_hex' => strtoupper($validated['secondary_hex'] ?? $fabric->secondary_hex),
            'motif_hex' => strtoupper($validated['motif_hex'] ?? $fabric->motif_hex),
            'pattern_key' => filled($validated['pattern_key'] ?? null) ? $validated['pattern_key'] : $fabric->pattern_key,
            'cabinet_enabled' => $request->boolean('cabinet_enabled'),
            'cabinet_slot_order' => $validated['cabinet_slot_order'] ?? null,
            'stock_qty' => (int) $validated['stock_qty'],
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

    public function destroy(Fabric $fabric): RedirectResponse
    {
        $name = $fabric->name;
        $this->deleteStoredImage($fabric->image_path);
        $fabric->delete();

        return redirect()
            ->route('admin.fabrics.index')
            ->with('status', "Kain {$name} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFabric(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'short_label' => ['nullable', 'string', 'max:40'],
            'origin_type' => ['nullable', Rule::in(array_keys(self::ORIGIN_TYPES))],
            'description' => ['nullable', 'string', 'max:5000'],
            'story_note' => ['nullable', 'string', 'max:255'],
            'price_per_piece' => ['required', 'integer', 'min:0'],
            'price_addon_atelier' => ['required', 'integer', 'min:0'],
            'meters_per_piece' => ['nullable', 'numeric', 'min:0.5', 'max:20'],
            'width_cm' => ['nullable', 'integer', 'min:30', 'max:500'],
            'primary_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'motif_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'pattern_key' => ['nullable', Rule::in(array_keys(self::PATTERN_OPTIONS))],
            'stock_qty' => ['required', 'integer', 'min:0', 'max:100000'],
            'cabinet_enabled' => ['sometimes', 'boolean'],
            'cabinet_slot_order' => ['nullable', 'integer', 'min:1', 'max:9'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['sometimes', 'boolean'],
        ], [
            'primary_hex.regex' => 'Warna primer harus berformat hex 6 digit, contoh #5A0F24.',
            'secondary_hex.regex' => 'Warna sekunder harus berformat hex 6 digit, contoh #3B0716.',
            'motif_hex.regex' => 'Warna motif harus berformat hex 6 digit, contoh #D4AF37.',
            'origin_type.in' => 'Jenis kain tidak dikenali.',
            'pattern_key.in' => 'Motif prosedural tidak dikenali.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format foto kain harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto kain maksimal 4MB.',
            'image.uploaded' => 'Foto kain gagal diunggah (kemungkinan melebihi batas ukuran server).',
        ]);
    }

    private function shortLabel(?string $value, string $name): string
    {
        if (filled($value)) {
            return trim($value);
        }

        return Str::limit(trim($name), 40, '');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::limit(Str::slug($name) ?: 'kain', 70, '');
        $slug = $base;
        $counter = 2;

        while (Fabric::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function nextSku(): string
    {
        $max = 0;

        foreach (Fabric::query()->where('sku', 'like', 'RKP-KW-%')->pluck('sku') as $sku) {
            if (preg_match('/^RKP-KW-(\d+)$/', (string) $sku, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        $next = $max + 1;

        do {
            $sku = 'RKP-KW-'.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $next++;
        } while (Fabric::query()->where('sku', $sku)->exists());

        return $sku;
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
