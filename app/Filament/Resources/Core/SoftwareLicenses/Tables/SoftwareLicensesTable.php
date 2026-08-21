<?php

namespace App\Filament\Resources\Core\SoftwareLicenses\Tables;

use App\Enums\Icons;
use App\Enums\V1\LicenseAllocationStatus;
use App\Enums\V1\SoftwareLicenseStatus;
use App\Enums\V1\SoftwareLicenseType;
use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\LicenseAllocation;
use App\Models\V1\SoftwareLicense;
use App\Services\V1\LicenseService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class SoftwareLicensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('software_name')->searchable(),
                TextColumn::make('version'),
                TextColumn::make('type')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('total_seats')->badge()->color('gray'),
                TextColumn::make('used_seats')->badge()->color('warning'),
                TextColumn::make('available_seats')->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'danger')
                    ->suffix(' Remaining'),
                TextColumn::make('expiry_date')->date()->sortable()
                    ->color(fn ($state) => $state && now()->gt($state) ? 'danger' : 'success'),
            ])
            ->filters([
                SelectFilter::make('type')->options(SoftwareLicenseType::class),
                SelectFilter::make('status')->options(SoftwareLicenseStatus::class),
                SelectFilter::make('vendor_id')->relationship('vendor', 'name'),
                Filter::make('expired')
                    ->label('Expired')
                    ->query(fn (Builder $query): Builder => $query->whereDate('expiry_date', '<', now())),
                Filter::make('low_seats')
                    ->label('Low Seats (<5 available)')
                    ->query(fn (Builder $query): Builder => $query->whereRaw('(total_seats - used_seats) < 5')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('allocate')
                    ->label('Allocate Seat')
                    ->icon(Icons::USERPLUS)
                    ->modalWidth('lg')
                    ->schema([
                        ToggleButtons::make('allocation_type')
                            ->options([
                                'asset' => 'Asset',
                                'user' => 'User',
                            ])
                            ->icons([
                                'asset' => Icons::ASSET,
                                'user' => Icons::USER,
                            ])
                            ->inline()
                            ->grouped()
                            ->required()
                            ->reactive(),
                        Select::make('asset_id')
                            ->label('Asset')
                            ->relationship(
                                name: 'allocations.asset',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query): Builder {
                                    return $query->where('is_active', true);
                                }
                            )
                            ->preload()
                            ->searchable()
                            ->visible(fn (callable $get) => $get('allocation_type') === 'asset')
                            ->prefixIcon(Icons::ASSET),
                        Select::make('user_id')
                            ->label('User')
                            ->options(User::pluck('name', 'id'))
                            ->searchable()
                            ->visible(fn (callable $get) => $get('allocation_type') === 'user')
                            ->prefixIcon(Icons::USER),
                        Textarea::make('notes'),
                    ])
                    ->action(function (SoftwareLicense $record, array $data): void {
                        try {
                            if ($data['allocation_type'] === 'asset') {
                                $asset = Asset::find($data['asset_id']);
                                LicenseService::allocate($record, $asset, $data['notes'] ?? null);
                            } else {
                                $user = User::findOrFail($data['user_id']);
                                LicenseService::allocateToUser($record, $user, $data['notes'] ?? null);
                            }
                            Notification::make()->success()->title('Seat allocated')->send();
                        } catch (\Exception $e) {
                            Notification::make()->danger()->title($e->getMessage())->send();
                        }
                    }),
                Action::make('revoke')
                    ->label('Revoke')
                    ->icon(Icons::PROHIBIT)
                    ->schema([
                        Select::make('allocation_id')
                            ->label('Select Allocation')
                            ->options(function (SoftwareLicense $record) {
                                return $record->allocations()
                                    ->where('status', LicenseAllocationStatus::ACTIVE->value)
                                    ->get()
                                    ->mapWithKeys(fn ($a) => [
                                        $a->id => ($a->asset ? $a->asset->name : $a->user->name).' - '.$a->allocated_at->format('Y-m-d'),
                                    ]);
                            })
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $allocation = LicenseAllocation::find($data['allocation_id']);
                        if ($allocation) {
                            LicenseService::revoke($allocation);
                            Notification::make()->success()->title('Seat revoked')->send();
                        }
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_renew')
                        ->label('Extend Expiry')
                        ->schema([
                            DatePicker::make('new_expiry_date')->required(),
                        ])
                        ->action(fn ($records, array $data) => $records->each->update(['expiry_date' => $data['new_expiry_date']])),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
