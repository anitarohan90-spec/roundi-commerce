<?php

namespace App\Filament\Shop\Resources;

use App\Filament\BaseResource;
use App\Filament\Shop\Resources\HeaderResource\Pages;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use App\Models\Header;
use App\Models\Shop;
use Filament\Forms;
use Filament\Tables;


class HeaderResource extends BaseResource
{
    protected static ?string $model = Header::class;

    // 👇 ADD THIS LINE
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Header settings';

    protected static bool $isSingleton = true;

    public static function form(Form $form): Form
    {
        return $form->schema([
            ...static::shopField(),
            Forms\Components\TextInput::make('shop_name')->required(),
            Forms\Components\TextInput::make('contact_title')->required(),
            Forms\Components\Select::make('status_text')
                ->label('Shop Status')
                ->options([
                    'Open all day' => 'Open all day',
                    'Closed' => 'Closed',
                ])
                ->default('Open all day')
                ->required(),

            Forms\Components\Textarea::make('description'),
            Forms\Components\TextInput::make('phone'),
            Forms\Components\TextInput::make('website'),
            Forms\Components\TextInput::make('instagram'),
            Forms\Components\TextInput::make('address'),
        ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shop_name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_title'),
                Tables\Columns\BadgeColumn::make('status_text')
                    ->label('Shop Status')
                    ->colors([
                        'success' => fn($state): bool => $state === 'Open all day',
                        'danger'  => fn($state): bool => $state === 'Closed',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => fn($state): bool => $state === 'Open all day',
                        'heroicon-o-x-circle'     => fn($state): bool => $state === 'Closed',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('website'),
                Tables\Columns\TextColumn::make('instagram'),
                Tables\Columns\TextColumn::make('address'),
            ])
            ->actions([
                
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHeaders::route('/'), // Add this line
            'edit' => Pages\EditHeader::route('/{record}/edit'),
        ];
    }


}
