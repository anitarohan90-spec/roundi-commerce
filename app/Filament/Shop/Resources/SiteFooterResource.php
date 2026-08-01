<?php

namespace App\Filament\Shop\Resources;

use App\Filament\BaseResource;
use App\Filament\Shop\Resources\SiteFooterResource\Pages\ManageSiteFooter;
use App\Models\SiteFooter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteFooterResource extends BaseResource
{
    protected static ?string $model = SiteFooter::class;
    // 👇 ADD THIS LINE
    protected static ?string $tenantOwnershipRelationshipName = 'shop';
    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Footer settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...static::shopField(),
                Forms\Components\SpatieMediaLibraryFileUpload::make('logo')
                ->collection('logos')
                ->image()
                ->live(false)
                ->disableLabel()
                ->preserveFilenames()
                ->maxSize(2048)
                ->imagePreviewHeight('200')
                ->panelAspectRatio('1:1')
                ->panelLayout('integrated')
                ->hint('Max 2MB'),
                    // ->dehydrateStateUsing(fn($state) => $state),

                Forms\Components\TextInput::make('link')
                    ->label('Logo Link')
                    ->url()
                    ->default(url('/')),

                Forms\Components\TextInput::make('footer_text')
                    ->label('Footer Text')
                    ->required()
                    ->maxLength(255),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\SpatieMediaLibraryImageColumn::make('logos')
                    ->collection('logos')
                    ->label('Logo')
                    ->circular()
                    ->height(60),

                Tables\Columns\TextColumn::make('link')
                    ->label('Logo Link')
                    ->url(fn($record) => $record->link, shouldOpenInNewTab: true)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('footer_text')
                    ->label('Footer Text'),


            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]); // disable bulk delete
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSiteFooter::route('/'), // Add this line
        ];
    }

    public static function canCreate(): bool
    {
        return false; // prevent creating multiple footers
    }

    public static function canDeleteAny(): bool
    {
        return false; // prevent deleting
    }
}
