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

        <h6>Question {{ $number }} / {{ $total }}</h6>

        <div class="progress mb-4">
            <div class="progress-bar bg-info" style="width: {{ $progress }}%"></div>
        </div>

        {{-- GAMBAR --}}
        {{-- <img src="{{ asset('images/quiz/' . $data['image']) }}" style="max-width:220px" class="mb-4"> --}}
        <div class="image-box mb-4">
            <img src="{{ asset('images/quiz/' . $data['image']) }}" class="quiz-image">
        </div>

        {{-- <h3>{{ $data['question'] }}</h3> --}}
        <h3 class="text-center fw-bold">{{ $data['question'] }}</h3>
        <button onclick="speakQuestion('{{ $data['question'] }}')" class="btn btn-outline-primary mt-2">
            🔊 Listen Again
        </button>

        <br>

        @if (session('feedback'))
            @if (session('correct'))
                <div class="alert alert-success mt-3">
                    🎉 Correct!
                </div>

                <script>
                    playCorrect();
                </script>
            @else
                <div class="alert alert-danger mt-3">
                    ❌ Correct answer: <b>{{ session('right_answer') }}</b>
                </div>

                <script>
                    playWrong();
                </script>
            @endif

            @if (session('feedback'))
                {{-- <a href="{{ route('quiz.level1.show', $number + 1) }}" class="btn btn-primary btn-lg w-100 mt-3">
                    Next ➜
                </a> --}}
                {{-- <a href="{{ route('quiz.level1.show', session('next')) }}" class="btn btn-primary btn-lg w-100 mt-3">
                    Next ➜
                </a> --}}
                @if (session('next') <= $total)
                    <a href="{{ route('quiz.level1.show', session('next')) }}" class="btn btn-primary btn-lg w-100 mt-3">
                        Next ➜
                    </a>
                @endif
            @endif
        @else
            <form method="POST" action="{{ route('quiz.level1.answer', $number) }}">
                @csrf
                <input type="text" name="answer" class="form-control form-control-lg text-center mb-3" required>
                <button class="btn btn-success btn-lg w-100">Check</button>
            </form>
        @endif

    </div>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Developed by
        <a href="https://www.facebook.com/hansa.hito" target="_blank" rel="noopener">
            Yana Surya
        </a>
    </footer>

    <script>
        function speakQuestion(text) {
            const speech = new SpeechSynthesisUtterance();
            speech.text = text;
            speech.lang = 'en-US';
            speech.rate = 0.85; // lebih pelan untuk anak
            speech.pitch = 1.2; // suara lebih ramah anak
            window.speechSynthesis.speak(speech);
        }

        // otomatis dibacakan saat halaman dibuka
        window.onload = function() {
            @if (!session('feedback'))
                speakQuestion(@json($data['question']));
            @endif
        }
    </script>


@endsection
