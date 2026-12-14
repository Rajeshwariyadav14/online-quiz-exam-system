<?php
$questions = \App\Models\Question::all();
foreach ($questions as $q) {
    if (preg_match('/ \(Question \d+\)$/', $q->question)) {
        $q->question = preg_replace('/ \(Question \d+\)$/', '', $q->question);
        $q->save();
    }
}
echo "All trailing Question numbers removed successfully.\n";
