<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        return view('admin.promos.index', [
            'promos' => PromoCode::query()->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, PromoCode $promo): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'integer', 'min:0'],
            'min_subtotal' => ['required', 'integer', 'min:0'],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'applies_to_mode' => ['required', Rule::in(['all', 'atelier', 'cabinet'])],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'ends_at.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai.',
        ]);

        $promo->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => (int) $validated['discount_value'],
            'min_subtotal' => (int) $validated['min_subtotal'],
            'max_discount' => filled($validated['max_discount'] ?? null) ? (int) $validated['max_discount'] : null,
            'applies_to_mode' => $validated['applies_to_mode'],
            'usage_limit' => filled($validated['usage_limit'] ?? null) ? (int) $validated['usage_limit'] : null,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.promos.index')
            ->with('status', "Kode promo {$promo->code} berhasil diperbarui.");
    }
}
