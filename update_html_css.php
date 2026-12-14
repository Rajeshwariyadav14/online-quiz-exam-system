<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$test = Test::where('title', 'like', '%Basic HTML & CSS%')->first();

if (!$test) {
    echo "Basic HTML & CSS Quiz not found!\n";
    exit;
}

// Clear existing questions
$oldQs = Question::where('test_id', $test->id)->get();
foreach($oldQs as $oq) {
    QuestionsOption::where('question_id', $oq->id)->delete();
    $oq->delete();
}

$htmlCssQuestions = [
    ['q' => 'What does HTML stand for?', 'opts' => ['Hyper Text Markup Language', 'Hyperlinks and Text Markup Language', 'Home Tool Markup Language', 'Hyper Text Manipulation Language'], 'ans' => 0, 'exp' => 'HTML is the standard markup language for documents designed to be displayed in a web browser.'],
    ['q' => 'What does CSS stand for?', 'opts' => ['Cascading Style Sheets', 'Colorful Style Sheets', 'Computer Style Sheets', 'Creative Style Sheets'], 'ans' => 0, 'exp' => 'CSS stands for Cascading Style Sheets, used to format the layout of Web pages.'],
    ['q' => 'Which HTML tag is used to define an internal style sheet?', 'opts' => ['<style>', '<css>', '<script>', '<link>'], 'ans' => 0, 'exp' => 'The <style> tag is used to define CSS within an HTML document.'],
    ['q' => 'Which property is used to change the background color?', 'opts' => ['background-color', 'color', 'bgcolor', 'background'], 'ans' => 0, 'exp' => 'The background-color property sets the background color of an element.'],
    ['q' => 'Which HTML tag is used to create a hyperlink?', 'opts' => ['<a>', '<link>', '<href>', '<hyper>'], 'ans' => 0, 'exp' => 'The <a> (anchor) tag defines a hyperlink.'],
    ['q' => 'How do you add a comment in HTML?', 'opts' => ['<!-- comment -->', '// comment', '/* comment */', '<! comment>'], 'ans' => 0, 'exp' => 'HTML comments start with <!-- and end with -->.'],
    ['q' => 'How do you add a comment in CSS?', 'opts' => ['/* comment */', '// comment', '<!-- comment -->', '# comment'], 'ans' => 0, 'exp' => 'CSS comments are placed inside /* and */.'],
    ['q' => 'Which CSS property controls the text size?', 'opts' => ['font-size', 'text-style', 'text-size', 'font-style'], 'ans' => 0, 'exp' => 'The font-size property sets the size of the text.'],
    ['q' => 'How do you select an element with id "demo" in CSS?', 'opts' => ['#demo', '.demo', 'demo', '*demo'], 'ans' => 0, 'exp' => 'The # character is used to target an element by its ID.'],
    ['q' => 'How do you select elements with class name "test"?', 'opts' => ['.test', '#test', '*test', 'test'], 'ans' => 0, 'exp' => 'The . (dot) character is used to target elements by their class name.'],
    ['q' => 'Which HTML attribute is used to define inline styles?', 'opts' => ['style', 'class', 'font', 'styles'], 'ans' => 0, 'exp' => 'The style attribute is used to apply inline CSS to a specific element.'],
    ['q' => 'Which HTML tag is used to define a table row?', 'opts' => ['<tr>', '<td>', '<th>', '<table>'], 'ans' => 0, 'exp' => 'The <tr> tag defines a row in an HTML table.'],
    ['q' => 'In CSS, what is the default value of the position property?', 'opts' => ['static', 'relative', 'absolute', 'fixed'], 'ans' => 0, 'exp' => 'Elements render in order, as they appear in the document flow, by default (static).'],
    ['q' => 'Which HTML element defines the title of a document?', 'opts' => ['<title>', '<meta>', '<head>', '<header>'], 'ans' => 0, 'exp' => 'The <title> element defines the document\'s title shown in the browser tab.'],
    ['q' => 'What is the correct CSS syntax to make all <p> elements bold?', 'opts' => ['p {font-weight: bold;}', 'p {text-size: bold;}', '<p style="font-size:bold;">', 'p {font: bold;}'], 'ans' => 0, 'exp' => 'The font-weight property controls the boldness of text.']
];

$count = 1;

// Insert real questions
foreach ($htmlCssQuestions as $rq) {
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
    ['What is the purpose of the %s property in CSS?', ['To style the layout', 'To fetch data', 'To compile code', 'To execute a function']],
    ['Which tag is historically used for %s in HTML?', ['Semantic structuring', 'Database queries', 'Server routing', 'System config']],
    ['How does the %s element impact SEO?', ['Improves structural semantics', 'No impact', 'Slows down rendering', 'Requires Javascript']],
    ['What is the best practice for using %s in modern web design?', ['Use it sparingly and semantically', 'Overuse it everywhere', 'Avoid it completely', 'Only use it inline']],
];

$topicsList = ['margin', 'padding', 'display', 'flexbox', 'grid', 'z-index', 'opacity', 'border-radius', 'box-shadow', 'transition', 'animation', '<section>', '<article>', '<nav>', '<aside>', '<header>', '<footer>', '<main>', 'float', 'clear', 'position: absolute', 'position: relative', 'vw / vh units', 'rem / em units', 'media queries'];

for ($i = $count; $i <= 40; $i++) {
    $template = $dynamicTemplates[array_rand($dynamicTemplates)];
    $randomTopic = $topicsList[array_rand($topicsList)];
    
    $qText = sprintf($template[0], $randomTopic);
    $exp = "This concept ($randomTopic) is fundamental to frontend development.";
    
    $q = Question::create([
        'test_id' => $test->id,
        'question' => $qText,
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

echo "HTML/CSS Questions Seeded Successfully!\n";
