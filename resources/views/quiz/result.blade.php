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
    <div class="card card-quiz p-4 text-center">

        <h2>Your Score</h2>
        <h1 class="display-3 text-success">{{ $score }} / {{ $total }}</h1>

        @if ($score == $total)
            <h3>🎉 Excellent!</h3>
        @elseif($score >= 7)
            <h3>👍 Very Good!</h3>
        @elseif($score >= 5)
            <h3>😊 Good Job!</h3>
        @else
            <h3>💪 Keep Learning!</h3>
        @endif

        <a href="{{ route('quiz.start') }}" class="btn btn-warning btn-lg mt-4">
            Try Again
        </a>

    </div>

    <footer>
        © {{ date('Y') }} Developed by
        <a href="https://www.facebook.com/hansa.hito" target="_blank" rel="noopener">
            Yana Surya
        </a>
    </footer>
@endsection
