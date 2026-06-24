@php
    $tagValue = $record->asset_tag;
@endphp

<div class="flex justify-center items-center">
    @if($tagValue)
        <div>
            {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(60)->margin(0)->generate($tagValue) !!}
        </div>
    @else
        <span class="text-xs text-gray-400">—</span>
    @endif
</div>
