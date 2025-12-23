@extends('auth.include.guest',['title'=>'التحقق من البريد'])
@section('content')
    
<section class="email-verification-section">
    <div class="email-verification-container">
        <div class="email-verification-card">
            <div class="verification-success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="verification-success-title">تم التحقق من البريد الإلكتروني بنجاح!</h1>
            <p class="verification-success-message">تهانينا! لقد تم التحقق من بريدك الإلكتروني بنجاح. يمكنك الآن تسجيل الدخول إلى حسابك والاستفادة من جميع ميزات منصة FreelanGo.</p>
            
            <div class="verification-process-steps">
                <div class="verification-step">
                    <i class="fas fa-check-circle step-icon"></i>
                    <div class="step-details">
                        <h3 class="step-title">إنشاء الحساب</h3>
                        <p class="step-description">لقد أكملت بنجاح إنشاء حسابك على المنصة</p>
                    </div>
                </div>
                <div class="verification-step">
                    <i class="fas fa-check-circle step-icon"></i>
                    <div class="step-details">
                        <h3 class="step-title">التحقق من البريد الإلكتروني</h3>
                        <p class="step-description">تم التحقق من بريدك الإلكتروني بنجاح</p>
                    </div>
                </div>
                <div class="verification-step">
                    <i class="fas fa-arrow-right step-icon"></i>
                    <div class="step-details">
                        <h3 class="step-title">تسجيل الدخول</h3>
                        <p class="step-description">يمكنك الآن تسجيل الدخول إلى حسابك</p>
                    </div>
                </div>
            </div>
            
            <div class="verification-action-buttons">
                <a href="login.html" class="btn btn-primary btn-verify-login">
                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                </a>
                <a href="index.html" class="btn btn-outline-primary btn-verify-home">
                    <i class="fas fa-home"></i> العودة إلى الصفحة الرئيسية
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
