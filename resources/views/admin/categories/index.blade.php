@extends('admin.layout')
@section('title','الفئات')
@section('header-title','إدارة الفئات')
@section('header-actions')
    <a href="{{ route('admin.categories.create') }}" class="header-btn header-btn-primary">
        <i class="fa-solid fa-plus"></i> فئة جديدة
    </a>
@endsection

@section('content')
<div class="card">
    <div class="table-wrap">
        @if($categories->count())
        <table>
            <thead><tr><th>الاسم</th><th>الرابط</th><th>المشاريع</th><th>الحالة</th><th>الترتيب</th><th>إجراءات</th></tr></thead>
            <tbody>
            @foreach($categories as $cat)
                <tr>
                    <td style="font-weight:700;">{{ $cat->name }}</td>
                    <td style="font-size:.8rem;color:var(--text-muted);" dir="ltr">{{ $cat->slug }}</td>
                    <td><span class="badge badge-purple">{{ $cat->projects_count }}</span></td>
                    <td>
                        @if($cat->is_active)
                            <span class="badge badge-green">نشطة</span>
                        @else
                            <span class="badge badge-gray">معطلة</span>
                        @endif
                    </td>
                    <td style="color:var(--text-muted);">{{ $cat->sort_order }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-ghost">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST"
                                  onsubmit="return confirm('حذف هذه الفئة؟')">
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
        {{ $categories->links('admin.partials.pagination') }}
        @else
            <div class="empty-state">
                <div class="empty-state-icon">🏷️</div>
                <div>لا توجد فئات بعد</div>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary" style="margin-top:16px;">أضف فئة</a>
            </div>
        @endif
    </div>
</div>
@endsection
