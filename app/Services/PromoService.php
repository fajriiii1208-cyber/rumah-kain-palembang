<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderMode;
use App\Models\PromoCode;

class PromoService
{
    /**
     * Evaluasi kode promo untuk mode & subtotal tertentu.
     *
     * @return array{applied: bool, code: string|null, promo: PromoCode|null, discount_amount: int, message: string}
     */
    public function evaluate(?string $rawCode, string $mode, int $subtotal): array
    {
        $code = strtoupper(trim((string) $rawCode));

        if ($code === '') {
            return [
                'applied' => false,
                'code' => null,
                'promo' => null,
                'discount_amount' => 0,
                'message' => '',
            ];
        }

        $promo = PromoCode::query()->where('code', $code)->first();

        if (! $promo) {
            return $this->fail($code, 'Kode promo tidak ditemukan.');
        }

        $now = now('Asia/Jakarta');

        if (! $promo->is_active) {
            return $this->fail($code, 'Kode promo sudah tidak berlaku.');
        }

        if ($promo->starts_at !== null && $promo->starts_at->greaterThan($now)) {
            return $this->fail($code, 'Kode promo sudah tidak berlaku.');
        }

        if ($promo->ends_at !== null && $promo->ends_at->lessThan($now)) {
            return $this->fail($code, 'Kode promo sudah tidak berlaku.');
        }

        if ($promo->usage_limit !== null && $promo->used_count >= $promo->usage_limit) {
            return $this->fail($code, 'Kuota kode promo sudah habis.');
        }

        if ($promo->applies_to_mode !== 'all' && $promo->applies_to_mode !== $mode) {
            $modeLabel = match ($promo->applies_to_mode) {
                OrderMode::CABINET->value => OrderMode::CABINET->label(),
                OrderMode::ATELIER->value => OrderMode::ATELIER->label(),
                default => $promo->applies_to_mode,
            };

            return $this->fail($code, "Kode promo hanya berlaku untuk mode {$modeLabel}.");
        }

        if ($subtotal < $promo->min_subtotal) {
            return $this->fail($code, 'Minimal belanja '.format_idr($promo->min_subtotal).' untuk kode ini.');
        }

        $discount = $promo->calculateDiscount($subtotal);

        if ($discount <= 0) {
            return $this->fail($code, 'Kode promo tidak menghasilkan potongan untuk pesanan ini.');
        }

        return [
            'applied' => true,
            'code' => $promo->code,
            'promo' => $promo,
            'discount_amount' => $discount,
            'message' => "Kode {$promo->code} berhasil diterapkan — hemat ".format_idr($discount),
        ];
    }

    /**
     * @return array{applied: bool, code: string|null, promo: null, discount_amount: int, message: string}
     */
    private function fail(string $code, string $message): array
    {
        return [
            'applied' => false,
            'code' => $code,
            'promo' => null,
            'discount_amount' => 0,
            'message' => $message,
        ];
    }
}
