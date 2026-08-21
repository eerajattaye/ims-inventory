<?php

namespace App\Filament\Resources\Core\AssetTransfers\Schemas;

use App\Enums\Icons;
use App\Models\V1\Asset;
use App\Models\V1\Location;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AssetTransferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // TRANSFER INFORMATION
                        // ═════════════════════════════════════════════════════
                        Section::make('Transfer Information')
                            ->description('Select the asset and define the destination details.')
                            ->icon('heroicon-o-arrows-right-left')
                            ->compact()
                            ->schema([
                                // ── Asset ──
                                Select::make('asset_id')
                                    ->label('Asset to Transfer')
                                    ->relationship(
                                        name: 'asset',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query) => $query
                                            ->where('is_active', true)
                                            ->whereNotNull('location_id')
                                            ->with('location')
                                            ->orderBy('name')
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-server')
                                    ->placeholder('Select an asset...')
                                    ->helperText('Only assets with an assigned location are shown.')
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        $asset = Asset::with('location')->find($state);
                                        if ($asset) {
                                            $set('from_location_id', $asset->location_id);
                                            $set('from_location_name', $asset->location?->name);
                                            $set('to_location_id', null); // Reset destination when asset changes
                                        } else {
                                            $set('from_location_id', null);
                                            $set('from_location_name', null);
                                        }
                                    })
                                    ->rules([
                                        fn () => static function (string $attribute, mixed $value, Closure $fail): void {
                                            $asset = Asset::find($value);
                                            if ($asset && ! $asset->location_id) {
                                                $fail('The selected asset does not have a current location.');
                                            }
                                        },
                                    ]),

                                // ── Destination Location ──
                                Select::make('to_location_id')
                                    ->label('Destination Location')
                                    ->relationship(
                                        name: 'toLocation',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                            ->where('is_active', true)
                                            ->when($get('from_location_id'), fn ($q, $id) => $q->where('id', '!=', $id))
                                            ->orderBy('name')
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-map-pin')
                                    ->placeholder(fn (Get $get): string => $get('asset_id') ? 'Select destination...' : 'Select an asset first...'
                                    )
                                    ->disabled(fn (Get $get): bool => blank($get('asset_id')))
                                    ->helperText(fn (Get $get): string => blank($get('asset_id'))
                                        ? 'Select an asset first to see available destinations.'
                                        : 'Current location is excluded from options.'
                                    )
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        $fromId = $get('from_location_id');
                                        if ($fromId && $state && $fromId == $state) {
                                            $set('to_location_id', null);
                                            Notification::make()
                                                ->title('Invalid Destination')
                                                ->body('Cannot transfer to the same location.')
                                                ->danger()
                                                ->send();
                                        }
                                    }),

                                // ── From Location (Hidden) ──
                                Hidden::make('from_location_id')
                                    ->dehydrated()
                                    ->required(),

                                // ── Transfer Reason ──
                                Textarea::make('reason')
                                    ->label('Transfer Reason')
                                    ->required()
                                    ->rows(3)
                                    ->maxLength(2000)
                                    ->columnSpanFull()
                                    ->placeholder('Explain the reason for this asset transfer...')
                                    ->hint(fn ($state): string => (is_string($state) ? strlen($state) : 0).'/2000')
                                    ->helperText('Provide a clear justification for audit and tracking purposes.'),
                            ]),
                    ])
                    ->columnSpan(8),

                Group::make()
                    ->schema([
                        // ═════════════════════════════════════════════════════
                        // LOCATION SUMMARY
                        // ═════════════════════════════════════════════════════
                        Section::make('Location Summary')
                            ->description('Current and destination locations.')
                            ->icon('heroicon-o-map')
                            ->compact()
                            ->schema([
                                Placeholder::make('from_location_display')
                                    ->label('From Location')
                                    ->content(
                                        fn (Get $get): string => $get('from_location_name')
                                            ?? Location::find($get('from_location_id'))?->name
                                            ?? '—'
                                    )
                                    ->icon('heroicon-o-arrow-right-start-on-rectangle')
                                    ->inlineLabel(),

                                Placeholder::make('to_location_display')
                                    ->label('To Location')
                                    ->content(
                                        fn (Get $get): string => Location::find($get('to_location_id'))?->name ?? '—'
                                    )
                                    ->icon('heroicon-o-arrow-left-end-on-rectangle')
                                    ->inlineLabel(),
                            ]),

                        // ═════════════════════════════════════════════════════
                        // LOGISTICS
                        // ═════════════════════════════════════════════════════
                        Section::make('Logistics')
                            ->description('Transportation and shipment details.')
                            ->icon('heroicon-o-truck')
                            ->compact()
                            ->schema([
                                // ── Transfer Method ──
                                TextInput::make('transfer_method')
                                    ->label('Transfer Method')
                                    ->maxLength(100)
                                    ->prefixIcon('heroicon-o-truck')
                                    ->placeholder('Courier, Internal Transport, Hand Delivery')
                                    ->datalist([
                                        'Internal Transport',
                                        'Courier Service',
                                        'Hand Delivery',
                                        'Freight Shipping',
                                        'Employee Pickup',
                                    ])
                                    ->helperText('How the asset will be moved between locations.'),

                                // ── Tracking Number ──
                                TextInput::make('tracking_number')
                                    ->label('Tracking Number')
                                    ->maxLength(100)
                                    ->prefixIcon('heroicon-o-qr-code')
                                    ->placeholder('Optional shipment tracking ID')
                                    ->helperText('Courier or freight tracking reference.')
                                    ->hidden(fn (Get $get): bool => ! in_array($get('transfer_method'), ['Courier Service', 'Freight Shipping'])
                                    ),

                                // ── Expected Arrival ──
                                DatePicker::make('expected_arrival_date')
                                    ->label('Expected Arrival')
                                    ->prefixIcon('heroicon-o-calendar')
                                    ->native(false)
                                    ->minDate(now())
                                    ->helperText('When the asset is expected to arrive at destination.'),
                            ]),

                        // ═════════════════════════════════════════════════════
                        // REQUESTER
                        // ═════════════════════════════════════════════════════
                        Section::make('Requester')
                            ->description('Transfer request details.')
                            ->icon('heroicon-o-user')
                            ->compact()
                            ->schema([
                                Placeholder::make('requested_by_display')
                                    ->label('Requested By')
                                    ->content(fn () => Auth::user()?->name ?? 'System')
                                    ->icon('heroicon-o-user-circle')
                                    ->inlineLabel(),
                            ]),
                    ])
                    ->columnSpan(4),

                // ── Hidden Fields ──
                Hidden::make('requested_by')
                    ->default(fn () => Auth::id())
                    ->dehydrated()
                    ->required(),

                Hidden::make('from_location_name')
                    ->dehydrated(false),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Transfer Information')
                //                            ->description('Select the asset and define the destination details.')
                //                            ->icon(Icons::TRANSFER)
                //                            ->schema([
                //                                Select::make('asset_id')
                //                                    ->relationship('asset', 'name')
                //                                    ->label('Asset')
                //                                    ->required()
                //                                    ->searchable()
                //                                    ->live(onBlur: true)
                //                                    ->helperText(fn($state) => "Select the asset to transfer, Current Location: " . Asset::find($state)?->location?->name . "")
                //                                    ->afterStateUpdated(function ($state, Set $set) {
                //                                        $asset = Asset::find($state);
                //                                        if ($asset && $asset->location_id) {
                //                                            $set('from_location_id', $asset->location_id);
                //                                            return $asset->location_id;
                //                                        }
                //                                        $set('from_location_id', null);
                //                                        return null;
                //                                    })
                //                                    ->rule(function ($state) {
                //                                        $asset = Asset::find($state);
                //                                        if ($asset && !$asset->location_id) {
                //                                            return 'The selected asset does not have a current location.';
                //                                        }
                //                                        return null;
                //                                    }),
                //
                //                                Select::make('to_location_id')
                //                                    ->label('Destination Location')
                //                                    ->relationship(
                //                                        name: 'toLocation',
                //                                        titleAttribute: 'name',
                //                                        modifyQueryUsing: fn(Builder $query) => $query->where('is_active', true),
                //                                    )
                //                                    ->required()
                //                                    ->searchable()
                //                                    ->reactive()
                //                                    ->helperText('Choose where the asset will be transferred.')
                //                                    ->rules([
                //                                        fn(Get $get) => static function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                //                                            $fromLocationId = $get('from_location_id');
                //                                            $toLocationId = $get('to_location_id');
                //
                //                                            if ($fromLocationId && $toLocationId && $fromLocationId === $toLocationId) {
                //                                                $fail('Destination location cannot be the same as the asset\'s current location.');
                //                                            }
                //                                        },
                //                                    ]),
                //                                Hidden::make('from_location_id'),
                //                                Textarea::make('reason')
                //                                    ->label('Transfer Reason')
                //                                    ->required()
                //                                    ->rows(3)
                //                                    ->placeholder('Explain the reason for this asset transfer...')
                //                                    ->columnSpanFull(),
                //                            ]),
                //                    ])->columnSpan(8),
                //                Group::make()
                //                    ->schema([
                //                        Section::make('Locations')->schema([
                //                            Placeholder::make('from_location_display')
                //                                ->label('From Location')
                //                                ->content(
                //                                    fn(Get $get) => Asset::find($get('asset_id'))?->location?->name ?? '-'
                //                                )->inlineLabel(),
                //
                //                            Placeholder::make('to_location_display')
                //                                ->label('To Location')
                //                                ->content(
                //                                    fn(Get $get) => \App\Models\V1\Location::find($get('to_location_id'))?->name ?? '-'
                //                                )->inlineLabel(),
                //                        ]),
                //                        Section::make('Logistics')
                //                            ->description('Transportation and shipment details.')
                //                            ->icon(Icons::TRUCK)
                //                            ->schema([
                //                                TextInput::make('transfer_method')
                //                                    ->label('Transfer Method')
                //                                    ->placeholder('Courier, Internal Transport, Shipment')
                //                                    ->maxLength(100),
                //                                TextInput::make('tracking_number')
                //                                    ->label('Tracking Number')
                //                                    ->placeholder('Optional shipment tracking ID')
                //                                    ->maxLength(100),
                //                            ]),
                //                    ])->columnSpan(4),
                //                Hidden::make('requested_by')
                //                    ->default(Auth::user()->id),
            ])->columns(12);
    }
}
