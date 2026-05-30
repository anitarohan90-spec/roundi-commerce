<?php

namespace App\Filament\Shop\Resources;

use App\Filament\BaseResource;
use App\Filament\Shop\Resources\NavigationLogoResource\Pages;
use App\Models\NavigationLogoHeader;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class NavigationLogoResource extends BaseResource
{
    protected static ?string $model = NavigationLogoHeader::class;
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon = 'heroicon-s-cog';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Logo settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...static::shopField(),
                // Swapped standard upload for Spatie Media Library field
                Forms\Components\SpatieMediaLibraryFileUpload::make('logos')
                    ->collection('logos')
                    ->label('Logo')
                    ->maxSize(60)
                    ->live(false)
                    ->disableLabel()
                    ->imagePreviewHeight('30')
                    ->hint('Max 60KB')
                    ->panelLayout('compact')
                    ->required(fn($record) => $record === null),

                Forms\Components\TextInput::make('link')
                    ->label('Logo URL')
                    ->placeholder('https://example.com'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Swapped to Spatie Media Library ImageColumn
                Tables\Columns\SpatieMediaLibraryImageColumn::make('logos')
                    ->collection('logos')
                    ->label('Logo')
                    ->circular()
                    ->height(24)
                    ->width(24),

                Tables\Columns\TextColumn::make('link')
                    ->label('Logo URL')
                    ->url(fn($record) => $record->link, shouldOpenInNewTab: true)
                    ->icon('heroicon-m-link'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNavigationLogos::route('/'),
            'edit'  => Pages\EditNavigationLogo::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}

// namespace App\Filament\Shop\Resources;

// use App\Filament\BaseResource;
// use App\Filament\Shop\Resources\NavigationLogoResource\Pages;
// use App\Models\NavigationLogoHeader;
// use Filament\Forms;
// use Filament\Forms\Form;
// use Filament\Resources\Resource;
// use Filament\Tables;
// use Filament\Tables\Table;

// class NavigationLogoResource extends BaseResource
// {
//     protected static ?string $model = NavigationLogoHeader::class;

//     // 👇 ADD THIS LINE
//     protected static ?string $tenantOwnershipRelationshipName = 'shop';

//     protected static ?string $navigationIcon = 'heroicon-s-cog';
//     protected static ?string $navigationGroup = 'Settings';
//     protected static ?string $navigationLabel = 'Logo settings';

//     public static function form(Form $form): Form
//     {
//         return $form
//             ->schema([
//                 ...static::shopField(),
//                 Forms\Components\FileUpload::make('logo')
//                     ->disk('public')
//                     ->directory('logos')
//                     ->image()
//                     ->preserveFilenames()
//                     ->maxSize(60)
//                     ->imagePreviewHeight('30')
//                     ->hint('Max 60KB')
//                     ->panelLayout('compact')
//                     ->required(fn($record) => $record === null),

//                 Forms\Components\TextInput::make('link')
//                     ->label('Logo URL')
//                     // ->url()
//                     ->placeholder('https://example.com'),
//             ]);
//     }

//     public static function table(Table $table): Table
//     {
//         return $table
//             ->columns([
//                 Tables\Columns\ImageColumn::make('logo')
//                     ->label('Logo')
//                     ->disk('public')
//                     ->circular()
//                     ->height(24)
//                     ->width(24),

//                 Tables\Columns\TextColumn::make('link')
//                     ->label('Logo URL')
//                     ->url(fn($record) => $record->link, shouldOpenInNewTab: true)
//                     ->icon('heroicon-m-link'),
//             ])
//             ->actions([
//                 Tables\Actions\EditAction::make(),
//             ])
//             ->bulkActions([]); // no bulk delete
//     }

//     public static function getRelations(): array
//     {
//         return [];
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => Pages\ListNavigationLogos::route('/'),
//             'edit'  => Pages\EditNavigationLogo::route('/{record}/edit'),
//             // removed 'create'
//         ];
//     }

//     // 🚫 Disable create & delete globally
//     public static function canCreate(): bool
//     {
//         return false;
//     }

//     public static function canDelete($record): bool
//     {
//         return false;
//     }

//     public static function canDeleteAny(): bool
//     {
//         return false;
//     }
// }
