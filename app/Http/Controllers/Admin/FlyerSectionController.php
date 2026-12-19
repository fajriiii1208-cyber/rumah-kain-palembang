<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsFlyerRecords;
use App\Http\Controllers\Controller;
use App\Models\FlyerCard;
use App\Models\FlyerSection;
use App\Support\FlyerImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FlyerSectionController extends Controller
{
    use SortsFlyerRecords;

    public function create(): View
    {
        return view('admin.flyer.sections.create', [
            'section' => new FlyerSection([
                'badge_tone' => 'red',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSection($request);
        $data = $this->payload($request, $validated);
        $data['anchor'] = $this->resolveAnchor((string) ($validated['anchor'] ?? '') ?: $data['title']);
        $data['sort_order'] = filled($validated['sort_order'] ?? null)
            ? (int) $validated['sort_order']
            : ((int) FlyerSection::query()->max('sort_order') + 10);

        $section = FlyerSection::query()->create($data);

        return redirect()
            ->route('admin.flyer.sections.edit', $section)
            ->with('status', "Bagian \"{$section->title}\" berhasil ditambahkan. Silakan tambahkan item produk.");
    }

    public function edit(FlyerSection $section): View
    {
        $section->load(['items']);

        return view('admin.flyer.sections.edit', [
            'section' => $section,
            'items' => $section->items,
            'filters' => $section->items->pluck('filter_label')->filter()->unique()->values(),
        ]);
    }

    public function update(Request $request, FlyerSection $section): RedirectResponse
    {
        $validated = $this->validateSection($request);
        $data = $this->payload($request, $validated);
        $data['anchor'] = $this->resolveAnchor((string) ($validated['anchor'] ?? '') ?: $data['title'], $section->id);
        $data['sort_order'] = filled($validated['sort_order'] ?? null)
            ? (int) $validated['sort_order']
            : $section->sort_order;

        $section->update($data);

        return redirect()
            ->route('admin.flyer.sections.edit', $section)
            ->with('status', "Bagian \"{$section->title}\" berhasil diperbarui.");
    }

    public function destroy(FlyerSection $section): RedirectResponse
    {
        $title = $section->title;

        foreach ($section->items as $item) {
            FlyerImage::delete($item->image_path);
        }

        $section->delete();

        return redirect()
            ->route('admin.flyer.index')
            ->with('status', "Bagian \"{$title}\" beserta itemnya berhasil dihapus.");
    }

    public function move(Request $request, FlyerSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ]);

        $this->moveRecord(FlyerSection::class, $section, $validated['direction']);

        return redirect()
            ->route('admin.flyer.index')
            ->with('status', 'Urutan bagian kabar diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSection(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'anchor' => ['nullable', 'string', 'max:64'],
            'nav_label' => ['nullable', 'string', 'max:60'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'badge_tone' => ['required', Rule::in(array_keys(FlyerCard::TONES))],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'title.required' => 'Judul bagian wajib diisi.',
            'badge_tone.required' => 'Pilih warna label bagian.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function payload(Request $request, array $validated): array
    {
        $nullable = static fn (string $key): ?string => filled($validated[$key] ?? null) ? trim((string) $validated[$key]) : null;

        return [
            'nav_label' => $nullable('nav_label'),
            'badge_text' => $nullable('badge_text'),
            'badge_tone' => $validated['badge_tone'],
            'title' => $validated['title'],
            'subtitle' => $nullable('subtitle'),
            'cta_text' => $nullable('cta_text'),
            'cta_url' => $nullable('cta_url'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function resolveAnchor(string $raw, ?int $ignoreId = null): string
    {
        $base = rtrim(Str::limit(Str::slug($raw), 56, ''), '-');
        $base = $base !== '' ? $base : 'bagian';
        $candidate = $base;
        $suffix = 2;

        while (FlyerSection::query()
            ->where('anchor', $candidate)
            ->when($ignoreId !== null, static fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
}
