@extends('layouts.app')

@section('title', 'Setup First Admin')

@section('content')
<div style="max-width: 500px; margin: 0 auto;">
    <div style="background: #fff3cd; border: 2px solid #ffc107; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <strong>⚠️ تحذير أمني:</strong>
        <p>هذه الصفحة لإنشاء أول Admin فقط. احذفها بعد الاستخدام!</p>
    </div>

    <h2>إنشاء أول Admin</h2>
    
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('setup.admin.store') }}">
        @csrf
        
        <div class="form-group">
            <label>الاسم</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" required>
            @error('password')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn btn-primary">إنشاء Admin</button>
    </form>

    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
        <p><strong>ملاحظة:</strong></p>
        <ul>
            <li>استخدم هذه الصفحة مرة واحدة فقط</li>
            <li>بعد إنشاء Admin، احذف الملفات التالية:
                <ul>
                    <li>resources/views/auth/setup-admin.blade.php</li>
                    <li>Route من web.php</li>
                </ul>
            </li>
        </ul>
    </div>
</div>
@endsection
