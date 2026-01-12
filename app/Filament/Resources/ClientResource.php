<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Imports\ClientsImport;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Clients';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Name')
                ->required()
                ->maxLength(255)
                ->validationMessages([
                    'required' => 'Name is required.',
                ]),
            Forms\Components\TextInput::make('phone')
                ->label('Phone')
                ->required()
                ->tel()
                ->unique(ignoreRecord: true)
                ->rules([
                    fn (Get $get) => [new \App\Rules\ValidPhone($get('country_code') ?: null)],
                ])
                ->helperText('Use international format like +3816... or set Country Code.' )
                ->validationMessages([
                    'required' => 'Phone is required.',
                    'unique' => 'This phone number already exists.',
                ]),
            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->maxLength(255)
                ->validationMessages([
                    'email' => 'Please enter a valid email address.',
                ]),
            Forms\Components\TextInput::make('country_code')
                ->label('Country Code')
                ->maxLength(5)
                ->placeholder('e.g. RS, US')
                ->rules(['nullable','regex:/^[A-Z]{2,3}$/'])
                ->helperText('Optional ISO country code (e.g. RS). Used for phone parsing if number not in + format.')
                ->validationMessages([
                    'regex' => 'Country code must be 2-3 uppercase letters (ISO).',
                ]),
            Forms\Components\Toggle::make('active')->label('Active')->default(true),
            Forms\Components\Select::make('groups')
                ->relationship('groups', 'name')
                ->multiple()
                ->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\IconColumn::make('active')->boolean(),
                Tables\Columns\TextColumn::make('groups_count')->counts('groups')->label('Groups')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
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
                        $import = new ClientsImport();
                        Excel::import($import, $path);
                        $s = $import->getSummary();
                        Notification::make()
                            ->title('Import completed')
                            ->body("Created: {$s['created']} | Updated: {$s['updated']} | Groups attached: {$s['groups_attached']} | Failures: {$s['failures']}")
                            ->success()
                            ->send();
                    })
                    ->extraModalFooterActions([
                        Tables\Actions\Action::make('download-template')
                            ->label('Download template')
                            ->url('/storage/imports/template.csv')
                            ->openUrlInNewTab(),
                    ]),
                Tables\Actions\Action::make('export')
                    ->label('Export to Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('clients.export'))
                    ->openUrlInNewTab(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
