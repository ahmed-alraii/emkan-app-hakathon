<div class="body-wrapper">
    <div class="main-wrapper">
        <div class="page-wrapper full-page-wrapper d-flex align-items-center justify-content-center">

            <main class="auth-page">
                <div class="mdc-layout-grid">
                    <div class="mdc-layout-grid__inner">
                        <div
                                class="stretch-card mdc-layout-grid__cell--span-4-desktop mdc-layout-grid__cell--span-1-tablet"></div>
                        <div
                                class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-4-desktop mdc-layout-grid__cell--span-6-tablet">


                            <div class="mdc-card ">

                                <h2 class="text-center mb-3 font-weight-medium" style="color: #16c4a6;">{{__('Register')}}</h2>

                                <form wire:submit.prevent="register">
                                    @csrf
                                    <div class="mdc-layout-grid ">
                                        <div class="mdc-layout-grid__inner">
                                            <!-- Name Field -->
                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="mdc-text-field w-100">
                                                    <input class="mdc-text-field__input" name="name" wire:model="name"
                                                           id="name-input">
                                                    <div class="mdc-line-ripple"></div>
                                                    <label for="name-input" class="mdc-floating-label">{{__('Full Name')}}</label>
                                                </div>
                                            </div>

                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="text-danger">
                                                    @error('name')  {{$message}}   @enderror
                                                </div>
                                            </div>

                                            <!-- Email Field -->
                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="mdc-text-field w-100">
                                                    <input class="mdc-text-field__input" type="email" name="email" wire:model="email"
                                                           id="email-input">
                                                    <div class="mdc-line-ripple"></div>
                                                    <label for="email-input" class="mdc-floating-label">{{__('Email')}}</label>
                                                </div>
                                            </div>

                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="text-danger">
                                                    @error('email')  {{$message}}   @enderror
                                                </div>
                                            </div>

                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="text-danger">
                                                    @error('phone')  {{$message}}   @enderror
                                                </div>
                                            </div>

                                            <!-- Password Field -->
                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="mdc-text-field w-100">
                                                    <input class="mdc-text-field__input" type="password" name="password"
                                                         wire:model="password"  id="password-input">
                                                    <div class="mdc-line-ripple"></div>
                                                    <label for="password-input" class="mdc-floating-label">{{__('Password')}}</label>
                                                </div>
                                            </div>

                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="text-danger">
                                                    @error('password')  {{$message}}   @enderror
                                                </div>
                                            </div>

                                            <!-- Password Confirmation Field -->
                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="mdc-text-field w-100">
                                                    <input class="mdc-text-field__input" type="password" name="password_confirmation"
                                                         wire:model="password_confirmation"  id="password-confirmation-input">
                                                    <div class="mdc-line-ripple"></div>
                                                    <label for="password-confirmation-input" class="mdc-floating-label">{{__('Confirm Password')}}</label>
                                                </div>
                                            </div>

                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <div class="text-danger">
                                                    @error('password_confirmation')  {{$message}}   @enderror
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12">
                                                <button type="submit" class="mdc-button mdc-button--raised w-100" style="background-color: #16c4a6; border-color: #16c4a6; color: #fff;">
                                                    {{__('Register')}}
                                                </button>
                                            </div>

                                            <!-- Login Link -->
                                            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12 text-center">
                                                <div class="text-center mt-3">
                                                    <p class="mb-0 h4">{{__('Already have an account?')}}
                                                        <a href="{{ route('login', app()->getLocale()) }}" class="h4" style="color: #16c4a6 !important;">{{__('Login here')}}</a>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
