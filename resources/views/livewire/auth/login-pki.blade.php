<div class="body-wrapper" style="background: #f7f7f7; min-height: 100vh; font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;">
    <div class="main-wrapper">
        <div class="page-wrapper full-page-wrapper d-flex align-items-center justify-content-center">
            <main class="auth-page">
                <div class="container" style="max-width: 1200px; margin: auto;">
                    <div class="row justify-content-center align-items-center" style="gap: 32px; display: flex; flex-wrap: wrap;">
                        <!-- National ID Card -->
                        <div class="mdc-card p-4" style="box-shadow: 0 4px 24px rgba(0,0,0,0.10); border-radius: 16px; background: #fff; min-width: 320px; max-width: 350px; flex: 1; margin: 16px;">
                            <div class="text-center mb-4">
                                <img  src="{{asset('assets/images/emkan-logo_gg.jpeg')}}" alt="logo" class="img-fluid mb-3" style="width: 100px; height: 50px;">
                            </div>
                            <h3 class="text-center mb-2 font-weight-bold" style="color: #13a38b; font-size: 1.3rem;">{{__('Login with National ID')}}</h3>
                            <div class="text-center mb-4" style="color: #666; font-size: 1rem;">{{__('Use your National ID card to securely login.')}}</div>
                            <form action="/login/national-id" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <div class="mdc-text-field w-100" style="background: #f7f7f7; border-radius: 8px;">
                                        <input class="mdc-text-field__input" name="national_id" id="national-id-input" style="background: transparent;">
                                        <div class="mdc-line-ripple"></div>
                                        <label for="national-id-input" class="mdc-floating-label" style="color: #13a38b;">{{__('National ID Number')}}</label>
                                    </div>
                                </div>
                                <button type="submit" class="mdc-button mdc-button--raised w-100" style="background-color: #13a38b !important; color: #fff; border-radius: 8px; font-weight: 600; font-size: 1.1rem; height: 48px;">
                                    {{__('Login')}}
                                </button>
                            </form>
                        </div>
                        <!-- Mobile ID Card -->
                        <div class="mdc-card p-4" style="box-shadow: 0 4px 24px rgba(0,0,0,0.10); border-radius: 16px; background: #fff; min-width: 320px; max-width: 350px; flex: 1; margin: 16px;">
                            <div class="text-center mb-4">
                                <img  src="{{asset('assets/images/emkan-logo_gg.jpeg')}}" alt="logo" class="img-fluid mb-3" style="width: 100px; height: 50px;">
                            </div>
                            <h3 class="text-center mb-2 font-weight-bold" style="color: #13a38b; font-size: 1.3rem;">{{__('Login with Mobile ID')}}</h3>
                            <div class="text-center mb-4" style="color: #666; font-size: 1rem;">{{__('Use your Mobile ID to securely login.')}}</div>
                            <form action="/login/mobile-id" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <div class="mdc-text-field w-100" style="background: #f7f7f7; border-radius: 8px;">
                                        <input class="mdc-text-field__input" name="mobile_id" id="mobile-id-input" style="background: transparent;">
                                        <div class="mdc-line-ripple"></div>
                                        <label for="mobile-id-input" class="mdc-floating-label" style="color: #13a38b;">{{__('Mobile ID Number')}}</label>
                                    </div>
                                </div>
                                <button type="submit" class="mdc-button mdc-button--raised w-100" style="background-color: #13a38b !important; color: #fff; border-radius: 8px; font-weight: 600; font-size: 1.1rem; height: 48px;">
                                    {{__('Login')}}
                                </button>
                            </form>
                        </div>
                        <!-- Username & Password Card -->
                        <div class="mdc-card p-4" style="box-shadow: 0 4px 24px rgba(0,0,0,0.10); border-radius: 16px; background: #fff; min-width: 320px; max-width: 350px; flex: 1; margin: 16px;">
                            <div class="text-center mb-4">
                                <img  src="{{asset('assets/images/emkan-logo_gg.jpeg')}}" alt="logo" class="img-fluid mb-3" style="width: 100px; height: 50px;">
                            </div>
                            <h3 class="text-center mb-2 font-weight-bold" style="color: #13a38b; font-size: 1.3rem;">{{__('Login with Username & Password')}}</h3>
                            <div class="text-center mb-4" style="color: #666; font-size: 1rem;">{{__('Use your username and password to login.')}}</div>
                            <form wire:submit.prevent="login">
                                @csrf
                                <div class="mb-3">
                                    <div class="mdc-text-field w-100" style="background: #f7f7f7; border-radius: 8px;">
                                        <input class="mdc-text-field__input" name="email" wire:model="email" id="text-field-hero-input" style="background: transparent;">
                                        <div class="mdc-line-ripple"></div>
                                        <label for="text-field-hero-input" class="mdc-floating-label" style="color: #13a38b;">{{__('Username')}}</label>
                                    </div>
                                    <div class="text-danger">@error('email')  {{$message}}   @enderror</div>
                                </div>
                                <div class="mb-3">
                                    <div class="mdc-text-field w-100" style="background: #f7f7f7; border-radius: 8px;">
                                        <input class="mdc-text-field__input" type="password" name="password" wire:model="password" id="password-input" style="background: transparent;">
                                        <div class="mdc-line-ripple"></div>
                                        <label for="password-input" class="mdc-floating-label" style="color: #13a38b;">{{__('Password')}}</label>
                                    </div>
                                    <div class="text-danger">@error('password')  {{$message}}   @enderror</div>
                                </div>
                                <button type="submit" class="mdc-button mdc-button--raised w-100" style="background-color: #13a38b !important; color: #fff; border-radius: 8px; font-weight: 600; font-size: 1.1rem; height: 48px;">
                                    {{__('Login')}}
                                </button>
                            </form>
                        </div>
                    </div>
                    <!-- Language Switcher -->
                    <div class="text-center mt-4 mb-2">
                        <a href="?lang=ar" style="color: #13a38b; font-weight: 500; margin-right: 10px;">العربية</a>
                        <a href="?lang=en" style="color: #13a38b; font-weight: 500;">English</a>
                    </div>
                    <div class="text-center mt-2" style="font-size: 13px; color: #888;">
                        &copy; {{ date('Y') }} {{__('National Digital Certification Platform')}}
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
