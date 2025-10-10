<?php

namespace App\Filament\Shop\Resources;

use App\Filament\BaseResource;
use App\Filament\Shop\Resources\MarqueeMessageResource\Pages;
use App\Models\MarqueeMessage;
use Filament\Forms;
use Filament\Tables;

class MarqueeMessageResource extends BaseResource
{
    protected static ?string $model = MarqueeMessage::class;

    // 👇 ADD THIS LINE
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Advertisement';

    // Note: use Forms\Form and Tables\Table in signatures so they match Filament's parent class
    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                ...static::shopField(),
                Forms\Components\TextInput::make('text')
                    ->label('Message Text')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('color')
                    ->label('Tailwind Color Class')
                    ->default('text-gray-800')
                    ->required(),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('text')
                    ->label('Message')
                    ->wrap(),
                Tables\Columns\TextColumn::make('color')
                    ->label('Color'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]); // disable bulk actions
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMarqueeMessages::route('/'),
        ];
    }
}
