<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
    private $level1 = [

        1 => ['image' => 'apple.jfif', 'question' => 'What is this?', 'answer' => ['apple']],
        2 => ['image' => 'cat.jfif', 'question' => 'What is this?', 'answer' => ['cat']],
        3 => ['image' => 'chair.jfif', 'question' => 'What is this?', 'answer' => ['chair']],
        4 => ['image' => 'boy.jfif', 'question' => 'Who is this?', 'answer' => ['boy']],
        5 => ['image' => 'girl.png', 'question' => 'Who is this?', 'answer' => ['girl']],
        6 => ['image' => 'teacher.jfif', 'question' => 'Who is this?', 'answer' => ['teacher']],
        7 => ['image' => 'eating.png', 'question' => 'What is he doing?', 'answer' => ['eating', 'eat']],
        8 => ['image' => 'running.png', 'question' => 'What is he doing?', 'answer' => ['running', 'run']],
        9 => ['image' => 'sleeping.jfif', 'question' => 'What is he doing?', 'answer' => ['sleeping', 'sleep']],
        10 => ['image' => 'drinking.jfif', 'question' => 'What is he doing?', 'answer' => ['drinking', 'drink']],
    ];

    private $questions = [
        1 => ['q' => 'What do you do in the bathroom?', 'a' => ['bath', 'take a bath']],
        2 => ['q' => 'You are hungry. What do you do?', 'a' => ['eat']],
        3 => ['q' => 'You are thirsty. What do you do?', 'a' => ['drink']],
        4 => ['q' => 'What do you do with a book?', 'a' => ['read']],
        5 => ['q' => 'What do you do with a pencil?', 'a' => ['write']],
        6 => ['q' => 'Before sleep at night, what do you do?', 'a' => ['pray']],
        7 => ['q' => 'What do you use to drink water?', 'a' => ['glass']],
        8 => ['q' => 'Where do you sleep?', 'a' => ['bed']],
        9 => ['q' => 'What do you wear on your feet?', 'a' => ['shoes']],
        10 => ['q' => 'What do you bring to school?', 'a' => ['bag']],
    ];

    public function level1Start(Request $request)
    {
        $request->session()->forget('level1_answers');
        return redirect()->route('quiz.level1.show', 1);
    }

    public function level1Show($number)
    {
        $total = count($this->level1);

        if ($number > $total) {
            return redirect()->route('quiz.level1.result');
        }

        $progress = ($number - 1) / $total * 100;

        return view('quiz.level1_question', [
            'number' => $number,
            'data' => $this->level1[$number],
            'total' => $total,
            'progress' => $progress
        ]);
    }


    public function level1Answer(Request $request, $number)
    {
        $total = count($this->level1);

        // simpan jawaban
        $userAnswer = strtolower(trim($request->answer));
        $correctAnswers = $this->level1[$number]['answer'];
        $isCorrect = in_array($userAnswer, $correctAnswers);

        $answers = session()->get('level1_answers', []);
        $answers[$number] = $userAnswer;
        session()->put('level1_answers', $answers);

        // 🔥 kalau soal terakhir → LANGSUNG RESULT (tanpa feedback page)
        if ($number == $total) {
            return redirect()->route('quiz.level1.result');
        }

        // selain itu baru tampil feedback
        return redirect()
            ->route('quiz.level1.show', $number)
            ->with([
                'feedback' => true,
                'correct' => $isCorrect,
                'next' => $number + 1,
                'right_answer' => implode(' / ', $correctAnswers)
            ]);
    }


    public function level1Result()
    {
        $answers = session()->get('level1_answers', []);
        $score = 0;
        $total = count($this->level1);

        foreach ($this->level1 as $n => $q) {
            if (isset($answers[$n]) && in_array($answers[$n], $q['answer'])) {
                $score++;
            }
        }

        return view('quiz.level1_result', compact('score', 'total'));
    }



    public function start(Request $request)
    {
        $request->session()->forget('answers');
        return redirect()->route('quiz.show', 1);
    }

    public function show($number)
    {
        if (!isset($this->questions[$number])) {
            return redirect()->route('quiz.result');
        }

        $total = count($this->questions);
        $progress = ($number - 1) / $total * 100;

        return view('quiz.question', [
            'number' => $number,
            'question' => $this->questions[$number]['q'],
            'progress' => $progress,
            'total' => $total
        ]);
    }

    public function answer(Request $request, $number)
    {
        $total = count($this->questions);

        $userAnswer = strtolower(trim($request->answer));

        $correctAnswers = $this->questions[$number]['a'];
        $isCorrect = in_array($userAnswer, $correctAnswers);

        // simpan jawaban
        $answers = session()->get('answers', []);
        $answers[$number] = $userAnswer;
        session()->put('answers', $answers);

        // 🚀 kalau soal terakhir → langsung ke result LEVEL 2
        if ($number >= $total) {
            return redirect()->route('quiz.result');
        }

        // selain itu → lanjut ke soal berikutnya
        return redirect()
            ->route('quiz.show', $number + 1)
            ->with([
                'feedback' => true,
                'correct' => $isCorrect,
                'right_answer' => implode(' / ', $correctAnswers),
                'user_answer' => $userAnswer,
                'next' => $number + 1
            ]);
    }

    public function result()
    {
        $answers = session()->get('answers', []);
        $score = 0;
        $total = count($this->questions);
        $detail = [];

        foreach ($this->questions as $n => $q) {

            $user = $answers[$n] ?? '';
            $corrects = $q['a'];

            $isCorrect = in_array($user, $corrects);

            if ($isCorrect) $score++;

            $detail[] = [
                'question' => $q['q'],
                'user' => $user,
                'correct' => implode(', ', $corrects),
                'status' => $isCorrect
            ];
        }

        return view('quiz.result', compact('score', 'total', 'detail'));
    }
}
