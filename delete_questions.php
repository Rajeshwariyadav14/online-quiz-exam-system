<?php
// Disable foreign key checks
\Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');

// Truncate options and questions
\App\Models\QuestionsOption::truncate();
\App\Models\Question::truncate();

// Re-enable foreign key checks
\Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

echo "All questions deleted.\n";
