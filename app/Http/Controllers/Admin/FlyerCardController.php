<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsFlyerRecords;
use App\Http\Controllers\Controller;
use App\Models\FlyerCard;
use App\Support\FlyerImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FlyerCardController extends Controller
{
    use SortsFlyerRecords;

    public function create(): View
    {
        return view('admin.flyer.cards.form', [
            'card' => new FlyerCard([
                'size' => 'large',
                'badge_tone' => 'red',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCard($request);
        $data = $this->payload($request, $validated);
        $data['sort_order'] = filled($validated['sort_order'] ?? null)
            ? (int) $validated['sort_order']
            : ((int) FlyerCard::query()->max('sort_order') + 10);

        if ($request->hasFile('image')) {
            $data['image_path'] = FlyerImage::store($request->file('image'), 'flyer/cards');
        }

        $card = FlyerCard::query()->create($data);

        return redirect()
            ->route('admin.flyer.cards.edit', $card)
            ->with('status', "Kartu sorotan \"{$card->title}\" berhasil ditambahkan.");
    }

    public function edit(FlyerCard $card): View
    {
        return view('admin.flyer.cards.form', ['card' => $card]);
    }

    public function update(Request $request, FlyerCard $card): RedirectResponse
    {
        $validated = $this->validateCard($request);
        $data = $this->payload($request, $validated);
        $data['sort_order'] = filled($validated['sort_order'] ?? null)
            ? (int) $validated['sort_order']
            : $card->sort_order;

        if ($request->hasFile('image')) {
            FlyerImage::delete($card->image_path);
            $data['image_path'] = FlyerImage::store($request->file('image'), 'flyer/cards');
        } elseif ($request->boolean('remove_image')) {
            FlyerImage::delete($card->image_path);
            $data['image_path'] = null;
        }

        $card->update($data);

        return redirect()
            ->route('admin.flyer.cards.edit', $card)
            ->with('status', "Kartu sorotan \"{$card->title}\" berhasil diperbarui.");
    }

    public function destroy(FlyerCard $card): RedirectResponse
    {
        $title = $card->title;
        FlyerImage::delete($card->image_path);
        $card->delete();

        return redirect()
            ->route('admin.flyer.index')
            ->with('status', "Kartu sorotan \"{$title}\" berhasil dihapus.");
    }

    public function move(Request $request, FlyerCard $card): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ]);

        $this->moveRecord(FlyerCard::class, $card, $validated['direction']);

        return redirect()
            ->route('admin.flyer.index')
            ->with('status', 'Urutan kartu sorotan diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCard(Request $request): array
    {
        return $request->validate([
            'size' => ['required', Rule::in(array_keys(FlyerCard::SIZES))],
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'badge_tone' => ['required', Rule::in(array_keys(FlyerCard::TONES))],
            'link_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['sometimes', 'boolean'],
        ], array_merge([
            'title.required' => 'Judul kartu wajib diisi.',
            'size.required' => 'Pilih ukuran kartu.',
            'size.in' => 'Ukuran kartu tidak dikenali.',
            'badge_tone.required' => 'Pilih warna label.',
        ], FlyerImage::messages('image', 'gambar kartu')));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function payload(Request $request, array $validated): array
    {
        return [
            'size' => $validated['size'],
            'badge_text' => filled($validated['badge_text'] ?? null) ? trim((string) $validated['badge_text']) : null,
            'badge_tone' => $validated['badge_tone'],
            'title' => $validated['title'],
            'subtitle' => filled($validated['subtitle'] ?? null) ? trim((string) $validated['subtitle']) : null,
            'link_url' => filled($validated['link_url'] ?? null) ? trim((string) $validated['link_url']) : null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
