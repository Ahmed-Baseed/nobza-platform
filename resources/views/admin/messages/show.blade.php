@extends('admin.layout')
@section('title','عرض رسالة')
@section('header-title','تفاصيل الرسالة')
@section('header-actions')
    <a href="{{ route('admin.messages.index') }}" class="header-btn header-btn-ghost">
        <i class="fa-solid fa-arrow-right"></i> العودة
    </a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 280px;gap:20px;align-items:start;">

    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ $contactMessage->subject }}</span>
            @if($contactMessage->status === 'new')
                <span class="badge badge-red">جديدة</span>
            @elseif($contactMessage->status === 'replied')
                <span class="badge badge-green">مُردود عليها</span>
            @else
                <span class="badge badge-gray">مقروءة</span>
            @endif
        </div>
        <div class="card-body">
            <p style="line-height:2;color:var(--text);white-space:pre-wrap;">{{ $contactMessage->message }}</p>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header"><span class="card-title">معلومات المرسل</span></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);">الاسم</div>
                    <div style="font-weight:700;">{{ $contactMessage->name }}</div>
                </div>
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);">البريد الإلكتروني</div>
                    <a href="mailto:{{ $contactMessage->email }}" style="color:var(--primary-light);font-weight:600;">{{ $contactMessage->email }}</a>
                </div>
                @if($contactMessage->phone)
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);">الهاتف</div>
                    <a href="tel:{{ $contactMessage->phone }}" style="color:var(--primary-light);font-weight:600;" dir="ltr">{{ $contactMessage->phone }}</a>
                </div>
                @endif
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);">تاريخ الإرسال</div>
                    <div style="font-weight:600;">{{ $contactMessage->created_at->format('Y/m/d H:i') }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $contactMessage->created_at->diffForHumans() }}</div>
                </div>
                @if($contactMessage->ip_address)
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted);">IP</div>
                    <div style="font-size:.8rem;color:var(--text-muted);" dir="ltr">{{ $contactMessage->ip_address }}</div>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">إجراءات</span></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:8px;">
                <a href="mailto:{{ $contactMessage->email }}?subject=رد: {{ urlencode($contactMessage->subject) }}"
                   class="btn btn-primary" style="justify-content:center;">
                    <i class="fa-solid fa-reply"></i> رد بالبريد
                </a>
                @if($contactMessage->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$contactMessage->phone) }}" target="_blank"
                   class="btn btn-success" style="justify-content:center;">
                    <i class="fa-brands fa-whatsapp"></i> رد بواتساب
                </a>
                @endif
                @if($contactMessage->status !== 'replied')
                <form action="{{ route('admin.messages.mark-replied', $contactMessage) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;">
                        <i class="fa-solid fa-check-double"></i> تمييز كمُردود
                    </button>
                </form>
                @endif
                @if($contactMessage->status !== 'new')
                <form action="{{ route('admin.messages.mark-new', $contactMessage) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-ghost" style="width:100%;justify-content:center;">
                        <i class="fa-solid fa-rotate-left"></i> إعادة كجديدة
                    </button>
                </form>
                @endif
                <form action="{{ route('admin.messages.destroy', $contactMessage) }}" method="POST"
                      onsubmit="return confirm('حذف هذه الرسالة؟')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;">
                        <i class="fa-solid fa-trash"></i> حذف الرسالة
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
