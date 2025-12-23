@extends('auth.include.guest',['title'=>'تحقق من بريدك'])
@section('content')
    {{-- :guard="$guard" --}}
 <section class="confirmation-section">
        <div class="confirmation-container">
            <div class="confirmation-icon">
                <i class="fas fa-paper-plane"></i>
            </div>          
            <div class="confirmation-header">
                <h1>تم إرسال رابط التحقق</h1>
            </div>
            
            <div class="confirmation-message">
                <p>لقد أرسلنا رابط تحقق إلى بريدك الإلكتروني <strong>example@email.com</strong>. يرجى التحقق من صندوق الوارد الخاص بك.</p>
                <p>إذا لم تجد البريد الإلكتروني، يرجى التحقق من مجلد الرسائل غير المرغوب فيها (Spam) أو إعادة إرسال الرابط.</p>
            </div>
            
            <a class="btn-home" href="{{ route($guard.'.login') }}">
                <i class="fas fa-home"></i> العودة إلى الصفحة الرئيسية
            </ش>
            
            <div class="resend-link">
                لم تصلك الرسالة؟ <a href="{{ route('conf') }}">إعادة إرسال رابط التحقق</a>
            </div>
        </div>
    </section>
@endsection
    
    
 