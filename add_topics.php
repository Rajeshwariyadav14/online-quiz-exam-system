<?php
$topics = ['JavaScript (Basic Test)', 'C Language (Loop,String,Arrays) Test', 'DataBase Management System', 'PHP Test', 'Basic HTML & CSS', 'Aptitude Test', 'Reasoning Test'];
foreach($topics as $t) {
    \App\Topic::create(['title' => $t]);
}
echo "Topics Added!\n";
