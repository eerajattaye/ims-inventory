<?php

namespace App\Filament\Resources\System\Users\Schemas;

use App\Enums\Icons;
use App\Filament\Resources\Core\AssetAssignments\AssetAssignmentResource;
use App\Filament\Resources\Core\AssetTransfers\AssetTransferResource;
use App\Filament\Resources\Core\SoftwareLicenses\SoftwareLicenseResource;
use App\Filament\Resources\Inventory\MaintenanceRecords\MaintenanceRecordResource;
use App\Filament\Resources\Operation\ProcurementOrders\ProcurementOrderResource;
use App\Filament\Resources\Operation\WorkOrders\WorkOrderResource;
use App\Filament\Resources\System\Alerts\AlertResource;
use App\Models\Alert;
use Bjanczak\FilamentFlexFields\Filament\Forms\Components\CountryField;
use Bjanczak\FilamentFlexFields\Filament\Forms\Components\FlexTextareaField;
use Bjanczak\FilamentFlexFields\Filament\Forms\Components\FlexTextInput;
use Bjanczak\FilamentFlexFields\Filament\Forms\Components\PhoneField;
use Bjanczak\FilamentFlexFields\Filament\Schemas\Components\CoverCard;
use Bjanczak\FilamentFlexFields\Filament\Schemas\Components\ItemCard;
use Bjanczak\FilamentFlexFields\Filament\Schemas\Components\ItemCardStack;
use Bjanczak\FilamentFlexFields\Filament\Schemas\Components\SegmentTabs;
use Bjanczak\FilamentFlexFields\Filament\Schemas\Components\SegmentTabs\SegmentTab;
use Bjanczak\FilamentFlexFields\Support\GravityIcon;
use Filament\Actions\Action;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\EmptyState;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use ToneGabes\Filament\Icons\Enums\Phosphor;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    Section::make('User Overview')
                        ->description('Primary account details, access classification, and operational profile.')
                        ->icon(Icons::USER_SETTING)
                        ->schema([
                            TextEntry::make('name')
                                ->label('Full Name')
                                ->weight('bold')
                                ->size(TextSize::Medium),
                            TextEntry::make('email')
                                ->label('Email Address')
                                ->copyable()
                                ->copyMessage('Copied...')
                                ->copyMessageDuration(1500),
                            TextEntry::make('type')
                                ->label('User Type')
                                ->badge(),
                            TextEntry::make('defaultLocation.name')
                                ->label('Default Location')
                                ->placeholder('No Default Location'),
                            IconEntry::make('email_verified_at')
                                ->label('Email Verified')
                                ->boolean(),
                        ])->inlineLabel(),
                ]),
                Group::make()
                    ->schema([
                        Section::make('Department Leadership')
                            ->schema([
                                TextEntry::make('headedDepartment.name')
                                    ->label('Managed Department')
                                    ->badge()
                                    ->color('success')
                                    ->placeholder('No Department Assigned'),
                            ]),
                        Section::make('Preferences & Settings')
                            ->description('Stored user preferences and personalized application settings.')
                            ->icon(Icons::SETTING)
                            ->collapsible()
                            ->schema([
                                KeyValueEntry::make('preferences')
                                    ->label('User Preferences')
                                    ->columnSpanFull(),
                            ]),
                    ]),
                SegmentTabs::make('Relationships')
                    ->tabs([
                        SegmentTab::make('Assigned Assets')
                            ->icon(Icons::ASSET)
                            ->badge(fn($record) => $record->assetAssignmentsMade()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No assigned assets yet',
                                    description: 'Get started by creating assignement.',
                                    icon: Icons::ASSET,
                                    url: AssetAssignmentResource::getUrl('create')
                                )->hidden(fn($record) => $record->assetAssignmentsMade()->exists()),
                                RepeatableEntry::make('assetAssignmentsMade')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Asset Tag'),
                                        RepeatableEntry\TableColumn::make('Asset Name'),
                                        RepeatableEntry\TableColumn::make('Status'),
                                    ])
                                    ->schema([
                                        TextEntry::make('asset.asset_tag')
                                            ->label('Asset Tag')
                                            ->copyable()
                                            ->badge()
                                            ->color('gray'),
                                        TextEntry::make('asset.name')
                                            ->label('Asset Name')
                                            ->weight('bold'),
                                        TextEntry::make('asset.status')
                                            ->badge(),
                                    ])
                                    ->hiddenLabel(),
                            ]),
                        SegmentTab::make('Requested Work Orders')
                            ->icon(Icons::WORK_ORDER)
                            ->badge(fn($record) => $record->requestedWorkOrders()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No Work Orders yet',
                                    description: 'Get started by creating a Work Order.',
                                    icon: Icons::WORK_ORDER,
                                    url: WorkOrderResource::getUrl('create')
                                )->hidden(fn($record) => $record->requestedWorkOrders()->exists()),
                                RepeatableEntry::make('requestedWorkOrders')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Work Order #'),
                                        RepeatableEntry\TableColumn::make('Title'),
                                        RepeatableEntry\TableColumn::make('Status'),
                                    ])
                                    ->schema([
                                        TextEntry::make('work_order_number')
                                            ->label('Work Order #')
                                            ->badge()
                                            ->color('gray'),
                                        TextEntry::make('title')->limit(50)->weight('medium'),
                                        TextEntry::make('status')->badge(),
                                    ])
                                    ->hiddenLabel(),
                            ]),
                        SegmentTab::make('Assigned Work Orders')
                            ->icon(Icons::SCREW_DRIVER)
                            ->badge(fn($record) => $record->assignedWorkOrders()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No assigned work orders yet',
                                    description: 'Get started by creating assignement.',
                                    icon: Icons::SCREW_DRIVER
                                )->hidden(fn($record) => $record->assignedWorkOrders()->exists()),
                                RepeatableEntry::make('assignedWorkOrders')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Work Order #'),
                                        RepeatableEntry\TableColumn::make('Title'),
                                        RepeatableEntry\TableColumn::make('Status'),
                                    ])
                                    ->schema([
                                        TextEntry::make('work_order_number')
                                            ->label('Work Order #')
                                            ->badge()
                                            ->color('gray'),
                                        TextEntry::make('title')
                                            ->limit(50)
                                            ->weight('medium'),
                                        TextEntry::make('status')->badge(),
                                    ])
                                    ->hiddenLabel(),
                            ]),
                        SegmentTab::make('Procurements')
                            ->icon(Icons::CART)
                            ->badge(fn($record) => $record->requestedProcurementOrders()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No Order yet',
                                    description: 'Get started by creating a Procurement Order.',
                                    icon: Icons::CART,
                                    url: ProcurementOrderResource::getUrl('create')
                                )->hidden(fn($record) => $record->requestedProcurementOrders()->exists()),
                                RepeatableEntry::make('requestedProcurementOrders')
                                    ->label('Requested Orders')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Order Number'),
                                        RepeatableEntry\TableColumn::make('Type'),
                                        RepeatableEntry\TableColumn::make('Status'),
                                    ])
                                    ->schema([
                                        TextEntry::make('order_number')
                                            ->label('Order #')
                                            ->badge(),
                                        TextEntry::make('type')->badge(),
                                        TextEntry::make('status')->badge(),
                                    ])
                                    ->hiddenLabel(),
                            ]),
                        SegmentTab::make('Inventory Transactions')
                            ->icon(Icons::TRANSFER)
                            ->badge(fn($record) => $record->performedInventoryTransactions()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No Transfer yet',
                                    description: 'Get started by creating a Asset Transfer.',
                                    icon: Icons::TRANSFER,
                                    url: AssetTransferResource::getUrl('create')
                                )->hidden(fn($record) => $record->performedInventoryTransactions()->exists()),
                                RepeatableEntry::make('performedInventoryTransactions')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Created At'),
                                        RepeatableEntry\TableColumn::make('Transaction Type'),
                                        RepeatableEntry\TableColumn::make('Quantity'),
                                    ])
                                    ->schema([
                                        TextEntry::make('created_at')
                                            ->dateTime(config('ims.dateTimeFormat'))
                                            ->label('Transaction Date'),
                                        TextEntry::make('transaction_type')->badge(),
                                        TextEntry::make('quantity')->badge()->color('primary'),
                                    ])
                                    ->hiddenLabel(),
                            ]),
                        SegmentTab::make('Maintenances')
                            ->icon(Icons::WRENCH)
                            ->badge(fn($record) => $record->performedMaintenanceRecords()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No Maintenance yet',
                                    description: 'Get started by creating a Maintenance.',
                                    icon: Icons::WRENCH,
                                    url: MaintenanceRecordResource::getUrl('create')
                                )->hidden(fn($record) => $record->performedMaintenanceRecords()->exists()),
                                RepeatableEntry::make('performedMaintenanceRecords')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Asset'),
                                        RepeatableEntry\TableColumn::make('Type'),
                                        RepeatableEntry\TableColumn::make('Status'),
                                    ])
                                    ->schema([
                                        TextEntry::make('asset.name')->label('Asset'),
                                        TextEntry::make('type')->badge(),
                                        TextEntry::make('status')->badge(),
                                    ])
                                    ->hiddenLabel(),
                            ]),
                        SegmentTab::make('Licenses')
                            ->icon(Icons::KEY)
                            ->badge(fn($record) => $record->licenseAllocations()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No Software License yet',
                                    description: 'Get started by creating a Software License.',
                                    icon: Icons::KEY,
                                    url: SoftwareLicenseResource::getUrl('create')
                                )->hidden(fn($record) => $record->performedInventoryTransactions()->exists()),
                                RepeatableEntry::make('licenseAllocations')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Name'),
                                        RepeatableEntry\TableColumn::make('Version'),
                                        RepeatableEntry\TableColumn::make('Type'),
                                        RepeatableEntry\TableColumn::make('Status'),
                                    ])
                                    ->schema([
                                        TextEntry::make('license.name'),
                                        TextEntry::make('license.version'),
                                        TextEntry::make('license.type')->badge(),
                                        TextEntry::make('status')->badge(),
                                    ])
                                    ->hiddenLabel(),
                            ]),
                        SegmentTab::make('Alerts')
                            ->icon(Icons::ALERT)
                            ->badge(fn($record) => $record->acknowledgedAlerts()->count())
                            ->schema([
                                static::getEmptyState(
                                    title: 'No Alert yet',
                                    description: '',
                                    icon: Icons::ALERT
                                )->hidden(fn($record) => $record->acknowledgedAlerts()->exists()),
                                RepeatableEntry::make('acknowledgedAlerts')
                                    ->label('Acknowledged Alerts')
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Title'),
                                        RepeatableEntry\TableColumn::make('Severity'),
                                        RepeatableEntry\TableColumn::make('Acknowledged At'),
                                    ])
                                    ->schema([
                                        TextEntry::make('title')->weight('medium'),
                                        TextEntry::make('severity')->badge(),
                                        TextEntry::make('acknowledged_at')->dateTime(),
                                    ])->hiddenLabel(),
                            ]),
                    ])
                    ->variant('deafult')
                    ->fullWidth()
                    ->columnSpanFull(),

                ItemCardStack::make()
                    ->stackGap('lg')
                    ->extraAttributes(['class' => 'fff-form-layout fff-form-layout--wide'])
                    ->schema([
                        CoverCard::make()
                            ->backgroundImage('https://cdn.example.com/hero.jpg')
                            ->ratio('21:9')
                            ->fullWidth()
                            ->topTitle('New listing'),
                        SegmentTabs::make('Listing')
                            ->variant('ghost')
                            ->fullWidth()
                            ->tabs([
                                SegmentTab::make('Details')->schema([
                                    FlexTextInput::make('name')->label('Name'),
                                    FlexTextareaField::make('description')->label('Description'),
                                ]),
                                SegmentTab::make('Location')->schema([
                                    CountryField::make('country'),
                                    PhoneField::make('phone'),
                                ]),
                            ]),
                    ])
                ,

