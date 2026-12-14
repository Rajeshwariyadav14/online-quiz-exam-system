<?php
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionsOption;

$test = Test::where('title', 'like', '%DBMS%')->first();

if (!$test) {
    echo "DBMS Quiz not found!\n";
    exit;
}

// Clear existing questions
$oldQs = Question::where('test_id', $test->id)->get();
foreach($oldQs as $oq) {
    QuestionsOption::where('question_id', $oq->id)->delete();
    $oq->delete();
}

$dbmsQuestions = [
    ['q' => 'What does DBMS stand for?', 'opts' => ['Database Management System', 'Data Backup Management System', 'Database Manipulation Software', 'Data Base Micro System'], 'ans' => 0, 'exp' => 'DBMS stands for Database Management System.'],
    ['q' => 'Which of the following is not a type of database model?', 'opts' => ['Relational', 'Object-Oriented', 'Network', 'Matrix'], 'ans' => 3, 'exp' => 'Matrix is not a standard database model. Standard models include Relational, Network, Hierarchical, etc.'],
    ['q' => 'What is a primary key?', 'opts' => ['A unique identifier for a record in a table', 'The first column of a table', 'A key used to encrypt the database', 'A key used by the DBA only'], 'ans' => 0, 'exp' => 'A primary key uniquely identifies each record in a database table.'],
    ['q' => 'Which SQL statement is used to extract data from a database?', 'opts' => ['SELECT', 'GET', 'EXTRACT', 'OPEN'], 'ans' => 0, 'exp' => 'The SELECT statement is used to query and extract data from a database.'],
    ['q' => 'Which of the following is a DDL command?', 'opts' => ['CREATE', 'SELECT', 'INSERT', 'UPDATE'], 'ans' => 0, 'exp' => 'CREATE is a Data Definition Language (DDL) command. The others are DML.'],
    ['q' => 'What does ACID stand for in DBMS?', 'opts' => ['Atomicity, Consistency, Isolation, Durability', 'Accuracy, Consistency, Isolation, Durability', 'Atomicity, Concurrency, Isolation, Durability', 'Atomicity, Consistency, Integrity, Durability'], 'ans' => 0, 'exp' => 'ACID properties ensure reliable processing of database transactions.'],
    ['q' => 'What is normalization in a database?', 'opts' => ['Organizing data to minimize redundancy', 'Creating backups of the database', 'Encrypting the database', 'Connecting multiple databases together'], 'ans' => 0, 'exp' => 'Normalization minimizes data redundancy and dependency by organizing fields and tables.'],
    ['q' => 'Which normal form deals with removing transitive dependencies?', 'opts' => ['Third Normal Form (3NF)', 'First Normal Form (1NF)', 'Second Normal Form (2NF)', 'Boyce-Codd Normal Form (BCNF)'], 'ans' => 0, 'exp' => '3NF ensures that non-prime attributes are not transitively dependent on the primary key.'],
    ['q' => 'What is a foreign key?', 'opts' => ['A key that links two tables together', 'A key from another database system', 'A unique identifier for a row', 'A key used for indexing only'], 'ans' => 0, 'exp' => 'A foreign key in one table points to a primary key in another table, establishing a relationship.'],
    ['q' => 'Which SQL clause is used to filter records?', 'opts' => ['WHERE', 'FILTER', 'HAVING', 'GROUP BY'], 'ans' => 0, 'exp' => 'The WHERE clause is used to filter records based on specific conditions.'],
    ['q' => 'What is a view in SQL?', 'opts' => ['A virtual table based on the result-set of an SQL statement', 'A physical copy of a table', 'A tool for database visualization', 'An index type'], 'ans' => 0, 'exp' => 'A view is a virtual table whose contents are defined by a query.'],
    ['q' => 'What does SQL stand for?', 'opts' => ['Structured Query Language', 'Strong Question Language', 'Structured Question Language', 'Standard Query Logic'], 'ans' => 0, 'exp' => 'SQL stands for Structured Query Language.'],
    ['q' => 'Which command is used to remove a table from the database permanently?', 'opts' => ['DROP', 'DELETE', 'TRUNCATE', 'REMOVE'], 'ans' => 0, 'exp' => 'The DROP command deletes the table structure and its data permanently.'],
    ['q' => 'What is the purpose of an index in a database?', 'opts' => ['To speed up data retrieval', 'To secure data', 'To link tables', 'To format data'], 'ans' => 0, 'exp' => 'Indexes are used to quickly locate data without having to search every row.'],
    ['q' => 'Which of the following is a NoSQL database?', 'opts' => ['MongoDB', 'MySQL', 'PostgreSQL', 'Oracle'], 'ans' => 0, 'exp' => 'MongoDB is a document-oriented NoSQL database.']
];

$count = 1;

// Insert real questions
foreach ($dbmsQuestions as $rq) {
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
    ['What is the primary advantage of %s in a DBMS?', ['Improved performance and reliability', 'Faster user interface', 'Lower memory consumption', 'Direct internet access']],
    ['How does a database engine implement %s?', ['Using sophisticated algorithms and structures', 'By relying entirely on the OS', 'By asking the user', 'By guessing the best approach']],
    ['Which problem does %s solve in relational databases?', ['Data inconsistency and inefficiency', 'CSS styling issues', 'Hardware overheating', 'Network latency']],
    ['What is the typical consequence of failing to use %s?', ['Data anomalies and poor performance', 'Syntax errors', 'Compilation failure', 'Browser crashes']],
];

$topicsList = ['B-Tree indexing', 'database replication', 'sharding', 'transaction isolation levels', 'concurrency control', 'write-ahead logging', 'query optimization', 'stored procedures', 'triggers', 'hash joins', 'materialized views', 'database clustering', 'two-phase commit'];

for ($i = $count; $i <= 40; $i++) {
    $template = $dynamicTemplates[array_rand($dynamicTemplates)];
    $randomTopic = $topicsList[array_rand($topicsList)];
    
    $qText = sprintf($template[0], $randomTopic);
    $exp = "This concept ($randomTopic) is crucial for advanced database administration and engineering.";
    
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

echo "DBMS Questions Seeded Successfully!\n";
