<?php

namespace App\Filament\Shop\Resources;

use App\Filament\Shop\Resources\BackgroundColorsResource\Pages;
use App\Models\BackgroundColor;
use App\Filament\BaseResource;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Tables;


class BackgroundColorsResource extends BaseResource
{
    protected static ?string $model = BackgroundColor::class;
    // 👇 ADD THIS LINE
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon  = 'heroicon-o-swatch';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Theme Colors';

    /**
     * Only allow editing the first (and only) record.
     */
    public static function canCreate(): bool
    {
        return false; // no new records
    }

    public static function form(Form $form): Form
    {
        $presetOptions = [
            '#ffffff' => 'White',
            '#f3f4f6' => 'Gray',
            '#000000' => 'Black',
            '#1d4ed8' => 'Blue',
            '#dc2626' => 'Red',
            '#16a34a' => 'Green',
            '#facc15' => 'Yellow',
            '#9333ea' => 'Purple',
        ];

        return $form
            ->schema([
                ...static::shopField(),
                Forms\Components\Section::make('Theme Backgrounds')
                    // ->description('Choose or customize the background color for each section.')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('bg_color1')
                                ->label('Body Background')
                                ->options($presetOptions)
                                ->searchable()
                                ->default('#f3f4f6')
                                ->reactive(),
                            Forms\Components\ColorPicker::make('bg_color1')
                                ->label('Custom Body Color'),

                            // Header
                            Forms\Components\Select::make('bg_color')
                                ->label('Header Background')
                                ->options($presetOptions)
                                ->searchable()
                                ->default('#f3f4f6')
                                ->reactive(),
                            Forms\Components\ColorPicker::make('bg_color')
                                ->label('Custom Header Color'),
                                // Secondary
                            Forms\Components\Select::make('bg_color4')
                                ->label('HeaderCard Background')
                                ->options($presetOptions)
                                ->searchable()
                                ->default('#f3f4f6')
                                ->reactive(),
                            Forms\Components\ColorPicker::make('bg_color4')
                                ->label('Custom Secondary Color'),

                            // Navbar
                            Forms\Components\Select::make('bg_color3')
                                ->label('Navbar Background')
                                ->options($presetOptions)
                                ->searchable()
                                ->default('#f3f4f6')
                                ->reactive(),
                            Forms\Components\ColorPicker::make('bg_color3')
                                ->label('Custom Navbar Color'),

                            // Footer
                            Forms\Components\Select::make('bg_color2')
                                ->label('Footer Background')
                                ->options($presetOptions)
                                ->searchable()
                                ->default('#f3f4f6')
                                ->reactive(),
                            Forms\Components\ColorPicker::make('bg_color2')
                                ->label('Custom Footer Color'),


                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ColorColumn::make('bg_color1')->label('Body'),
                Tables\Columns\ColorColumn::make('bg_color')->label('Header'),
                Tables\Columns\ColorColumn::make('bg_color4')->label('HeaderCard'),
                Tables\Columns\ColorColumn::make('bg_color3')->label('Navbar'),
                Tables\Columns\ColorColumn::make('bg_color2')->label('Footer'),

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]); // disable bulk actions
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBackgroundColors::route('/'),
            'edit' => Pages\EditBackgroundColor::route('/{record}/edit'),
        ];
    }
}
