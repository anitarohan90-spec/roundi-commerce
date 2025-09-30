<?php

namespace App\Filament\Shop\Pages;

use App\Filament\Traits\HasShopAccess;
use App\Models\Setting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class AppSettings extends Page implements HasForms
{
    use InteractsWithForms, HasShopAccess;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.shop.pages.app-settings';
    protected static ?int $navigationSort = 100;
    protected static ?string $navigationGroup = 'App settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        $config = config('services_fallback');

        $sections = [];

        foreach ($config as $group => $fields) {
            $inputs = [];

            foreach ($fields as $key => $default) {
                // choose input type based on key
                if (str_contains($key, 'password') || str_contains($key, 'secret') || str_contains($key, 'token') || str_contains($key, 'key')) {
                    $inputs[] = TextInput::make($key)
                        ->label(ucwords(str_replace('_', ' ', $key)))
                        ->password()
                        ->revealable();
                } elseif (str_contains($key, 'email')) {
                    $inputs[] = TextInput::make($key)
                        ->label(ucwords(str_replace('_', ' ', $key)))
                        ->email();
                } elseif ($key === 'mpesa_env') {
                    $inputs[] = Select::make($key)
                        ->label('M-Pesa Environment')
                        ->options([
                            'sandbox' => 'Sandbox',
                            'production' => 'Production',
                        ]);
                } else {
                    $inputs[] = TextInput::make($key)
                        ->label(ucwords(str_replace('_', ' ', $key)));
                }
            }

            $sections[] = Section::make(ucwords(str_replace('_', ' ', $group)))
                ->schema($inputs)
                ->columns(2);
        }

        return $form->schema($sections)->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        Cache::forget('app_settings');

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();
    }
}
