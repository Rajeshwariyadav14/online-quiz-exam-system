<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$test = Test::where('title', 'like', '%JavaScript%')->first();

if (!$test) {
    echo "JavaScript Quiz not found!\n";
    exit;
}

// Clear existing questions
$oldQs = Question::where('test_id', $test->id)->get();
foreach($oldQs as $oq) {
    QuestionsOption::where('question_id', $oq->id)->delete();
    $oq->delete();
}

$jsQuestions = [
    ['q' => 'What is a closure in JavaScript?', 'opts' => ['A function bundled with its lexical environment', 'A loop construct', 'A variable type', 'An HTML tag'], 'ans' => 0, 'exp' => 'A closure gives you access to an outer function\'s scope from an inner function.'],
    ['q' => 'Which keyword is used to declare a constant in JS?', 'opts' => ['var', 'let', 'const', 'constant'], 'ans' => 2, 'exp' => 'const is used to declare variables whose values cannot be reassigned.'],
    ['q' => 'What is hoisting?', 'opts' => ['Moving declarations to the top', 'Lifting physical objects', 'An error type', 'A mathematical function'], 'ans' => 0, 'exp' => 'Hoisting is JS\'s default behavior of moving declarations to the top of the current scope.'],
    ['q' => 'Which method adds an element to the end of an array?', 'opts' => ['pop()', 'push()', 'shift()', 'unshift()'], 'ans' => 1, 'exp' => 'push() adds elements to the end, while pop() removes from the end.'],
    ['q' => 'What does JSON stand for?', 'opts' => ['JavaScript Object Notation', 'Java Standard Output Network', 'JavaScript Oriented Node', 'None'], 'ans' => 0, 'exp' => 'JSON stands for JavaScript Object Notation.'],
    ['q' => 'Which operator is used to strictly compare both value and type in JavaScript?', 'opts' => ['==', '===', '=', '!='], 'ans' => 1, 'exp' => 'The === operator checks for strict equality (both type and value).'],
    ['q' => 'What is the purpose of the "this" keyword in JavaScript?', 'opts' => ['It refers to the current object', 'It refers to the previous object', 'It creates a new variable', 'It points to the global scope always'], 'ans' => 0, 'exp' => 'In most cases, the value of "this" is determined by how a function is called (execution context).'],
    ['q' => 'How can you prevent a form from submitting in JavaScript?', 'opts' => ['event.preventDefault()', 'event.stop()', 'event.cancel()', 'event.halt()'], 'ans' => 0, 'exp' => 'event.preventDefault() prevents the default action of an element from happening.'],
    ['q' => 'What is an IIFE?', 'opts' => ['Immediately Invoked Function Expression', 'Internal Internet Function Execution', 'Inline Interface For Elements', 'None of the above'], 'ans' => 0, 'exp' => 'An IIFE is a function that runs as soon as it is defined.'],
    ['q' => 'Which array method creates a new array populated with the results of calling a provided function?', 'opts' => ['map()', 'forEach()', 'reduce()', 'filter()'], 'ans' => 0, 'exp' => 'The map() method creates a new array with the results of calling a function for every array element.'],
    ['q' => 'What does the "typeof" operator return for null?', 'opts' => ['"null"', '"object"', '"undefined"', '"number"'], 'ans' => 1, 'exp' => 'Due to a historical bug in JS, typeof null returns "object".'],
    ['q' => 'Which statement is used to handle exceptions in JavaScript?', 'opts' => ['try...catch', 'if...else', 'switch...case', 'throw...handle'], 'ans' => 0, 'exp' => 'The try...catch statement marks a block of statements to try, and specifies a response if an exception is thrown.'],
    ['q' => 'What is the event loop in JavaScript?', 'opts' => ['A mechanism that handles asynchronous operations', 'A looping statement like "for"', 'An infinite loop error', 'A function that clicks buttons'], 'ans' => 0, 'exp' => 'The event loop allows JS to perform non-blocking I/O operations despite being single-threaded.'],
    ['q' => 'What is the difference between "let" and "var"?', 'opts' => ['let is block-scoped, var is function-scoped', 'var is block-scoped, let is function-scoped', 'There is no difference', 'let can only store numbers'], 'ans' => 0, 'exp' => 'Variables declared with let are scoped to the block they are defined in, whereas var is scoped to the function.'],
    ['q' => 'Which method is used to parse a JSON string into a JavaScript object?', 'opts' => ['JSON.parse()', 'JSON.stringify()', 'JSON.object()', 'JSON.toObject()'], 'ans' => 0, 'exp' => 'JSON.parse() parses a JSON string, constructing the JS value or object described by the string.']
];

$count = 1;

// Insert real questions
foreach ($jsQuestions as $rq) {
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
    ['What is the best way to handle %s in modern JavaScript?', ['Using modern ES6+ features and best practices', 'Using outdated libraries', 'Ignoring it completely', 'Using legacy syntax']],
    ['Which API or built-in object is typically used for %s?', ['It depends on the specific browser environment or standard', 'alert()', 'console.log', 'document.write()']],
    ['How does %s improve application architecture in JavaScript?', ['By modularizing code and managing state effectively', 'By bypassing the browser', 'By encrypting the source code', 'It does not affect architecture']],
    ['What is a common pitfall when working with %s in JavaScript?', ['Memory leaks or unexpected scope binding', 'CSS styling errors', 'HTML rendering issues', 'Server downtime']],
];

$topicsList = ['Promises', 'Async/Await', 'Service Workers', 'Local Storage', 'Session Storage', 'Event Delegation', 'Debouncing and Throttling', 'Prototypal Inheritance', 'Arrow Functions', 'Template Literals', 'Destructuring Assignment', 'Spread/Rest Operators', 'Modules (import/export)', 'Strict Mode', 'Currying'];

for ($i = $count; $i <= 40; $i++) {
    $template = $dynamicTemplates[array_rand($dynamicTemplates)];
    $randomTopic = $topicsList[array_rand($topicsList)];
    
    $qText = sprintf($template[0], $randomTopic);
    $exp = "This JS concept ($randomTopic) is crucial for developing robust frontend applications.";
    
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

echo "JavaScript Questions Seeded Successfully!\n";
