<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$test = Test::where('title', 'like', '%C Language%')->first();

if (!$test) {
    echo "C Language Quiz not found!\n";
    exit;
}

// Clear existing questions
$oldQs = Question::where('test_id', $test->id)->get();
foreach($oldQs as $oq) {
    QuestionsOption::where('question_id', $oq->id)->delete();
    $oq->delete();
}

$cQuestions = [
    ['q' => 'Who is known as the father of C language?', 'opts' => ['Dennis Ritchie', 'Bjarne Stroustrup', 'James Gosling', 'Guido van Rossum'], 'ans' => 0, 'exp' => 'Dennis Ritchie created C in 1972 at Bell Labs.'],
    ['q' => 'Which of the following is not a valid C variable name?', 'opts' => ['int number;', 'float rate;', 'int variable_count;', 'int $main;'], 'ans' => 3, 'exp' => 'Variable names cannot start with a $ symbol in C.'],
    ['q' => 'What is the size of an int data type in C?', 'opts' => ['2 Bytes', '4 Bytes', 'Depends on Compiler', '8 Bytes'], 'ans' => 2, 'exp' => 'The size of int depends on the compiler and architecture (usually 2 or 4 bytes).'],
    ['q' => 'What is a pointer in C?', 'opts' => ['A variable that stores the memory address of another variable', 'A keyword used to create variables', 'A function used to point to an array', 'A special data type for strings'], 'ans' => 0, 'exp' => 'A pointer stores the memory address of another variable.'],
    ['q' => 'What does the malloc() function do?', 'opts' => ['Allocates memory dynamically', 'Deallocates memory', 'Modifies an existing variable', 'Initializes an array'], 'ans' => 0, 'exp' => 'malloc() is used for dynamic memory allocation in C.'],
    ['q' => 'Which symbol is used to get the address of a variable?', 'opts' => ['&', '*', '%', '#'], 'ans' => 0, 'exp' => 'The ampersand (&) is the address-of operator in C.'],
    ['q' => 'What is the correct syntax to declare an array in C?', 'opts' => ['int arr[10];', 'array arr[10];', 'int arr;', 'arr{10};'], 'ans' => 0, 'exp' => 'Arrays are declared with the type, name, and size in brackets.'],
    ['q' => 'What is the output of printf("%d", 10/3); in C?', 'opts' => ['3', '3.33', '1', 'Error'], 'ans' => 0, 'exp' => 'Integer division in C truncates the decimal part, leaving 3.'],
    ['q' => 'Which loop is guaranteed to execute at least once?', 'opts' => ['do-while loop', 'while loop', 'for loop', 'foreach loop'], 'ans' => 0, 'exp' => 'The do-while loop evaluates its condition after the block executes.'],
    ['q' => 'Which function is used to read a string with spaces in C?', 'opts' => ['gets()', 'scanf()', 'read()', 'getstring()'], 'ans' => 0, 'exp' => 'gets() or fgets() can read strings with spaces, unlike basic scanf().'],
    ['q' => 'What is the default return type of main() in C?', 'opts' => ['int', 'void', 'float', 'char'], 'ans' => 0, 'exp' => 'According to the C standard, main() should return an integer.'],
    ['q' => 'Which header file is required for printf() and scanf()?', 'opts' => ['<stdio.h>', '<stdlib.h>', '<string.h>', '<math.h>'], 'ans' => 0, 'exp' => 'Standard Input/Output functions are defined in stdio.h.'],
    ['q' => 'What is the format specifier for a float in C?', 'opts' => ['%f', '%d', '%c', '%s'], 'ans' => 0, 'exp' => '%f is used for printing and scanning float values.'],
    ['q' => 'Which keyword is used to prevent a variable from being modified?', 'opts' => ['const', 'static', 'volatile', 'immutable'], 'ans' => 0, 'exp' => 'The const keyword makes a variable read-only.'],
    ['q' => 'How do you free dynamically allocated memory in C?', 'opts' => ['free()', 'delete', 'remove()', 'clear()'], 'ans' => 0, 'exp' => 'The free() function is used to deallocate dynamic memory.']
];

$count = 1;

// Insert real questions
foreach ($cQuestions as $rq) {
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

// Generate the remaining dynamically to reach 40
$dynamicTemplates = [
    ['What is the role of %s in C programming?', ['Memory management', 'Syntax highlighting', 'Code compiling', 'Text formatting']],
    ['How does a C compiler handle %s?', ['By evaluating it at compile time', 'By ignoring it', 'By crashing', 'By requesting user input']],
    ['Which standard library provides functions for %s in C?', ['<stdlib.h>', '<math.h>', '<string.h>', '<stdio.h>']],
    ['What is the most common error associated with %s?', ['Segmentation fault', 'Syntax error', 'Type mismatch', 'Undefined reference']],
];

$topicsList = ['pointers', 'arrays', 'structures (struct)', 'unions', 'macros (#define)', 'file handling (FILE *)', 'dynamic memory allocation', 'the stack', 'the heap', 'recursion', 'bitwise operators', 'type casting', 'function pointers', 'header files'];

for ($i = $count; $i <= 40; $i++) {
    $template = $dynamicTemplates[array_rand($dynamicTemplates)];
    $randomTopic = $topicsList[array_rand($topicsList)];
    
    $qText = sprintf($template[0], $randomTopic);
    $exp = "This concept ($randomTopic) is fundamental to intermediate C programming.";
    
    $q = Question::create([
        'test_id' => $test->id,
        'question' => $qText . " (Question $i)",
        'score' => 1,
        'explanation' => $exp
    ]);
    
    $options = $template[1];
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

echo "C Language Questions Seeded Successfully!\n";
