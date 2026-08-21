<?php

namespace App\Filament\Resources\Core\DisposalRequests;

use App\Enums\V2\DisposalMethod;
use App\Enums\V2\DisposalStatus;
use App\Filament\Resources\Core\DisposalRequests\Pages\ListDisposalRequests;
use App\Filament\Resources\Core\DisposalRequests\Pages\ViewDisposalRequest;
use App\Models\V2\DisposalRequest;
use App\Services\V2\AssetDisposalService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class DisposalRequestResource extends Resource
{
    protected static ?string $model = DisposalRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrash;

    protected static string|UnitEnum|null $navigationGroup = 'Asset Management';

    protected static ?int $navigationSort = 9;

    protected static ?string $recordTitleAttribute = 'id';

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Disposal Request')->schema([
                TextEntry::make('asset.name'),
                TextEntry::make('disposal_method')->badge(),
                TextEntry::make('status')->badge(),
                TextEntry::make('reason')->columnSpanFull(),
                TextEntry::make('estimated_salvage_value')->money(config('ims.finance.currency')),
                TextEntry::make('actual_realized_value')->money(config('ims.finance.currency')),
                TextEntry::make('disposal_cost')->money(config('ims.finance.currency')),
                IconEntry::make('data_sanitized')->boolean(),
                TextEntry::make('requestedBy.name')->label('Requested By'),
                TextEntry::make('approvedBy.name')->label('Approved By'),
                TextEntry::make('completedBy.name')->label('Completed By'),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('asset.asset_tag')->label('Asset Tag')->searchable(),
                TextColumn::make('asset.name')->searchable(),
                TextColumn::make('disposal_method')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('estimated_salvage_value')->money(config('ims.finance.currency')),
                IconColumn::make('data_sanitized')->boolean(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(DisposalStatus::class),
                SelectFilter::make('disposal_method')->options(DisposalMethod::class),
            ])
            ->recordActions([
                Action::make('approve')->requiresConfirmation()
                    ->authorize(fn (): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->schema([Textarea::make('notes')])
                    ->action(fn (DisposalRequest $record, array $data) => AssetDisposalService::approve($record, auth()->user(), $data['notes'] ?? null))
                    ->visible(fn (DisposalRequest $record): bool => $record->isPending()),
                Action::make('reject')->color('danger')->requiresConfirmation()
                    ->authorize(fn (): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->schema([Textarea::make('reason')->required()])
                    ->action(fn (DisposalRequest $record, array $data) => AssetDisposalService::reject($record, auth()->user(), $data['reason']))
                    ->visible(fn (DisposalRequest $record): bool => $record->isPending()),
                Action::make('complete')->requiresConfirmation()
                    ->authorize(fn (): bool => auth()->user()->isAdmin() || auth()->user()->isManager())
                    ->schema([
                        TextInput::make('actual_realized_value')->numeric()->minValue(0),
                        TextInput::make('disposal_cost')->numeric()->minValue(0),
                        Toggle::make('data_sanitized'),
                        TextInput::make('sanitization_method'),
                        FileUpload::make('certificate_path')->directory('disposal-certificates'),
                        TextInput::make('environmental_compliance_number'),
                    ])
                    ->action(fn (DisposalRequest $record, array $data) => AssetDisposalService::complete(
                        $record,
                        auth()->user(),
                        isset($data['actual_realized_value']) ? (float) $data['actual_realized_value'] : null,
                        isset($data['disposal_cost']) ? (float) $data['disposal_cost'] : null,
                        (bool) ($data['data_sanitized'] ?? false),
                        $data['sanitization_method'] ?? null,
                        $data['certificate_path'] ?? null,
                        $data['environmental_compliance_number'] ?? null,
                    ))
                    ->visible(fn (DisposalRequest $record): bool => $record->isApproved()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDisposalRequests::route('/'),
            'view' => ViewDisposalRequest::route('/{record}'),
        ];
    }
}
