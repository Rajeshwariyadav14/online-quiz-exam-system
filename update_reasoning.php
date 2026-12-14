<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$test = Test::where('title', 'like', '%Reasoning%')->first();

if (!$test) {
    echo "Reasoning Test not found!\n";
    exit;
}

// Clear existing questions for Reasoning Test
$oldQs = Question::where('test_id', $test->id)->get();
foreach($oldQs as $oq) {
    QuestionsOption::where('question_id', $oq->id)->delete();
    $oq->delete();
}

// Real reasoning questions commonly asked in govt exams
$reasoningQuestions = [
    // Coding-Decoding
    ['q' => 'In a certain code language, "COMPUTER" is written as "RFUVQNPC". How will "MEDICINE" be written in that code language?', 'opts' => ['EOJDJEFM', 'EOJDEJFM', 'MFEJDJOE', 'MFEDJJOE'], 'ans' => 0, 'exp' => 'The letters of the word are written in reverse order and each letter, except the first and the last one, is moved one step forward.'],
    ['q' => 'If ROAD is coded as URDG, then how will SWAN be coded?', 'opts' => ['VZDQ', 'UXDQ', 'VXDQ', 'VXCQ'], 'ans' => 0, 'exp' => 'Each letter is moved three steps forward (R+3=U, O+3=R, etc.).'],
    
    // Blood Relations
    ['q' => 'Pointing to a photograph of a boy, Suresh said, "He is the son of the only son of my mother." How is Suresh related to that boy?', 'opts' => ['Brother', 'Uncle', 'Cousin', 'Father'], 'ans' => 3, 'exp' => 'The only son of Suresh\'s mother is Suresh himself. So, the boy is Suresh\'s son.'],
    ['q' => 'A is the brother of B. B is the brother of C. D is the father of A. Based on these three statements, which of the following statements cannot be definitely true?', 'opts' => ['A is the brother of C', 'C is the brother of A', 'B is the brother of A', 'A, B and C are D\'s children'], 'ans' => 1, 'exp' => 'C\'s gender is not known, so we cannot definitely say C is the brother.'],
    
    // Directions
    ['q' => 'A man walks 5 km toward south and then turns to the right. After walking 3 km he turns to the left and walks 5 km. Now in which direction is he from the starting place?', 'opts' => ['West', 'South', 'South-West', 'North-East'], 'ans' => 2, 'exp' => 'He moved South, then West, then South again. So he is in the South-West direction from the start.'],
    ['q' => 'Rasik walked 20 m towards north. Then he turned right and walks 30 m. Then he turns right and walks 35 m. Then he turns left and walks 15 m. Finally he turns left and walks 15 m. In which direction and how many metres is he from the starting position?', 'opts' => ['15 m West', '30 m East', '30 m West', '45 m East'], 'ans' => 3, 'exp' => 'Horizontal distance = 30 + 15 = 45m East. Vertical distance = 20 - 35 + 15 = 0. Total = 45m East.'],
    
    // Number/Alphabet Series
    ['q' => 'Look at this series: 2, 1, (1/2), (1/4), ... What number should come next?', 'opts' => ['(1/3)', '(1/8)', '(2/8)', '(1/16)'], 'ans' => 1, 'exp' => 'This is a simple division series; each number is one-half of the previous number.'],
    ['q' => 'Look at this series: 7, 10, 8, 11, 9, 12, ... What number should come next?', 'opts' => ['7', '10', '12', '13'], 'ans' => 1, 'exp' => 'This is a simple alternating addition and subtraction series. (+3, -2, +3, -2, etc.)'],
    ['q' => 'SCD, TEF, UGH, ____, WKL', 'opts' => ['CMN', 'UJI', 'VIJ', 'IJT'], 'ans' => 2, 'exp' => 'First letters follow alphabetic order S,T,U,V,W. The second and third letters are consecutive pairs CD, EF, GH, IJ, KL.'],
    ['q' => 'OTE, PUF, QVG, RWH, ...', 'opts' => ['SYJ', 'TZI', 'SXI', 'SXI'], 'ans' => 2, 'exp' => 'Each letter moves 1 step forward in the alphabet.'],
    
    // Analogies
    ['q' => 'Oasis : Sand :: Island : ?', 'opts' => ['River', 'Sea', 'Water', 'Waves'], 'ans' => 2, 'exp' => 'Oasis is a water body surrounded by sand. Island is land surrounded by water.'],
    ['q' => 'Pelt : Dog :: ? : Sheep', 'opts' => ['Fleece', 'Wool', 'Flock', 'Hair'], 'ans' => 0, 'exp' => 'Pelt is the skin/fur of a dog. Fleece is the woolly covering of a sheep.'],
    ['q' => 'Clock : Time :: Thermometer : ?', 'opts' => ['Heat', 'Radiation', 'Energy', 'Temperature'], 'ans' => 3, 'exp' => 'A clock measures time. A thermometer measures temperature.'],
    
    // Syllogism
    ['q' => 'Statements: All mangoes are golden in colour. No golden-coloured things are cheap. Conclusion: Mangoes are cheap.', 'opts' => ['True', 'False', 'Probably True', 'Probably False'], 'ans' => 1, 'exp' => 'Since all mangoes are golden, and NO golden things are cheap, mangoes cannot be cheap. The conclusion is False.'],
    ['q' => 'Statements: Some actors are singers. All the singers are dancers. Conclusion: Some actors are dancers.', 'opts' => ['True', 'False', 'Cannot be determined', 'None of these'], 'ans' => 0, 'exp' => 'Since some actors are singers and all singers are dancers, those actors who are singers must be dancers. Conclusion is True.']
];

$count = 1;

// Insert the 15 hardcoded govt exam reasoning questions
foreach ($reasoningQuestions as $rq) {
    $q = Question::create([
        'test_id' => $test->id,
        'question' => $rq['q'],
        'score' => 1,
        'explanation' => $rq['exp']
    ]);
    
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

// Generate the remaining 25 dynamically (Number Series puzzles)
for ($i = $count; $i <= 40; $i++) {
    $start = rand(2, 20);
    $diff = rand(2, 6);
    $type = rand(1, 3);
    
    if ($type == 1) {
        // Arithmetic series
        $series = [$start, $start + $diff, $start + $diff*2, $start + $diff*3];
        $ans = $start + $diff*4;
        $qText = "Find the missing number in the series: " . implode(", ", $series) . ", ?";
        $exp = "The series increases by a constant difference of $diff.";
    } else if ($type == 2) {
        // Geometric series
        $series = [$start, $start * $diff, $start * $diff*2, $start * $diff*3];
        $ans = $start * $diff*4;
        $qText = "What number should come next in this series: " . implode(", ", $series) . ", ?";
        $exp = "Each number is multiplied by $diff.";
    } else {
        // Alternating series
        $series = [$start, $start + $diff, $start - 1, $start + $diff - 1];
        $ans = $start - 2;
        $qText = "Look at this series: " . implode(", ", $series) . ", ... What number should come next?";
        $exp = "This is an alternating addition and subtraction series (+{$diff}, -".($diff+1).").";
    }
    
    $q = Question::create([
        'test_id' => $test->id,
        'question' => $qText,
        'score' => 1,
        'explanation' => $exp
    ]);
    
    $options = [
        (string)$ans,
        (string)($ans + rand(1, 5)),
        (string)($ans - rand(1, 5)),
        (string)($ans + rand(6, 10))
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

echo "Reasoning Questions Seeded Successfully!\n";
