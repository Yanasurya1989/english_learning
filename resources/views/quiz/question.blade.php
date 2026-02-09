@extends('layouts.app')

@section('content')

    <style>
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #f8fafc;
            border-top: 1px solid #e5e7eb;
            padding: 10px 0;
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
            z-index: 999;
        }

        footer a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 600;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="card card-quiz p-4">

        <h6 class="mb-2">Question {{ $number }} / {{ $total }}</h6>

        <div class="progress mb-4" style="height:18px;">
            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                style="width: {{ $progress }}%"></div>
        </div>

        <h3 class="mb-3 text-center">{{ $question }}</h3>
        <p class="text-center text-muted">Type the answer in English</p>

        {{-- FEEDBACK --}}
        @if (session('feedback'))
            @if (session('correct'))
                <div class="alert alert-success text-center">
                    <h4>🎉 Correct!</h4>
                    <p>Good job!</p>
                </div>
            @else
                <div class="alert alert-danger text-center">
                    <h4>❌ Not quite</h4>
                    <p>Your answer: <b>{{ session('user_answer') }}</b></p>
                    <p>Correct answer: <b>{{ session('right_answer') }}</b></p>
                </div>
            @endif

            <div class="text-center mt-3">
                <a href="{{ route('quiz.show', session('next')) }}" class="btn btn-primary btn-lg w-100">
                    Next Question ➜
                </a>
            </div>
        @else
            <form method="POST" action="{{ route('quiz.answer', $number) }}">
                @csrf

                <input type="text" name="answer" class="form-control form-control-lg text-center mb-3"
                    placeholder="Type here..." required autofocus>

                <button class="btn btn-success btn-lg w-100">
                    Check Answer
                </button>
            </form>
        @endif

    </div>

    <footer>
        © {{ date('Y') }} Developed by
        <a href="https://www.facebook.com/hansa.hito" target="_blank" rel="noopener">
            Yana Surya
        </a>
    </footer>

@endsection
