<?php

namespace App\Filament\Client\Pages;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Site;
use Filament\Pages\Page;

class ClientDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'لوحة التحكم';
    protected static ?string $title = 'نظرة عامة';
    protected static ?int $navigationSort = -1;

    protected static string $view = 'filament.client.pages.client-dashboard';

    public int $totalProjects = 0;
    public int $totalServices = 0;
    public int $unreadMessages = 0;
    public bool $isPublished = false;
    public string $portfolioUrl = '';

    public function mount(): void
    {
        $tenantId = auth()->user()->tenant_id;

        $this->totalProjects = Project::count();
        $this->totalServices = Service::count();
        $this->unreadMessages = ContactMessage::where('status', 'new')->count();

        $site = Site::where('tenant_id', $tenantId)->first();
        if ($site) {
            $this->isPublished = $site->is_published;
            $this->portfolioUrl = route('portfolio.index', auth()->user()->tenant->slug);
        }
    }
}
