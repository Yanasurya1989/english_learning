<!DOCTYPE html>
<html>

<head>
    <title>English Quiz</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #c9e7ff, #fdfbff);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-quiz {
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            max-width: 600px;
            margin: auto;
        }

        h3 {
            font-weight: 700;
        }

        input.form-control {
            border-radius: 15px;
            padding: 18px;
            font-size: 22px;
        }

        .btn {
            border-radius: 15px;
            padding: 14px;
            font-size: 20px;
            font-weight: 600;
        }

        /* Mobile optimization */
        @media (max-width:576px) {
            h3 {
                font-size: 22px;
            }

            .card-quiz {
                padding: 20px;
            }

            input.form-control {
                font-size: 18px;
                padding: 14px;
            }
        }

        /* IMAGE QUIZ LEVEL 1 */
        .image-box {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .quiz-image {
            max-width: 260px;
            width: 100%;
            height: auto;
            object-fit: contain;
            background: white;
            padding: 15px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: transform .2s;
        }

        /* efek hover (anak biasanya suka ini) */
        .quiz-image:hover {
            transform: scale(1.05);
        }

        /* HP */
        @media (max-width:576px) {
            .quiz-image {
                max-width: 200px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="container py-4">
        @yield('content')
    </div>


    <!-- SOUND EFFECT -->
    <audio id="sound-correct" src="{{ asset('sounds/correct.mp3') }}"></audio>
    <audio id="sound-wrong" src="{{ asset('sounds/wrong.mp3') }}"></audio>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const correct = "{{ session('correct') }}";
            const feedback = "{{ session('feedback') }}";

            if (feedback) {
                if (correct == 1) {
                    const audio = document.getElementById("sound-correct");
                    if (audio) {
                        audio.currentTime = 0;
                        audio.play().catch(() => {});
                    }
                } else {
                    const audio = document.getElementById("sound-wrong");
                    if (audio) {
                        audio.currentTime = 0;
                        audio.play().catch(() => {});
                    }
                }
            }

        });
    </script>


</body>

</html>
