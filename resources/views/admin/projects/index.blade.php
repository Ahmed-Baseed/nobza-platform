@extends('admin.layout')
@section('title','المشاريع')
@section('header-title','إدارة المشاريع')
@section('header-actions')
    <a href="{{ route('admin.projects.create') }}" class="header-btn header-btn-primary">
        <i class="fa-solid fa-plus"></i> مشروع جديد
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">جميع المشاريع ({{ $projects->total() }})</span>
    </div>
    <div class="table-wrap">
        @if($projects->count())
        <table>
            <thead>
                <tr>
                    <th>المشروع</th>
                    <th>الفئة</th>
                    <th>الحالة</th>
                    <th>مميز</th>
                    <th>الترتيب</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
            @foreach($projects as $project)
                <tr style="{{ $project->trashed() ? 'opacity:.5;' : '' }}">
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="project-thumb">
                                @if($project->featured_image)
                                    <img src="{{ asset('storage/'.$project->featured_image) }}" alt="" style="width:50px;height:38px;border-radius:6px;object-fit:cover;">
                                @else
                                    <span>📁</span>
                                @endif
                            </div>
                            <div>
                                <div style="font-weight:700;">{{ $project->title }}</div>
                                <div style="font-size:.75rem;color:var(--text-muted);">{{ $project->slug }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($project->category)
                            <span class="badge badge-purple">{{ $project->category->name }}</span>
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td>
                        @if($project->trashed())
                            <span class="badge badge-red">محذوف</span>
                        @elseif($project->status === 'published')
                            <span class="badge badge-green">منشور</span>
                        @else
                            <span class="badge badge-gray">مسودة</span>
                        @endif
                    </td>
                    <td>
                        @if($project->is_featured)
                            <i class="fa-solid fa-star" style="color:var(--gold);"></i>
                        @else
                            <i class="fa-regular fa-star" style="color:var(--text-muted);"></i>
                        @endif
                    </td>
                    <td style="color:var(--text-muted);">{{ $project->sort_order }}</td>
                    <td style="color:var(--text-muted);font-size:.78rem;white-space:nowrap;">
                        {{ $project->created_at->format('Y/m/d') }}
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @if($project->trashed())
                                <form action="{{ route('admin.projects.restore', $project->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="استعادة">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.projects.force-delete', $project->id) }}" method="POST"
                                      onsubmit="return confirm('حذف نهائي؟ لا يمكن التراجع.')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="حذف نهائي">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-ghost" title="تعديل">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.projects.toggle', $project) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $project->status === 'published' ? 'btn-warning' : 'btn-success' }}" title="{{ $project->status === 'published' ? 'إلغاء النشر' : 'نشر' }}">
                                        <i class="fa-solid {{ $project->status === 'published' ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                      onsubmit="return confirm('حذف هذا المشروع؟')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @if($project->status === 'published')
                                    <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="btn btn-sm btn-ghost" title="عرض">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $projects->links('admin.partials.pagination') }}
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📁</div>
                <div class="empty-state-text">لا توجد مشاريع حتى الآن</div>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary" style="margin-top:16px;">أضف أول مشروع</a>
            </div>
        @endif
    </div>
</div>
@endsection
