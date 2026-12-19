<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsFlyerRecords;
use App\Http\Controllers\Controller;
use App\Models\Fabric;
use App\Models\FlyerCard;
use App\Models\FlyerItem;
use App\Models\FlyerSection;
use App\Models\GarmentStyle;
use App\Support\FlyerImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FlyerItemController extends Controller
{
    use SortsFlyerRecords;

    public function create(FlyerSection $section): View
    {
        return view('admin.flyer.items.form', [
            'section' => $section,
            'item' => new FlyerItem([
                'flyer_section_id' => $section->id,
                'badge_tone' => 'red',
                'is_active' => true,
            ]),
            'catalogOptions' => $this->catalogOptions(),
        ]);
    }

    public function store(Request $request, FlyerSection $section): RedirectResponse
    {
        $validated = $this->validateItem($request);
        $data = $this->payload($request, $validated);
        $data['flyer_section_id'] = $section->id;
        $data['sort_order'] = filled($validated['sort_order'] ?? null)
            ? (int) $validated['sort_order']
            : ((int) FlyerItem::query()->where('flyer_section_id', $section->id)->max('sort_order') + 10);

        if ($request->hasFile('image')) {
            $data['image_path'] = FlyerImage::store($request->file('image'), 'flyer/items');
        }

        $item = FlyerItem::query()->create($data);

        return redirect()
            ->route('admin.flyer.sections.edit', $section)
            ->with('status', "Item \"{$item->name}\" berhasil ditambahkan ke bagian {$section->title}.");
    }

    public function edit(FlyerSection $section, FlyerItem $item): View
    {
        $this->ensureItemBelongsToSection($section, $item);

        return view('admin.flyer.items.form', [
            'section' => $section,
            'item' => $item,
            'catalogOptions' => $this->catalogOptions(),
        ]);
    }

    public function update(Request $request, FlyerSection $section, FlyerItem $item): RedirectResponse
    {
        $this->ensureItemBelongsToSection($section, $item);

        $validated = $this->validateItem($request);
        $data = $this->payload($request, $validated);
        $data['sort_order'] = filled($validated['sort_order'] ?? null)
            ? (int) $validated['sort_order']
            : $item->sort_order;

        if ($request->hasFile('image')) {
            FlyerImage::delete($item->image_path);
            $data['image_path'] = FlyerImage::store($request->file('image'), 'flyer/items');
        } elseif ($request->boolean('remove_image')) {
            FlyerImage::delete($item->image_path);
            $data['image_path'] = null;
        }

        $item->update($data);

        return redirect()
            ->route('admin.flyer.sections.edit', $section)
            ->with('status', "Item \"{$item->name}\" berhasil diperbarui.");
    }

    public function destroy(FlyerSection $section, FlyerItem $item): RedirectResponse
    {
        $this->ensureItemBelongsToSection($section, $item);

        $name = $item->name;
        FlyerImage::delete($item->image_path);
        $item->delete();

        return redirect()
            ->route('admin.flyer.sections.edit', $section)
            ->with('status', "Item \"{$name}\" berhasil dihapus.");
    }

    public function move(Request $request, FlyerSection $section, FlyerItem $item): RedirectResponse
    {
        $this->ensureItemBelongsToSection($section, $item);

        $validated = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ]);

        $this->moveRecord(FlyerItem::class, $item, $validated['direction'], [
            'flyer_section_id' => $section->id,
        ]);

        return redirect()
            ->route('admin.flyer.sections.edit', $section)
            ->with('status', 'Urutan item diperbarui.');
    }

    private function ensureItemBelongsToSection(FlyerSection $section, FlyerItem $item): void
    {
        if ((int) $item->flyer_section_id !== (int) $section->id) {
            abort(404);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validateItem(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'meta' => ['nullable', 'string', 'max:120'],
            'filter_label' => ['nullable', 'string', 'max:40'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'badge_tone' => ['nullable', Rule::in(array_keys(FlyerCard::TONES))],
            'price' => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'compare_price' => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'price_note' => ['nullable', 'string', 'max:120'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['sometimes', 'boolean'],
        ], array_merge([
            'name.required' => 'Nama item wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat (Rupiah).',
            'compare_price.integer' => 'Harga coret harus berupa angka bulat (Rupiah).',
        ], FlyerImage::messages('image', 'gambar item')));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function payload(Request $request, array $validated): array
    {
        $nullable = static fn (string $key): ?string => filled($validated[$key] ?? null) ? trim((string) $validated[$key]) : null;

        return [
            'name' => $validated['name'],
            'meta' => $nullable('meta'),
            'filter_label' => $nullable('filter_label'),
            'badge_text' => $nullable('badge_text'),
            'badge_tone' => $nullable('badge_tone'),
            'price' => filled($validated['price'] ?? null) ? (int) $validated['price'] : null,
            'compare_price' => filled($validated['compare_price'] ?? null) ? (int) $validated['compare_price'] : null,
            'price_note' => $nullable('price_note'),
            'link_url' => $nullable('link_url'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * Pilihan katalog untuk mengisi cepat formulir item (nama, meta, harga, tautan).
     *
     * @return list<array{label: string, name: string, meta: string, price: int, link: string}>
     */
    private function catalogOptions(): array
    {
        $fabrics = Fabric::query()->active()->ordered()->get()->map(static fn (Fabric $fabric): array => [
            'label' => 'Kain · '.$fabric->name,
            'name' => $fabric->name,
            'meta' => 'Kain wastra · '.$fabric->short_label,
            'price' => (int) $fabric->price_per_piece,
            'link' => '/?mode=atelier&f='.$fabric->slug,
        ]);

        $garments = GarmentStyle::query()->active()->ordered()->get()->map(static fn (GarmentStyle $garment): array => [
            'label' => 'Busana · '.$garment->name,
            'name' => $garment->name,
            'meta' => 'Busana · '.$garment->short_label,
            'price' => (int) $garment->base_price,
            'link' => '/?mode=atelier&g='.$garment->slug,
        ]);

        return $fabrics->concat($garments)->values()->all();
    }
}
