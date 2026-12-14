<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$test = Test::where('title', 'like', '%PHP%')->first();

if (!$test) {
    echo "PHP Quiz not found!\n";
    exit;
}

// Clear existing questions
$oldQs = Question::where('test_id', $test->id)->get();
foreach($oldQs as $oq) {
    QuestionsOption::where('question_id', $oq->id)->delete();
    $oq->delete();
}

$phpQuestions = [
    ['q' => 'What does PHP stand for?', 'opts' => ['PHP: Hypertext Preprocessor', 'Personal Hypertext Processor', 'Private Home Page', 'Preprocessed Hypertext Page'], 'ans' => 0, 'exp' => 'PHP stands for PHP: Hypertext Preprocessor, a recursive acronym.'],
    ['q' => 'Which symbol is used to access a variable in PHP?', 'opts' => ['$', '@', '&', '#'], 'ans' => 0, 'exp' => 'All variables in PHP start with a $ sign.'],
    ['q' => 'How do you get information from a form that is submitted using the "get" method?', 'opts' => ['$_GET[]', 'Request.QueryString', '$_POST[]', 'Request.Form'], 'ans' => 0, 'exp' => 'The $_GET superglobal is used to collect form data after submitting an HTML form with method="get".'],
    ['q' => 'What is the correct way to end a PHP statement?', 'opts' => [';', '</php>', '.', 'New line'], 'ans' => 0, 'exp' => 'A semicolon (;) is used to terminate a statement in PHP.'],
    ['q' => 'Which of the following functions is used to get the length of a string in PHP?', 'opts' => ['strlen()', 'str_length()', 'length()', 'count()'], 'ans' => 0, 'exp' => 'The strlen() function returns the length of a string.'],
    ['q' => 'How do you create an array in PHP?', 'opts' => ['$cars = array("Volvo", "BMW", "Toyota");', '$cars = "Volvo", "BMW", "Toyota";', 'array $cars = ["Volvo", "BMW"];', 'array cars = array("Volvo", "BMW");'], 'ans' => 0, 'exp' => 'The array() function or [] syntax is used to create an array in PHP.'],
    ['q' => 'What is the difference between == and === in PHP?', 'opts' => ['=== checks both value and type, == checks only value', 'There is no difference', '== checks both value and type, === checks only value', '=== is an assignment operator'], 'ans' => 0, 'exp' => 'The === operator (identical) checks if both the value and the data type are identical.'],
    ['q' => 'Which superglobal variable holds information about headers, paths, and script locations?', 'opts' => ['$_SERVER', '$_SESSION', '$_ENV', '$_GLOBALS'], 'ans' => 0, 'exp' => '$_SERVER is an array containing information such as headers, paths, and script locations.'],
    ['q' => 'How do you start a session in PHP?', 'opts' => ['session_start()', 'start_session()', 'session_begin()', 'init_session()'], 'ans' => 0, 'exp' => 'The session_start() function must be the very first thing in your document to start a session.'],
    ['q' => 'Which keyword is used to refer to the current object within a class?', 'opts' => ['$this', 'self', 'parent', 'static'], 'ans' => 0, 'exp' => '$this refers to the current object context, whereas self refers to the current class.'],
    ['q' => 'What is the use of the file_get_contents() function?', 'opts' => ['Reads a file into a string', 'Writes a string to a file', 'Opens a file for reading', 'Deletes a file'], 'ans' => 0, 'exp' => 'file_get_contents() reads the entire content of a file into a string.'],
    ['q' => 'Which magic method is called when an object is created in PHP?', 'opts' => ['__construct()', '__init()', '__build()', 'class()'], 'ans' => 0, 'exp' => 'The __construct() magic method acts as the constructor of a class.'],
    ['q' => 'What is PDO in PHP?', 'opts' => ['PHP Data Objects', 'Personal Data Operator', 'PHP Database Options', 'Public Data Operator'], 'ans' => 0, 'exp' => 'PDO stands for PHP Data Objects, providing a data-access abstraction layer.'],
    ['q' => 'Which function is used to convert an array into a JSON string?', 'opts' => ['json_encode()', 'json_decode()', 'json_stringify()', 'array_to_json()'], 'ans' => 0, 'exp' => 'The json_encode() function returns the JSON representation of a value.'],
    ['q' => 'What does die() function do in PHP?', 'opts' => ['Prints a message and exits the current script', 'Deletes a variable', 'Stops the database connection', 'Throws an exception'], 'ans' => 0, 'exp' => 'die() is equivalent to exit(); it outputs a message and terminates the script.']
];

$count = 1;

// Insert real questions
foreach ($phpQuestions as $rq) {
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
    ['What is the best way to handle %s in modern PHP?', ['Using object-oriented patterns and built-in functions', 'Writing a custom C extension', 'Ignoring it completely', 'Using legacy PHP 4 syntax']],
    ['Which PHP function or class is typically used for %s?', ['It depends on the specific framework or standard', 'var_dump()', 'echo', 'die()']],
    ['How does %s improve application security in PHP?', ['By preventing common vulnerabilities and exploits', 'By bypassing the firewall', 'By encrypting the source code', 'It does not affect security']],
    ['What is a common pitfall when working with %s in PHP?', ['Memory leaks or unexpected type coercion', 'Browser incompatibility', 'CSS styling errors', 'HTML rendering issues']],
];

$topicsList = ['Composer dependencies', 'Traits', 'Namespaces', 'Anonymous functions (Closures)', 'Generators', 'Interfaces', 'Abstract classes', 'Exception handling', 'Prepared statements (SQL Injection)', 'XSS prevention', 'CSRF tokens', 'Middleware', 'Laravel Eloquent', 'RESTful APIs', 'Session Hijacking'];

for ($i = $count; $i <= 40; $i++) {
    $template = $dynamicTemplates[array_rand($dynamicTemplates)];
    $randomTopic = $topicsList[array_rand($topicsList)];
    
    $qText = sprintf($template[0], $randomTopic);
    $exp = "This PHP concept ($randomTopic) is crucial for developing robust and scalable web applications.";
    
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

echo "PHP Questions Seeded Successfully!\n";
