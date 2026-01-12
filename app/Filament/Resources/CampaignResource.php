<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CampaignResource\Pages;
use App\Filament\Resources\CampaignResource\RelationManagers\GroupsRelationManager;
use App\Jobs\DispatchCampaign as DispatchCampaignJob;
use App\Models\Campaign;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Imports\CampaignsImport;
use Maatwebsite\Excel\Facades\Excel;

class CampaignResource extends Resource
{
    protected static ?string $model = Campaign::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationLabel = 'Campaigns';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Name')
                ->required()
                ->maxLength(255)
                ->validationMessages([
                    'required' => 'Campaign name is required.',
                ]),
            Forms\Components\Textarea::make('message_text')
                ->label('Message')
                ->rows(5)
                ->required()
                ->maxLength(160)
                ->helperText('Max 160 characters for a single SMS segment.')
                ->validationMessages([
                    'required' => 'Message text is required.',
                    'max' => 'Message must be at most 160 characters.',
                ]),
            Forms\Components\DateTimePicker::make('scheduled_at')
                ->label('Scheduled At')
                ->seconds(false),
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'pending' => 'Pending',
                    'dispatched' => 'Dispatched',
                ])->default('draft'),
            Forms\Components\Select::make('groups')
                ->label('Groups')
                ->relationship('groups', 'name')
                ->multiple()
                ->preload()
                ->required()
                ->validationMessages([
                    'required' => 'Select at least one group.',
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()->sortable(),
                Tables\Columns\TextColumn::make('groups_count')->counts('groups')->label('Groups'),
                Tables\Columns\TextColumn::make('scheduled_at')->dateTime(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('import')
                    ->label('Import from Excel')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->disk('local')
                            ->directory('imports')
                            ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','application/vnd.ms-excel','text/csv'])
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $path = storage_path('app/' . $data['file']);
                        Excel::import(new CampaignsImport, $path);
                    })
                    ->extraModalFooterActions([
                        Tables\Actions\Action::make('download-template')
                            ->label('Download template')
                            ->url('/storage/imports/campaigns_template.csv')
                            ->openUrlInNewTab(),
                    ])
                    ->successNotificationTitle('Campaigns imported successfully'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('dispatch')
                    ->label('Dispatch now')
                    ->requiresConfirmation()
                    ->action(fn($record) => DispatchCampaignJob::dispatch($record))
                    ->visible(fn($record) => in_array($record->status, ['draft','pending'])),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            GroupsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCampaigns::route('/'),
            'create' => Pages\CreateCampaign::route('/create'),
            'edit' => Pages\EditCampaign::route('/{record}/edit'),
        ];
    }
}

