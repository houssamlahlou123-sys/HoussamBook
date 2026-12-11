@extends('layouts.masterAuth')
@section('image',asset('images/bg-vrf.png'))
@section('title', 'verify-email')
@section('page-context','Just one quick step to keep your account secure and connect with friends on HoussamBook.')



@section('contentAuth')
    <div class="login-box verfy">
        <div class="step">
            <span>Step @if ( session()->has('stepPsw')){{ session('stepPsw')}}@else 2 of 2 @endif • Account Security</span>
        </div>
        <div class="iconSec">
            <i class="bi bi-shield-lock"></i>
        </div>
        <h1>Verify your email</h1>
        <p class="p-dt">We've sent a 6-digit verification code to your email at {{ $email }} .</p>
        <form action="{{ route('email.verifyRegister') }}" method="POST" class="form-verfy">
            @csrf
            <div class="inps">
                <input type="number" inputmode="numeric" maxlength="1" name="otp[]" class="otp-input" id="" autofocus>
                <input type="number" inputmode="numeric" maxlength="1" name="otp[]" class="otp-input" id="">
                <input type="number" inputmode="numeric" maxlength="1" name="otp[]" class="otp-input" id="">
                <input type="number" inputmode="numeric" maxlength="1" name="otp[]" class="otp-input" id="">
                <input type="number" inputmode="numeric" maxlength="1" name="otp[]" class="otp-input" id="">
                <input type="number" inputmode="numeric" maxlength="1" name="otp[]" class="otp-input" id="">
            </div>
            @if ($errors->any())
                @foreach ($errors->all() as $mesg)
                    <small style="color: red;">{{ $mesg }}</small>
                @endforeach
            @endif
            <input type="hidden" name="otp" id="otp-hidden">
            <input type="hidden" name="email" id="hidden-email" value="{{ $email }}">
            <div class="resend">
                <small>the code will expire in <strong>{{ \Carbon\Carbon::parse($expiresAt)->format('H:i') }}</strong></small>
            
            </div>
            <input type="submit" value="Verify & Continue">
        </form>
        <form action="{{ route('email.resend') }}" method="POST">
            @csrf
            <p>Didn't reseve the code ? <button class="resendButn" type="submit">Resend code</button></p>
        </form>
        <div class="backHelp">
            <div class="back">
                <p><a href="{{ route('signupForm') }}"><i class="bi bi-arrow-left-short"></i> Back to </a> sign up page</p>
            </div>
            <p>need help? Contact support"<small>houssam</small>"</p>
        </div>
        @session('success')
            <small style="color: greenyellow;">{{session('success')}}</small>
        @endsession

        <div class="foot">
            © 2026 HoussamBook. All rights reserved.
        </div>

    </div>
    <script>
    const form = document.querySelector('.form-verfy');
    const inputs = document.querySelectorAll('.otp-input');
    const otpHidden = document.getElementById('otp-hidden');
    let isSubmitting = false;

    function updateHiddenOtp() {
        otpHidden.value = Array.from(inputs).map(inp => inp.value).join('');

        if (code.length === inputs.length && !isSubmitting) {
            isSubmitting = true;
            form.submit();
        }
    }

    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            input.value = input.value.replace(/[^0-9]/g, '').slice(0, 1);

            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }

            updateHiddenOtp();
        });

        // 2. الرجوع للخانة السابقة عند الضغط على Backspace
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });

        // 3. دعم النسخ واللصق (Ctrl+V) للكود كامل من Gmail
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text')
                .replace(/[^0-9]/g, '')
                .slice(0, inputs.length);

            pasted.split('').forEach((digit, i) => {
                if (inputs[i]) inputs[i].value = digit;
            });

            const nextFocus = Math.min(pasted.length, inputs.length - 1);
            inputs[nextFocus].focus();

            updateHiddenOtp();
        });
    });
</script>
@endsection