<?php
$questions = \App\Models\Question::all();
foreach ($questions as $q) {
    $q->question = preg_replace('/ \(Question \d+\)$/', '', $q->question);
    $q->save();
}
echo "Question numbers removed successfully.\n";
