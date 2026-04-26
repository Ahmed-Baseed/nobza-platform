<?php

namespace App\Filament\Client\Pages\Auth;

use App\Models\Plan;
use App\Models\Site;
use App\Models\Tenant;
use App\Models\Theme;
use App\Models\User;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Register as BaseRegister;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Register extends BaseRegister
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                TextInput::make('portfolio_name')
                    ->label('اسم محفظتك')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('portfolio_slug', Str::slug($state))),
                TextInput::make('portfolio_slug')
                    ->label('رابط المحفظة المقترح')
                    ->required()
                    ->maxLength(255)
                    ->unique(Tenant::class, 'slug')
                    ->prefix('nobza.com/p/'),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ])
            ->statePath('data');
    }

    protected function handleRegistration(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            // 1. Create the Tenant
            $tenant = Tenant::create([
                'name' => $data['portfolio_name'],
                'slug' => $data['portfolio_slug'],
                'plan_id' => Plan::where('price_monthly_sar', 0)->first()?->id, // Default to free plan
                'is_active' => true,
            ]);

            // 2. Create the User (System User)
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'client',
                'tenant_id' => $tenant->id,
            ]);

            // 3. Create a default Site record for the tenant
            Site::create([
                'tenant_id' => $tenant->id,
                'theme_id' => Theme::where('is_default', true)->first()?->id ?? Theme::first()?->id,
                'hero_title' => $data['portfolio_name'],
                'hero_subtitle' => 'مرحباً بك في موقعي الجديد',
                'is_published' => true,
            ]);

            return $user;
        });
    }
}
