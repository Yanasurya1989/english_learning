<!DOCTYPE html>
<html>
<head>
    <title>English Quiz</title>
</head>
<body>

<h2>English Vocabulary Quiz</h2>
<p>Type the answer in English!</p>

<form action="{{ route('quiz.submit') }}" method="POST">
    @csrf

    @foreach($questions as $number => $q)
        <div style="margin-bottom:20px;">
            <b>{{ $number }}. {{ $q['question'] }}</b><br>
            <input type="text" name="q{{ $number }}" style="width:300px;" required>
        </div>
    @endforeach

    <button type="submit">Submit</button>
</form>

</body>
</html>
