<?php

namespace App\Filament\Admin\Pages;

use App\Models\ContactMessage;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Filament\Pages\Page;

class AdminDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.admin.pages.admin-dashboard';
    protected static ?string $navigationLabel = 'لوحة التحكم';
    protected static ?string $title = 'لوحة تحكم Nobza';
    protected static ?int $navigationSort = -1;

    public int $totalTenants;
    public int $activeTenants;
    public int $totalUsers;
    public int $newMessages;
    public int $activeSubscriptions;

    public function mount(): void
    {
        $this->totalTenants        = Tenant::count();
        $this->activeTenants       = Tenant::active()->count();
        $this->totalUsers          = User::where('role', 'client')->count();
        $this->newMessages         = ContactMessage::where('status', 'new')->count();
        $this->activeSubscriptions = Subscription::active()->count();
    }
}
