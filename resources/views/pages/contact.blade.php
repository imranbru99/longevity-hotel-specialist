@extends('layouts.app')
@section('title', 'Contact Chronovale')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (858) 555-4923, WhatsApp, or send a note — San Diego, CA crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (858) 555-4923</p>
                <p><strong>Email:</strong> hello@chronovale.example</p>
                <p><strong>Address:</strong> 4350 La Jolla Village Drive, Suite 880, San Diego, CA 92122</p>
                <p><strong>Hours:</strong> Mon-Fri 8am-6pm · Saturday longevity desks 10am-1pm · Stay-week support by chat</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
