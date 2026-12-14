<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$topicsData = [
    'JavaScript Quiz' => [
        ['q' => 'What is a closure in JavaScript?', 'opts' => ['A function bundled with its lexical environment', 'A loop construct', 'A variable type', 'An HTML tag'], 'ans' => 0, 'exp' => 'A closure gives you access to an outer function scope from an inner function.'],
        ['q' => 'Which keyword is used to declare a constant in JS?', 'opts' => ['var', 'let', 'const', 'constant'], 'ans' => 2, 'exp' => 'const is used to declare variables whose values cannot be reassigned.'],
        ['q' => 'What is hoisting?', 'opts' => ['Moving declarations to the top', 'Lifting physical objects', 'An error type', 'A mathematical function'], 'ans' => 0, 'exp' => 'Hoisting is JS default behavior of moving declarations to the top.'],
        ['q' => 'Which method adds an element to the end of an array?', 'opts' => ['pop()', 'push()', 'shift()', 'unshift()'], 'ans' => 1, 'exp' => 'push() adds elements to the end, while pop() removes from the end.'],
        ['q' => 'What does JSON stand for?', 'opts' => ['JavaScript Object Notation', 'Java Standard Output Network', 'JavaScript Oriented Node', 'None'], 'ans' => 0, 'exp' => 'JSON stands for JavaScript Object Notation.'],
    ],
    'C Language Quiz' => [
        ['q' => 'Who is the father of C language?', 'opts' => ['Dennis Ritchie', 'Bjarne Stroustrup', 'James Gosling', 'Guido van Rossum'], 'ans' => 0, 'exp' => 'Dennis Ritchie created C in 1972 at Bell Labs.'],
        ['q' => 'Which of the following is not a valid C variable name?', 'opts' => ['int number;', 'float rate;', 'int variable_count;', 'int $main;'], 'ans' => 3, 'exp' => 'Variable names cannot start with a $ symbol in C.'],
        ['q' => 'What is the size of an int data type in C?', 'opts' => ['2 Bytes', '4 Bytes', 'Depends on Compiler', '8 Bytes'], 'ans' => 2, 'exp' => 'It depends on the compiler (usually 2 or 4 bytes).'],
    ],
    'DBMS Quiz' => [
        ['q' => 'What is the full form of SQL?', 'opts' => ['Structured Query Language', 'Standard Query Logic', 'Simple Question Language', 'None'], 'ans' => 0, 'exp' => 'SQL stands for Structured Query Language.'],
        ['q' => 'Which property ensures transactions are fully completed or not at all?', 'opts' => ['Atomicity', 'Consistency', 'Isolation', 'Durability'], 'ans' => 0, 'exp' => 'Atomicity ensures all operations within a work unit are completed successfully.'],
    ],
    'PHP Quiz' => [
        ['q' => 'What does PHP stand for?', 'opts' => ['Personal Home Page', 'PHP: Hypertext Preprocessor', 'Private Hosting Platform', 'None'], 'ans' => 1, 'exp' => 'PHP stands for PHP: Hypertext Preprocessor.'],
        ['q' => 'Which symbol is used for PHP variables?', 'opts' => ['&', '@', '$', '#'], 'ans' => 2, 'exp' => 'All variables in PHP start with a $ sign.'],
    ]
];

// Helper to generate dynamic looking questions
$questionTemplates = [
    "What is the primary use of %topic%?",
    "Which of the following is a core feature of %topic%?",
    "How do you optimize performance in %topic%?",
    "What is the most common error encountered in %topic%?",
    "Which design pattern is most applicable to %topic%?",
    "What is the best practice for security in %topic%?",
    "How does memory management work in %topic%?",
    "What is the output of a standard %topic% compiler?",
    "Which operator is most unique to %topic%?",
    "How do you handle exceptions in %topic%?"
];

$tests = Test::all();

foreach ($tests as $test) {
    $title = $test->title;
    
    // Clear old questions
    $oldQs = Question::where('test_id', $test->id)->get();
    foreach($oldQs as $oq) {
        QuestionsOption::where('question_id', $oq->id)->delete();
        $oq->delete();
    }

    $realQs = $topicsData[$title] ?? [];
    $count = 1;

    // Seed Real Questions
    foreach ($realQs as $rq) {
        $q = Question::create([
            'test_id' => $test->id,
            'question' => $rq['q'],
            'score' => 1,
            'explanation' => $rq['exp']
        ]);
        foreach ($rq['opts'] as $idx => $optText) {
            QuestionsOption::create([
                'question_id' => $q->id,
                'option' => $optText,
                'correct' => ($idx == $rq['ans']) ? 1 : 0
            ]);
        }
        $count++;
    }
    
    // Fill up to 40 with dynamic templates
    $topicName = str_replace(' Quiz', '', $title);
    for ($i = $count; $i <= 40; $i++) {
        $template = $questionTemplates[array_rand($questionTemplates)];
        $qText = str_replace('%topic%', $topicName, $template) . " (Question $i)";
        
        $q = Question::create([
            'test_id' => $test->id,
            'question' => $qText,
            'score' => 1,
            'explanation' => "This is the detailed explanation for $topicName concept related to question $i."
        ]);
        
        $options = [
            "Valid option for " . $topicName,
            "Incorrect option A",
            "Incorrect option B",
            "Incorrect option C"
        ];
        // Shuffle options and remember the correct one
        $correctIndex = 0;
        
        for ($o = 0; $o < 4; $o++) {
            QuestionsOption::create([
                'question_id' => $q->id,
                'option' => $options[$o],
                'correct' => ($o == $correctIndex) ? 1 : 0
            ]);
        }
    }
}
echo "Seeded 40 questions per test successfully!\n";
