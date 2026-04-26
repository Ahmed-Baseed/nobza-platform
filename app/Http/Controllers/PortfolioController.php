<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class PortfolioController extends Controller
{
    /**
     * Show the tenant's public portfolio.
     */
    public function index(Tenant $tenant)
    {
        if (! $tenant->is_active) {
            abort(403, 'هذا الموقع غير نشط حالياً');
        }

        $site = $tenant->site;
        if (! $site || ! $site->is_published) {
            if (! auth()->check() || auth()->user()->tenant_id !== $tenant->id) {
                abort(404, 'الموقع تحت الإنشاء');
            }
        }

        $projects = $tenant->projects()->published()->ordered()->get();
        $services = $tenant->services()->active()->ordered()->get();
        $categories = $tenant->categories()->active()->get();

        $viewPath = $site->getThemeViewPath();

        return view($viewPath, compact('tenant', 'site', 'projects', 'services', 'categories'));
    }

    /**
     * Show a single project detail page.
     */
    public function showProject(Tenant $tenant, string $slug)
    {
        $project = $tenant->projects()->where('slug', $slug)->firstOrFail();
        $site = $tenant->site;

        $viewPath = $tenant->theme?->getProjectViewPath() ?? 'themes.starter.project-detail';

        return view($viewPath, compact('tenant', 'site', 'project'));
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $message = new ContactMessage($validated);
        $message->tenant_id = $tenant->id;
        $message->ip_address = $request->ip();
        $message->save();

        // Optional: Send notification to tenant owner
        
        return back()->with('success', 'تم إرسال رسالتك بنجاح. سنقوم بالرد عليك قريباً.');
    }
}
