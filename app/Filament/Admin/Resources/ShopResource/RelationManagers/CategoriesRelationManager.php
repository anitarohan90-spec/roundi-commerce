<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager;
use App\Models\Category;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoriesRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'categories';

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (string $operation, $state, $set, $get) {
                    $currentSlug = $get('slug');
                    $generatedSlug = Str::slug($state);

                    // If slug was not modified manually, regenerate it
                    if (blank($currentSlug) || $currentSlug === Str::slug($get('name', ''))) {
                        $shopId = $this->getOwnerRecord()->id;
                        $slug = $this->generateUniqueSlug($generatedSlug, $shopId);
                        $set('slug', $slug);
                    }
                })
                ->unique(
                    table: 'categories',
                    column: 'name',
                    ignoreRecord: true,
                    modifyRuleUsing: fn($rule) =>
                        $rule->where('shop_id', $this->getOwnerRecord()->id)
                ),

            TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->dehydrated()
                ->unique(
                    table: 'categories',
                    column: 'slug',
                    ignoreRecord: true,
                    modifyRuleUsing: fn($rule) =>
                        $rule->where('shop_id', $this->getOwnerRecord()->id)
                ),

            Select::make('category_id')->relationship('parentCategory', 'name'),

            Hidden::make('shop_id')
                ->dehydrateStateUsing(function ($state) {
                    return $state ?? $this->getOwnerRecord()->id ?? optional(Auth::user())->shop_id;
                })
                ->default(fn () => $this->getOwnerRecord()->id ?? optional(Auth::user())->shop_id),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->limit(50),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    protected function generateUniqueSlug(string $baseSlug, int $shopId): string
    {
        $slug = $baseSlug;
        $count = 2;

        while (Category::where('shop_id', $shopId)->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$count}";
            $count++;
        }

        return $slug;
    }
}
