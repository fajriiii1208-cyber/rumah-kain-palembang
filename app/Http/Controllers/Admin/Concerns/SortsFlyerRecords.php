<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;

trait SortsFlyerRecords
{
    /**
     * Geser urutan record satu langkah (naik / turun) lalu nomori ulang seluruh baris.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $constraints
     */
    protected function moveRecord(string $modelClass, Model $record, string $direction, array $constraints = []): void
    {
        $query = $modelClass::query();

        foreach ($constraints as $column => $value) {
            $query->where($column, $value);
        }

        $ids = $query->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $index = array_search($record->getKey(), $ids, true);

        if ($index === false) {
            return;
        }

        $swap = $direction === 'up' ? $index - 1 : $index + 1;

        if (! isset($ids[$swap])) {
            return;
        }

        [$ids[$index], $ids[$swap]] = [$ids[$swap], $ids[$index]];

        foreach ($ids as $position => $id) {
            $modelClass::query()->whereKey($id)->update(['sort_order' => ($position + 1) * 10]);
        }
    }
}
