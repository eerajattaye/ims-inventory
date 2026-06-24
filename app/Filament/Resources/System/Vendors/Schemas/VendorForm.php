<?php

namespace App\Filament\Resources\System\Vendors\Schemas;

use App\Enums\V1\VendorTier;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class VendorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make('Vendor Information')
                        ->description('Core vendor details and classification settings.')
                        ->icon('heroicon-o-building-storefront')
                        ->schema([
                            // ── Vendor Name ──
                            TextInput::make('name')
                                ->label('Vendor Name')
                                ->required()
                                ->maxLength(255)
                                ->prefixIcon('heroicon-o-building-office')
                                ->placeholder('Dell Technologies')
                                ->autocomplete(false)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                    if (blank($get('code')) && filled($state)) {
                                        $slug = Str::slug($state, '-');
                                        $set('code', Str::upper(Str::limit('VND-' . $slug . '-001', 30, '')));
                                    }
                                })
                                ->helperText('Official company or brand name.'),

                            Grid::make(2)
                                ->schema([
                                    // ── Vendor Code ──
                                    TextInput::make('code')
                                        ->label('Vendor Code')
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->maxLength(30)
                                        ->prefixIcon('heroicon-o-hashtag')
                                        ->placeholder('VND-DEL-001')
                                        ->autocomplete(false)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                            if (blank($get('name')) && filled($state)) {
                                                $clean = Str::headline(str_replace(['VND-', '-001', '-'], ' ', $state));
                                                $set('name', $clean);
                                            }
                                        })
                                        ->helperText('Unique short code. Auto-generates from name.')
                                        ->hint(fn($state): string => is_string($state) ? strlen($state) . '/30' : '0/30'),

                                    // ── Tax ID / VAT ──
                                    TextInput::make('tax_id')
                                        ->label('Tax ID / VAT Number')
                                        ->maxLength(50)
                                        ->prefixIcon('heroicon-o-document-text')
                                        ->placeholder('VAT-123456789')
                                        ->autocomplete(false)
                                        ->helperText('Official tax identification for invoicing.'),
                                ]),

                            // ── Vendor Tier ──
                            Select::make('vendor_tier')
                                ->label('Vendor Tier')
                                ->options(VendorTier::class)
                                ->enum(VendorTier::class)
                                ->default(VendorTier::STANDARD)
                                ->required()
                                ->native(false)
                                ->prefixIcon('heroicon-o-star')
                                ->placeholder('Select tier...')
                                ->helperText('Determines procurement priority and contract terms.'),

                            // ── Active Toggle ──
                            Toggle::make('is_active')
                                ->label('Active')
                                ->default(true)
                                ->inline(false)
                                ->onIcon('heroicon-o-check-circle')
                                ->offIcon('heroicon-o-x-circle')
                                ->onColor('success')
                                ->offColor('danger')
                                ->helperText('Inactive vendors are hidden from procurement workflows.')
                                ->hint(fn(Get $get): string => $get('is_active') ? 'Available for procurement' : 'Hidden from procurement'),
                        ]),

                    Section::make('Contract Details')
                        ->description('Contract duration, value, and agreement details.')
                        ->icon('heroicon-o-document-text')
                        ->collapsible()
                        ->collapsed(fn($operation) => $operation === 'edit')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // ── Contract Start Date ──
                                    DatePicker::make('contract_start_date')
                                        ->label('Contract Start Date')
                                        ->native(false)
                                        ->prefixIcon('heroicon-o-play')
                                        ->maxDate(now())
                                        ->closeOnDateSelection()
                                        ->live()
                                        ->helperText('When the agreement begins.')
                                        ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                            $end = $get('contract_end_date');
                                            if ($end && $state && \Carbon\Carbon::parse($end)->lt(\Carbon\Carbon::parse($state))) {
                                                $set('contract_end_date', null);
                                            }
                                        }),

                                    // ── Contract End Date ──
                                    DatePicker::make('contract_end_date')
                                        ->label('Contract End Date')
                                        ->native(false)
                                        ->prefixIcon('heroicon-o-clock')
                                        ->minDate(fn(Get $get) => $get('contract_start_date'))
                                        ->closeOnDateSelection()
                                        ->helperText('Must be on or after the start date.'),
                                ]),

                            // ── Contract Terms ──
                            KeyValue::make('contract_details')
                                ->label('Contract Terms')
                                ->keyLabel('Term')
                                ->valueLabel('Value')
                                ->keyPlaceholder('e.g., Payment Terms')
                                ->valuePlaceholder('e.g., Net 30')
                                ->addActionLabel('Add Contract Term')
                                ->reorderable()
                                ->columnSpanFull()
                                ->helperText('Payment terms, SLAs, exclusivity clauses, etc.'),
                        ]),
                ]),

                Group::make([
                    // ═════════════════════════════════════════════════════
                    // ADDRESS INFORMATION
                    // ═════════════════════════════════════════════════════
                    Section::make('Address Information')
                        ->description('Vendor physical and mailing address.')
                        ->icon('heroicon-o-map-pin')
                        ->collapsible()
                        ->collapsed(fn($operation) => $operation === 'edit')
                        ->schema([
                            KeyValue::make('address')
                                ->label('Address Fields')
                                ->keyLabel('Field')
                                ->valueLabel('Value')
                                ->keyPlaceholder('e.g., street')
                                ->valuePlaceholder('e.g., 1 Dell Way')
                                ->addActionLabel('Add Address Field')
                                ->reorderable()
                                ->default([
                                    'street' => '',
                                    'city' => '',
                                    'state' => '',
                                    'postal_code' => '',
                                    'country' => '',
                                ])
                                ->columnSpanFull()
                                ->helperText('Primary business address for shipping and legal correspondence.'),
                        ]),

                    // ═════════════════════════════════════════════════════
                    // CONTACT INFORMATION
                    // ═════════════════════════════════════════════════════
                    Section::make('Contact Information')
                        ->description('Primary communication and support channels.')
                        ->icon('heroicon-o-phone')
                        ->collapsible()
                        ->collapsed(fn($operation) => $operation === 'edit')
                        ->schema([
                            KeyValue::make('contact_info')
                                ->label('Contact Details')
                                ->keyLabel('Contact Type')
                                ->valueLabel('Details')
                                ->keyPlaceholder('e.g., email')
                                ->valuePlaceholder('e.g., procurement@dell.com')
                                ->addActionLabel('Add Contact Info')
                                ->reorderable()
                                ->default([
                                    'email' => '',
                                    'phone' => '',
                                    'website' => '',
                                ])
                                ->columnSpanFull()
                                ->helperText('Primary contacts for procurement, support, and billing.'),
                        ]),
                ]),
