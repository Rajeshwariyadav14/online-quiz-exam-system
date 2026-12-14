@extends('layouts.master')
@section('content')
<div class="page-title text-center">💬 Submit Feedback</div>

<div class="panel" style="max-width: 600px;">
    <div class="panel-heading text-center" style="background: linear-gradient(90deg, #ec4899, #be185d) !important;">We value your opinion</div>
    <div class="panel-body">
        @if(session('success'))
            <div style="background: rgba(34, 197, 94, 0.2); border-left: 4px solid #22c55e; padding: 15px; margin-bottom: 20px; border-radius: 4px; color: #fff;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.2); border-left: 4px solid #ef4444; padding: 15px; margin-bottom: 20px; border-radius: 4px; color: #fff;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('feedback.store') }}">
            @csrf
            <div style="margin-bottom: 20px;">
                <label class="control-label">Subject</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required placeholder="What is this regarding?">
            </div>
            
            <div style="margin-bottom: 30px;">
                <label class="control-label">Message</label>
                <textarea name="message" class="form-control" rows="5" required placeholder="Type your feedback here...">{{ old('message') }}</textarea>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn-success" style="width: 100%; padding: 12px !important; font-size: 16px;">Send Feedback</button>
            </div>
        </form>
    </div>
</div>

<div style="text-align: center; padding-bottom: 40px;">
    <a href="{{ route('dashboard') }}" class="btn-default" style="display: inline-block;">Back to Dashboard</a>
</div>
@endsection
