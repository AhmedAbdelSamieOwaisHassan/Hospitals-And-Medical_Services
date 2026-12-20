<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إنشاء حساب | برنامج المستشفيات</title>
    <link rel="icon" href="{{ asset('Dashboard/img/brand/favicon.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('WebSite/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('WebSite/css/auth.css') }}">
</head>
<body class="auth-register-page">
    <main class="container auth-container">
        <a class="auth-brand" href="{{ url('/') }}">
            <span class="auth-brand__icon">
                <img src="{{ asset('Dashboard/img/brand/favicon.png') }}" alt="">
            </span>
            <span>
                <strong>برنامج المستشفيات</strong>
                <small>رعايتك الصحية في مكان واحد</small>
            </span>
        </a>

        <div class="row no-gutters auth-card">
            <aside class="col-lg-5 auth-aside">
                <div class="auth-aside__content">
                    <span class="auth-aside__plus" aria-hidden="true">+</span>
                    <p class="auth-aside__eyebrow">أهلاً بك</p>
                    <h1>صحتك تستحق<br>رعاية أفضل</h1>
                    <p class="auth-aside__description">
                        أنشئ حسابك لتسهّل الوصول إلى خدماتنا ومتابعة رعايتك الصحية.
                    </p>
                    <div class="auth-aside__note">
                        <span aria-hidden="true">✓</span>
                        بياناتك وخدماتك الصحية في مكان واحد
                    </div>
                </div>
            </aside>

            <section class="col-lg-7 auth-form-panel" aria-labelledby="register-title">
                <div class="auth-form-heading">
                    <p class="auth-eyebrow">ابدأ الآن</p>
                    <h2 id="register-title">إنشاء حساب جديد</h2>
                    <p>أدخل بياناتك لإنشاء حسابك.</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">الاسم الكامل</label>
                        <input
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                            placeholder="اكتب اسمك الكامل"
                        >
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input
                            id="email"
                            class="form-control auth-input--ltr @error('email') is-invalid @enderror"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            placeholder="name@example.com"
                        >
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="password">كلمة المرور</label>
                            <input
                                id="password"
                                class="form-control auth-input--ltr @error('password') is-invalid @enderror"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            >
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="password_confirmation">تأكيد كلمة المرور</label>
                            <input
                                id="password_confirmation"
                                class="form-control auth-input--ltr"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block auth-submit">
                        إنشاء الحساب
                    </button>
                </form>

                <p class="auth-login-prompt">
                    لديك حساب بالفعل؟
                    <a href="{{ route('login') }}">سجّل الدخول</a>
                </p>
                <a class="auth-home-link" href="{{ url('/') }}">العودة إلى الرئيسية</a>
            </section>
        </div>
    </main>
</body>
</html>
