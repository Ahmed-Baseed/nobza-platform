@extends('admin.layout')
@section('title','الخدمات')
@section('header-title','إدارة الخدمات')
@section('header-actions')
    <a href="{{ route('admin.services.create') }}" class="header-btn header-btn-primary">
        <i class="fa-solid fa-plus"></i> خدمة جديدة
    </a>
@endsection

@section('content')
<div class="card">
    <div class="table-wrap">
        @if($services->count())
        <table>
            <thead><tr><th>الأيقونة</th><th>العنوان</th><th>الميزات</th><th>الحالة</th><th>الترتيب</th><th>إجراءات</th></tr></thead>
            <tbody>
            @foreach($services as $svc)
                <tr>
                    <td style="font-size:1.5rem;">{{ $svc->icon ?: '⚙️' }}</td>
                    <td style="font-weight:700;">{{ $svc->title }}</td>
                    <td style="color:var(--text-muted);">{{ count($svc->features ?? []) }} ميزة</td>
                    <td>
                        @if($svc->is_active)
                            <span class="badge badge-green">نشطة</span>
                        @else
                            <span class="badge badge-gray">معطلة</span>
                        @endif
                    </td>
                    <td style="color:var(--text-muted);">{{ $svc->sort_order }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.services.edit', $svc) }}" class="btn btn-sm btn-ghost">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.services.destroy', $svc) }}" method="POST"
                                  onsubmit="return confirm('حذف هذه الخدمة؟')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $services->links('admin.partials.pagination') }}
        @else
            <div class="empty-state">
                <div class="empty-state-icon">⚙️</div>
                <div>لا توجد خدمات بعد</div>
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary" style="margin-top:16px;">أضف خدمة</a>
            </div>
        @endif
    </div>
</div>
@endsection
