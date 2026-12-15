<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin CMS — Perumda Air Minum Tirta Kepri</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-inverse-surface text-light-on-surface font-body antialiased">
    <main class="relative min-h-screen w-full flex flex-col items-center justify-center p-6 overflow-hidden">

        <!-- Full-Bleed Background Image & Overlay -->
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrC-rGZThcK4fNKrw6NfKJp3RcuhHdANAF1ywxpEG8Xp3S2WtgfBj4_Gvn_I61wJ8stHkkCbPwhgOgf2_1ZpW9IWso4AtA0QWOCtzSp6SiGGayJwdiQRLzQufyaefZ_Icv1dQwd6QRf1x0x4PSGFeJmGyV0rkhXC7aDjrGb3W06zPyeTRsJfRlG7QD5gDgCRbkB09Wk-Ne7nkBbEHy9xqQZ3s5epA57ZcAcaQF-hGDU1J7fVQpcykBNcsi0" alt="Instalasi Pengolahan Air Minum Tirta Kepri" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-light-inverse-surface/75 backdrop-blur-[2px]" aria-hidden="true"></div>

        <!-- Centered Login Card -->
        <div class="relative z-10 w-full max-w-md flex flex-col gap-5">
            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 md:p-8 shadow-lg flex flex-col gap-6">

                <!-- Brand Logo & Header -->
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded p-2">
                        <img src="https://lh3.googleusercontent.com/aida/ALJJyrA1WB9tHiJ6z6Sqc7sSmQUNPM8hh5fSvcQmgBSkIJW_f6LLoIKHkcWrN8Mf-BxeHgd5uqT6cGYPQCIlKeK1NhnNsKaTqmU8ErsCdif6PA0L5jQOplKaID4AbBquRbTYylJDE3ACSLAtkTHz4VwOPXQYPuUOqGByh9yzY9kOrzwa7TNiNWe8l9LnkIse_l6TIdK18kG4-ykf3lDZlFtNFkZM3wOhsnjKxbn0jXLgIwOGN3wh9U6z1QNdfok" alt="Logo Perumda Air Minum Tirta Kepri" class="h-10 w-auto object-contain">
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-body text-label-sm text-light-primary uppercase tracking-wider">Panel Admin CMS</span>
                        <h1 class="font-headline text-headline-md text-light-on-surface">Masuk ke Control Panel</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant">Perumda Air Minum Tirta Kepri</p>
                    </div>
                </div>

                @if (session('status'))
                    <div role="status" class="rounded border border-light-outline-variant bg-light-secondary-container text-light-on-secondary-container p-3 flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md">{{ session('status') }}</p>
                    </div>
                @endif

                <!-- Login Form (Username & Password) -->
                <form id="admin-login-form" method="POST" action="{{ route('login.store', [], false) }}" class="flex flex-col gap-4" novalidate>
                    @csrf

                    <!-- Username -->
                    <div class="flex flex-col gap-1.5">
                        <label for="login-username" class="font-body text-label-lg text-light-on-surface">Username</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">person</span>
                            <input id="login-username" name="username" type="text" autocomplete="username" placeholder="Masukkan username" value="{{ old('username') }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none" required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="flex flex-col gap-1.5">
                        <label for="login-password" class="font-body text-label-lg text-light-on-surface">Password</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
                            <input id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-11 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none" required>
                            <button id="toggle-password-btn" type="button" aria-label="Tampilkan password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 rounded text-light-on-surface-variant hover:text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                                <span id="toggle-password-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Inline Validation Feedback -->
                    <div id="login-feedback" @if (! $errors->any()) hidden @endif role="alert" class="rounded border border-light-outline-variant bg-light-surface-container-low p-3 flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md text-light-error shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <p id="login-feedback-text" class="font-body text-body-md text-light-on-surface">{{ $errors->first() }}</p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full mt-2 inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary/90 focus:outline-none focus:ring-2 focus:ring-light-primary/40 transition-colors">
                        <span>Masuk ke Control Panel</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    </button>
                </form>

                <!-- Back to Public Site -->
                <div class="pt-4 border-t border-light-outline-variant flex items-center justify-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-body text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Situs Publik</span>
                    </a>
                </div>

            </section>

            <!-- Footer Copyright -->
            <p class="text-center font-body text-label-sm text-light-inverse-on-surface/80">&copy; 2026 Perumda Air Minum Tirta Kepri &bull; Provinsi Kepulauan Riau</p>
        </div>

    </main>
</body>
</html>
