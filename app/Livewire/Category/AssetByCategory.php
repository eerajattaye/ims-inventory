<?php

namespace App\Livewire\Category;

use App\Filament\Resources\Core\Assets\AssetResource;
use App\Filament\Resources\Core\Assets\Tables\AssetsTable;
use App\Models\V1\Asset;
use App\Models\V1\AssetCategory;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\ViewAction;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class AssetByCategory extends Component implements HasTable, HasActions, HasSchemas
{
    use InteractsWithTable, InteractsWithActions, InteractsWithSchemas;

    public AssetCategory $category;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn() => Asset::query()->where('category_id', $this->category->id))
            ->columns(AssetsTable::getTableColumns())
            ->recordActions([
                ViewAction::make()
                    ->url(fn($record) => AssetResource::getUrl('view', ['record' => $record]))
            ]);
    }

    public function render(): View
    {
        return view('livewire.category.asset-by-category');
    }
}
