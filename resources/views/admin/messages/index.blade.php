@extends('admin.layout')
@section('title','الرسائل')
@section('header-title','صندوق الرسائل')

@section('content')
{{-- Filter tabs --}}
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
    @foreach([''=>'الكل','new'=>'جديدة','read'=>'مقروءة','replied'=>'مُردود عليها'] as $val => $label)
        <a href="{{ route('admin.messages.index', $val ? ['status'=>$val] : []) }}"
           class="btn {{ request('status', '') === $val ? 'btn-primary' : 'btn-ghost' }}">
            {{ $label }}
            <span class="badge {{ $val === '' ? 'badge-gray' : ($val === 'new' ? 'badge-red' : ($val === 'replied' ? 'badge-green' : 'badge-gray')) }}"
                  style="margin-right:2px;">{{ $counts[$val === '' ? 'all' : $val] }}</span>
        </a>
    @endforeach
</div>

<form action="{{ route('admin.messages.bulk-action') }}" method="POST" id="bulk-form">
    @csrf
    <div style="display:flex;gap:8px;margin-bottom:14px;align-items:center;">
        <select name="action" class="form-control" style="width:auto;">
            <option value="">— إجراء جماعي —</option>
            <option value="read">تمييز كمقروء</option>
            <option value="replied">تمييز كمُردود</option>
            <option value="delete">حذف</option>
        </select>
        <button type="submit" class="btn btn-ghost" onclick="return document.querySelectorAll('.msg-check:checked').length > 0 || (alert('اختر رسائل أولاً') && false)">
            تنفيذ
        </button>
    </div>

<div class="card">
    <div class="table-wrap">
        @if($messages->count())
        <table>
            <thead>
                <tr>
                    <th><input type="checkbox" id="check-all" style="accent-color:var(--primary);" aria-label="تحديد الكل"></th>
                    <th>المرسل</th>
                    <th>الموضوع</th>
                    <th>الهاتف</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
            @foreach($messages as $msg)
                <tr style="{{ $msg->isUnread() ? 'background:rgba(108,99,255,.04);' : '' }}">
                    <td>
                        <input type="checkbox" name="ids[]" value="{{ $msg->id }}" class="msg-check"
                            style="accent-color:var(--primary);" aria-label="تحديد الرسالة">
                    </td>
                    <td>
                        <div style="font-weight:{{ $msg->isUnread() ? '800' : '500' }};">{{ $msg->name }}</div>
                        <div style="font-size:.75rem;color:var(--text-muted);">{{ $msg->email }}</div>
                    </td>
                    <td style="font-weight:{{ $msg->isUnread() ? '700' : '400' }};max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        {{ $msg->subject }}
                    </td>
                    <td style="color:var(--text-muted);font-size:.8rem;" dir="ltr">{{ $msg->phone ?: '—' }}</td>
                    <td>
                        @if($msg->status === 'new')
                            <span class="badge badge-red"><i class="fa-solid fa-circle" style="font-size:.45rem;"></i> جديدة</span>
                        @elseif($msg->status === 'replied')
                            <span class="badge badge-green">مُردود</span>
                        @else
                            <span class="badge badge-gray">مقروءة</span>
                        @endif
                    </td>
                    <td style="color:var(--text-muted);font-size:.78rem;white-space:nowrap;">
                        {{ $msg->created_at->format('Y/m/d H:i') }}
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-sm btn-ghost" title="عرض">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            @if($msg->status !== 'replied')
                            <form action="{{ route('admin.messages.mark-replied', $msg) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="تمييز كمُردود">
                                    <i class="fa-solid fa-check-double"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST"
                                  onsubmit="return confirm('حذف هذه الرسالة؟')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $messages->links('admin.partials.pagination') }}
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <div>لا توجد رسائل في هذا القسم</div>
            </div>
        @endif
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('check-all').addEventListener('change', function(){
    document.querySelectorAll('.msg-check').forEach(c => c.checked = this.checked);
});
</script>
@endpush
