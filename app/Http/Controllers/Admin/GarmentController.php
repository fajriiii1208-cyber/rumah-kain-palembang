<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\GarmentCategory;
use App\Http\Controllers\Controller;
use App\Models\GarmentStyle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GarmentController extends Controller
{
    /**
     * Pilihan ilustrasi SVG prosedural untuk model busana.
     *
     * @var array<string, string>
     */
    public const SVG_OPTIONS = [
        'gamis_asymmetric' => 'Gamis Panel Asimetris',
        'tunic_colorblock' => 'Setelan Tunik & Rok',
        'sarimbit_pair' => 'Sarimbit Pasangan',
        'runway_structured' => 'Busana Panggung',
        'jacket_men' => 'Jaket Pria',
        'shirt_men' => 'Kemeja Pria',
    ];

    /**
     * Pilihan kesempatan pakai yang umum.
     *
     * @var array<string, string>
     */
    public const OCCASION_OPTIONS = [
        'kasual' => 'Kasual',
        'kondangan' => 'Kondangan',
        'bridesmaid' => 'Bridesmaid',
        'runway' => 'Panggung / Runway',
    ];

    public function index(): View
    {
        return view('admin.garments.index', [
            'garments' => GarmentStyle::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.garments.form', [
            'garment' => new GarmentStyle([
                'category' => GarmentCategory::WANITA->value,
                'occasion' => 'kasual',
                'description' => '',
                'base_meters' => 2.00,
                'svg_key' => 'gamis_asymmetric',
                'accent_hex' => '#5A0F24',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => ((int) GarmentStyle::query()->max('sort_order')) + 1,
            ]),
            'categories' => GarmentCategory::cases(),
            'svgOptions' => self::SVG_OPTIONS,
            'occasionOptions' => self::OCCASION_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGarment($request);
        $name = trim($validated['name']);
        $category = $validated['category'] ?? GarmentCategory::WANITA->value;

        $data = [
            'slug' => $this->uniqueSlug($name),
            'name' => $name,
            'short_label' => $this->shortLabel($validated['short_label'] ?? null, $name),
            'category' => $category,
            'occasion' => $this->occasion($validated['occasion'] ?? null),
            'description' => (string) ($validated['description'] ?? ''),
            'base_price' => (int) $validated['base_price'],
            'base_meters' => round((float) $validated['base_meters'], 2),
            'svg_key' => $validated['svg_key'] ?? $this->defaultSvgKey($category),
            'accent_hex' => strtoupper($validated['accent_hex']),
            'badge_text' => filled($validated['badge_text'] ?? null) ? $validated['badge_text'] : null,
            'sort_order' => (int) ($validated['sort_order'] ?? ((int) GarmentStyle::query()->max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('garments', 'public');
        }

        $garment = GarmentStyle::query()->create($data);

        return redirect()
            ->route('admin.garments.edit', $garment)
            ->with('status', "Model busana {$garment->name} berhasil ditambahkan.");
    }

    public function edit(GarmentStyle $garment): View
    {
        return view('admin.garments.form', [
            'garment' => $garment,
            'categories' => GarmentCategory::cases(),
            'svgOptions' => self::SVG_OPTIONS,
            'occasionOptions' => self::OCCASION_OPTIONS,
        ]);
    }

    public function update(Request $request, GarmentStyle $garment): RedirectResponse
    {
        $validated = $this->validateGarment($request);
        $name = trim($validated['name']);
        $category = filled($validated['category'] ?? null)
            ? (string) $validated['category']
            : $garment->category?->value;

        $data = [
            'name' => $name,
            'short_label' => $this->shortLabel($validated['short_label'] ?? null, $name),
            'category' => $category ?: $garment->category?->value,
            'occasion' => array_key_exists('occasion', $validated)
                ? $this->occasion($validated['occasion'] ?? null)
                : $garment->occasion,
            'description' => array_key_exists('description', $validated)
                ? (string) ($validated['description'] ?? '')
                : $garment->description,
            'base_price' => (int) $validated['base_price'],
            'base_meters' => round((float) $validated['base_meters'], 2),
            'svg_key' => filled($validated['svg_key'] ?? null) ? $validated['svg_key'] : $garment->svg_key,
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

    public function destroy(GarmentStyle $garment): RedirectResponse
    {
        $name = $garment->name;
        $this->deleteStoredImage($garment->image_path);
        $garment->delete();

        return redirect()
            ->route('admin.garments.index')
            ->with('status', "Model busana {$name} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGarment(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'short_label' => ['nullable', 'string', 'max:40'],
            'category' => ['nullable', Rule::in(array_map(fn (GarmentCategory $case) => $case->value, GarmentCategory::cases()))],
            'occasion' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:5000'],
            'base_price' => ['required', 'integer', 'min:0'],
            'base_meters' => ['required', 'numeric', 'min:0.5', 'max:20'],
            'svg_key' => ['nullable', Rule::in(array_keys(self::SVG_OPTIONS))],
            'badge_text' => ['nullable', 'string', 'max:40'],
            'accent_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['sometimes', 'boolean'],
        ], [
            'accent_hex.regex' => 'Warna aksen harus berformat hex 6 digit, contoh #5A0F24.',
            'category.in' => 'Kategori busana tidak dikenali.',
            'svg_key.in' => 'Ilustrasi busana tidak dikenali.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format foto busana harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto busana maksimal 4MB.',
            'image.uploaded' => 'Foto busana gagal diunggah (kemungkinan melebihi batas ukuran server).',
        ]);
    }

    private function shortLabel(?string $value, string $name): string
    {
        if (filled($value)) {
            return trim($value);
        }

        return Str::limit(trim($name), 40, '');
    }

    private function occasion(?string $value): string
    {
        return filled($value) ? Str::limit(trim((string) $value), 40, '') : 'kasual';
    }

    private function defaultSvgKey(string $category): string
    {
        return match ($category) {
            GarmentCategory::PRIA->value => 'shirt_men',
            GarmentCategory::COUPLE->value => 'sarimbit_pair',
            GarmentCategory::KAIN->value => 'tunic_colorblock',
            default => 'gamis_asymmetric',
        };
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::limit(Str::slug($name) ?: 'busana', 70, '');
        $slug = $base;
        $counter = 2;

        while (GarmentStyle::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
