@component('mail::message')
# Welcome to Mizuho Art Academy

Hello **{{ $user->name }}**,  
Your account has been created.

**Email:** {{ $user->email }}  
**Temporary Password:** `{{ $passwordPlain }}`

> Please change your password after logging in.

@component('mail::button', ['url' => url('/login')])
Login Now
@endcomponent

Thanks,<br>
Mizuho Art Academy
@endcomponent