//                Group::make([
//                    Section::make('Vendor Information')
//                        ->description('Core vendor details and classification settings.')
//                        ->icon('heroicon-o-building-storefront')
//
//                        ->schema([
//                            TextInput::make('name')
//                                ->label('Vendor Name')
//                                ->required()
//                                ->maxLength(255)
//                                ->placeholder('Dell Technologies'),
//                            Grid::make(2)
//                                ->schema([
//                                    TextInput::make('code')
//                                        ->label('Vendor Code')
//                                        ->required()
//                                        ->unique(ignoreRecord: true)
//                                        ->maxLength(30)
//                                        ->placeholder('VND-DEL-001'),
//                                    TextInput::make('tax_id')
//                                        ->label('Tax ID / VAT')
//                                        ->maxLength(50)
//                                        ->placeholder('VAT-123456'),
//                                ]),
//                            Select::make('vendor_tier')
//                                ->label('Vendor Tier')
//                                ->options(VendorTier::class)
//                                ->enum(VendorTier::class)
//                                ->default(VendorTier::STANDARD)
//                                ->native(false)
//                                ->searchable(),
//                            Toggle::make('is_active')
//                                ->label('Active')
//                                ->helperText('Inactive vendors will not appear in procurement workflows.')
//                                ->default(true)
//                                ->inline(false),
//                        ]),
//                    Section::make('Contract Details')
//                        ->description('Contract duration, value, and agreement details.')
//                        ->icon('heroicon-o-document-text')
//
//                        ->schema([
//                            Grid::make(2)
//                                ->schema([
//                                    DatePicker::make('contract_start_date')
//                                        ->label('Contract Start Date')
//                                        ->native(false),
//                                    DatePicker::make('contract_end_date')
//                                        ->label('Contract End Date')
//                                        ->native(false),
//                                ]),
//
//                            KeyValue::make('contract_details')
//                                ->label('Contract Terms')
//                                ->keyLabel('Term')
//                                ->valueLabel('Value')
//                                ->addActionLabel('Add Contract Term')
//                                ->columnSpanFull(),
//                        ]),
//                ]),
//                Group::make([
//                    Section::make('Address Information')
//                        ->description('Vendor physical and mailing address.')
//                        ->icon('heroicon-o-map-pin')
//                        ->collapsible()
//
//                        ->schema([
//                            KeyValue::make('address')
//                                ->hiddenLabel()
//                                ->keyLabel('Field')
//                                ->valueLabel('Value')
//                                ->reorderable()
//                                ->addActionLabel('Add Address Field')
//                                ->default([
//                                    'street' => '',
//                                    'city' => '',
//                                    'state' => '',
//                                    'postal_code' => '',
//                                    'country' => '',
//                                ])
//                                ->columnSpanFull(),
//                        ]),
//                    Section::make('Contact Information')
//                        ->description('Primary communication and support channels.')
//                        ->icon('heroicon-o-phone')
//                        ->collapsible()
//
//                        ->schema([
//                            KeyValue::make('contact_info')
//                                ->hiddenLabel()
//                                ->keyLabel('Contact Type')
//                                ->valueLabel('Details')
//                                ->reorderable()
//                                ->addActionLabel('Add Contact Info')
//                                ->default([
//                                    'email' => '',
//                                    'phone' => '',
//                                    'website' => '',
//                                ])
//                                ->columnSpanFull(),
//                        ]),
//                ]),
            ]);
    }
}
