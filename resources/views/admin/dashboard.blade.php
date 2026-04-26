@extends('admin.layout')

@section('title', 'الإحصائيات')
@section('header-title', 'لوحة الإحصائيات')

@section('header-actions')
    <a href="{{ route('admin.projects.create') }}" class="header-btn header-btn-primary">
        <i class="fa-solid fa-plus"></i>
        مشروع جديد
    </a>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(108,99,255,.15);">
            <i class="fa-solid fa-briefcase" style="color:var(--primary-light);"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['total_projects'] }}</div>
            <div class="stat-label">إجمالي المشاريع</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(67,233,123,.15);">
            <i class="fa-solid fa-circle-check" style="color:var(--accent2);"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['published_projects'] }}</div>
            <div class="stat-label">مشاريع منشورة</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(247,201,72,.15);">
            <i class="fa-solid fa-pen-to-square" style="color:var(--gold);"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['draft_projects'] }}</div>
            <div class="stat-label">مسودات</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,101,132,.15);">
            <i class="fa-solid fa-envelope" style="color:var(--accent);"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['unread_messages'] }}</div>
            <div class="stat-label">رسائل غير مقروءة</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(108,99,255,.15);">
            <i class="fa-solid fa-comments" style="color:var(--primary-light);"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['total_messages'] }}</div>
            <div class="stat-label">إجمالي الرسائل</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(67,233,123,.15);">
            <i class="fa-solid fa-gears" style="color:var(--accent2);"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['total_services'] }}</div>
            <div class="stat-label">خدمات نشطة</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;flex-wrap:wrap;">

    {{-- Recent Messages --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="fa-solid fa-envelope" style="color:var(--accent);margin-left:6px;"></i>
                آخر الرسائل
            </span>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-ghost btn-sm">عرض الكل</a>
        </div>
        @if($recent_messages->count())
        <div class="table-wrap">
            <table>
                <thead><tr><th>الاسم</th><th>الموضوع</th><th>التاريخ</th><th></th></tr></thead>
                <tbody>
                @foreach($recent_messages as $msg)
                    <tr>
                        <td>
                            <div style="font-weight:700;">{{ $msg->name }}</div>
                            <div style="font-size:.75rem;color:var(--text-muted);">{{ $msg->email }}</div>
                        </td>
                        <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $msg->subject }}</td>
                        <td style="white-space:nowrap;color:var(--text-muted);font-size:.78rem;">{{ $msg->created_at->diffForHumans() }}</td>
                        <td>
                            @if($msg->isUnread())
                                <span class="badge badge-red">جديد</span>
                            @else
                                <span class="badge badge-gray">{{ $msg->status === 'replied' ? 'مُردود' : 'مقروء' }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state"><div class="empty-state-icon">📭</div><div>لا توجد رسائل بعد</div></div>
        @endif
    </div>

    {{-- Recent Projects --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="fa-solid fa-briefcase" style="color:var(--primary-light);margin-left:6px;"></i>
                آخر المشاريع
            </span>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost btn-sm">عرض الكل</a>
        </div>
        @if($recent_projects->count())
        <div class="table-wrap">
            <table>
                <thead><tr><th>المشروع</th><th>الحالة</th><th>التاريخ</th></tr></thead>
                <tbody>
                @foreach($recent_projects as $project)
                    <tr>
                        <td>
                            <div style="font-weight:700;">{{ $project->title }}</div>
                            @if($project->category)
                                <span class="badge badge-purple" style="margin-top:3px;">{{ $project->category->name }}</span>
                            @endif
                        </td>
                        <td>
                            @if($project->status === 'published')
                                <span class="badge badge-green">منشور</span>
                            @else
                                <span class="badge badge-gray">مسودة</span>
                            @endif
                        </td>
                        <td style="color:var(--text-muted);font-size:.78rem;">{{ $project->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state"><div class="empty-state-icon">📁</div><div>لا توجد مشاريع بعد</div></div>
        @endif
    </div>

</div>
@endsection
