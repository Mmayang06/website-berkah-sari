<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

abstract class Controller
{
    /**
     * Collapse consecutive whitespace and trim outer spaces.
     */
    protected function normalizeSpaces(?string $value): string
    {
        return preg_replace('/\s+/', ' ', trim((string) $value)) ?? '';
    }

    /**
     * Find an existing row whose column matches the value ignoring letter case and spaces.
     */
    protected function findDuplicateName(
        string $table,
        string $column,
        string $value,
        ?string $ignoreColumn = null,
        mixed $ignoreValue = null,
        array $extraWhere = []
    ): ?string {
        $compact = mb_strtolower(preg_replace('/\s+/', '', $value) ?? '', 'UTF-8');

        $query = DB::table($table)
            ->whereRaw("LOWER(REPLACE({$column}, ' ', '')) = ?", [$compact]);

        if ($ignoreColumn !== null && $ignoreValue !== null) {
            $query->where($ignoreColumn, '!=', $ignoreValue);
        }

        foreach ($extraWhere as $col => $val) {
            $query->where($col, $val);
        }

        $match = $query->value($column);

        return $match !== null ? (string) $match : null;
    }

    /**
     * Build a consistent duplicate error message.
     */
    protected function duplicateNameMessage(string $label, string $input, string $existing): string
    {
        if (mb_strtolower($input, 'UTF-8') === mb_strtolower($existing, 'UTF-8')) {
            return "{$label} \"{$existing}\" sudah terdaftar.";
        }

        return "{$label} \"{$input}\" sudah terdaftar (sama dengan \"{$existing}\").";
    }
}
