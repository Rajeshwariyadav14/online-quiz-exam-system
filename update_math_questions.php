<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$test = Test::where('title', 'like', '%Aptitude%')->first();

if (!$test) {
    echo "Aptitude Test not found!\n";
    exit;
}

// Clear existing questions for Aptitude Test
$oldQs = Question::where('test_id', $test->id)->get();
foreach($oldQs as $oq) {
    QuestionsOption::where('question_id', $oq->id)->delete();
    $oq->delete();
}

$mathQuestions = [
    ['q' => 'What is 15% of 200?', 'opts' => ['30', '25', '40', '15'], 'ans' => 0],
    ['q' => 'If a train travels 60 km/h for 2 hours, how far does it travel?', 'opts' => ['120 km', '60 km', '100 km', '90 km'], 'ans' => 0],
    ['q' => 'Solve for x: 2x + 5 = 15', 'opts' => ['5', '10', '4', '6'], 'ans' => 0],
    ['q' => 'What is the square root of 144?', 'opts' => ['12', '14', '10', '16'], 'ans' => 0],
    ['q' => 'If 5 apples cost $10, how much do 8 apples cost?', 'opts' => ['$16', '$15', '$20', '$12'], 'ans' => 0],
    ['q' => 'What is the next number in the series: 2, 4, 8, 16, ?', 'opts' => ['32', '24', '30', '64'], 'ans' => 0],
    ['q' => 'What is 7 cubed (7^3)?', 'opts' => ['343', '49', '21', '243'], 'ans' => 0],
    ['q' => 'Calculate: 5 + 3 * 2', 'opts' => ['11', '16', '10', '13'], 'ans' => 0],
    ['q' => 'What is the LCM of 4 and 6?', 'opts' => ['12', '24', '10', '8'], 'ans' => 0],
    ['q' => 'What is the average of 10, 20, and 30?', 'opts' => ['20', '15', '25', '30'], 'ans' => 0],
];

// Seed the 10 real ones
$count = 1;
foreach ($mathQuestions as $rq) {
    $q = Question::create([
        'test_id' => $test->id,
        'question' => $rq['q'],
        'score' => 1,
        'explanation' => 'Mathematical calculation based on standard formulas.'
    ]);
    
    // Shuffle options while keeping track of correct answer
    $opts = $rq['opts'];
    $correctText = $opts[$rq['ans']];
    shuffle($opts);
    
    foreach ($opts as $optText) {
        QuestionsOption::create([
            'question_id' => $q->id,
            'option' => $optText,
            'correct' => ($optText === $correctText) ? 1 : 0
        ]);
    }
    $count++;
}

// Generate the remaining 30 dynamically
for ($i = $count; $i <= 40; $i++) {
    $a = rand(10, 50);
    $b = rand(5, 20);
    $op = rand(1, 3);
    
    if ($op == 1) {
        $qText = "What is $a + $b?";
        $ans = $a + $b;
    } else if ($op == 2) {
        $qText = "What is $a - $b?";
        $ans = $a - $b;
    } else {
        $qText = "What is $a * $b?";
        $ans = $a * $b;
    }
    
    $q = Question::create([
        'test_id' => $test->id,
        'question' => $qText,
        'score' => 1,
        'explanation' => "Basic arithmetic calculation."
    ]);
    
    $options = [
        (string)$ans,
        (string)($ans + rand(1, 10)),
        (string)($ans - rand(1, 10)),
        (string)($ans + rand(11, 20))
    ];
    
    $correctText = $options[0];
    shuffle($options);
    
    foreach ($options as $optText) {
        QuestionsOption::create([
            'question_id' => $q->id,
            'option' => $optText,
            'correct' => ($optText === $correctText) ? 1 : 0
        ]);
    }
}

echo "Aptitude Math Questions Seeded Successfully!\n";
