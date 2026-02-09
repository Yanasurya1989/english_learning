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

        <h1>⭐ Score: {{ $score }} / {{ $total }}</h1>

        <a href="{{ route('quiz.level1.start') }}" class="btn btn-warning btn-lg mt-4">
            Play Again
        </a>

        <a href="/quiz/start" class="btn btn-primary btn-lg mt-2">
            Go to Level 2
        </a>

    </div>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Developed by
        <a href="https://www.facebook.com/hansa.hito" target="_blank" rel="noopener">
            Yana Surya
        </a>
    </footer>
@endsection
