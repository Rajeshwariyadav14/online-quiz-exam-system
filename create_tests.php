<?php
\App\Models\Test::where('id', 1)->delete();
$topics = \App\Topic::all();
foreach($topics as $topic) {
    \App\Models\Test::create([
        'title' => $topic->title . ' Quiz',
        'description' => 'Test your knowledge on ' . $topic->title . '.',
        'duration' => 30,
        'user_id' => 1
    ]);
}
echo "Done\n";