//                Tabs::make('Relationships')
//                    ->contained(true)
//                    ->tabs([
//                        Tabs\Tab::make('Assigned Assets')
//                            ->icon(Icons::ASSET)
//                            ->badge(fn($record) => $record->assetAssignmentsMade()->count())
//                            ->schema([
//                            ]),

//                        Tabs\Tab::make('Requested Work Orders')
//                            ->icon(Icons::WORK_ORDER)
//                            ->badge(fn($record) => $record->requestedWorkOrders()->count())
//                            ->schema([]),

//                        Tabs\Tab::make('Assigned Work Orders')
//                            ->icon(Icons::SCREW_DRIVER)
//                            ->badge(fn($record) => $record->assignedWorkOrders()->count())
//                            ->schema([]),

//                        Tabs\Tab::make('Procurements')
//                            ->icon(Icons::CART)
//                            ->badge(fn($record) => $record->requestedProcurementOrders()->count())
//                            ->schema([]),

//                        Tabs\Tab::make('Inventory Transactions')
//                            ->icon(Icons::TRANSFER)
//                            ->badge(fn($record) => $record->performedInventoryTransactions()->count())
//                            ->schema([]),

//                        Tabs\Tab::make('Maintenances')
//                            ->icon(Icons::WRENCH)
//                            ->badge(fn($record) => $record->performedMaintenanceRecords()->count())
//                            ->schema([]),
//                        Tabs\Tab::make('Licenses')
//                            ->icon(Icons::KEY)
//                            ->badge(fn($record) => $record->licenseAllocations()->count())
//                            ->schema([]),

//                        Tabs\Tab::make('Alerts')
//                            ->icon(Icons::ALERT)
//                            ->badge(fn($record) => $record->acknowledgedAlerts()->count())
//                            ->schema(fn($record) => []),
//                    ])
//                    ->columnSpanFull(),
            ]);
    }

    private static function getEmptyState(
        string    $title,
        string    $description,
        ?Phosphor $icon = null,
        ?string   $url = null,
        ?string   $actionLabel = 'Create',
    ): EmptyState
    {
        $emptyState = EmptyState::make($title)
            ->description($description)
            ->icon($icon)
            ->contained(false);

        if ($url) {
            $emptyState->footer([
                Action::make('action')
                    ->label($actionLabel)
                    ->icon(Icons::CREATE)
                    ->url($url),
            ]);
        }

        return $emptyState;
    }
}
