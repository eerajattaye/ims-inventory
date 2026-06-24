<?php

namespace App\Services\V1;
use App\Models\V1\Asset;
class AssetTagService
{
    public static function generate(): string
    {
        $prefix = config('ims.asset_tag_format', 'AST-');
        $year = now()->year;
        $lastTag = Asset::query()
            ->where('asset_tag', 'like', "{$prefix}{$year}-%")
            ->orderByDesc('asset_tag')
            ->value('asset_tag');
        $sequence = 1;
        if ($lastTag && preg_match('/-(\d+)$/', $lastTag, $matches)) {
            $sequence = (int) $matches[1] + 1;
        }
        return sprintf('%s%d-%04d', $prefix, $year, $sequence);
    }
}