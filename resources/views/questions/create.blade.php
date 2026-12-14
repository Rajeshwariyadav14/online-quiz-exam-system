@extends('layouts.master')

@section('content')

<style>
body{
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    min-height:100vh;
}

.question-wrapper{
    max-width:1000px;
    margin:50px auto;
    padding:20px;
}

.question-card{
    background:rgba(20,8,50,0.82);
    backdrop-filter:blur(18px);
    border-radius:24px;
    padding:45px;
    border:1px solid rgba(167,139,250,0.18);
    box-shadow:0 15px 45px rgba(91,33,193,0.35);
}

.question-title{
    color:#ffffff;
    font-size:40px;
    font-weight:800;
    margin-bottom:35px;
}

.form-group{
    margin-bottom:22px;
}

.form-label{
    color:#fff;
    font-size:16px;
    font-weight:600;
    margin-bottom:10px;
    display:block;
}

.required{
    color:#ff4d6d;
}

.form-control,
.form-select{
    width:100%;
    background:rgba(255,255,255,0.10);
    border:1px solid rgba(255,255,255,0.18);
    color:#fff;
    border-radius:14px;
    padding:14px 18px;
    font-size:16px;
}

.form-control:focus,
.form-select:focus{
    background:rgba(255,255,255,0.18);
    border-color:#8b5cf6;
    box-shadow:0 0 0 4px rgba(139,92,246,0.18);
    color:#fff;
    outline:none;
}

.form-control::placeholder{
    color:#d1d5db;
}

textarea.form-control{
    min-height:130px;
}

select option{
    color:#000;
}

.option-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.save-btn{
    background:linear-gradient(135deg,#8b5cf6,#c084fc);
    border:none;
    color:#fff;
    padding:15px 40px;
    border-radius:14px;
    font-size:17px;
    font-weight:700;
    margin-top:10px;
}

.save-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(139,92,246,0.40);
}

.alert-danger{
    border-radius:14px;
    padding:18px;
    margin-bottom:25px;
}

@media(max-width:768px){
    .option-grid{
        grid-template-columns:1fr;
    }

    .question-card{
        padding:28px;
    }
}
</style>

<div class="container">
<div class="question-wrapper">
<div class="question-card">

<h1 class="question-title">📝 Create Question</h1>

@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('questions.store') }}" method="POST">
@csrf

<div class="form-group">
<label class="form-label">
Question Title <span class="required">*</span>
</label>

<textarea
name="question"
class="form-control"
placeholder="Enter your question..."
required>{{ old('question') }}</textarea>
</div>


<div class="form-group">
<label class="form-label">
Select Quiz <span class="required">*</span>
</label>

<select name="test_id" class="form-select" required>
<option value="">-- Select Quiz --</option>

@foreach($tests as $test)
<option value="{{ $test->id }}"
{{ old('test_id') == $test->id ? 'selected' : '' }}>
{{ $test->title }}
</option>
@endforeach

</select>
</div>


<div class="option-grid">

<div class="form-group">
<label class="form-label">Option 1 <span class="required">*</span></label>
<input type="text" name="option1" value="{{ old('option1') }}"
class="form-control" required>
</div>

<div class="form-group">
<label class="form-label">Option 2 <span class="required">*</span></label>
<input type="text" name="option2" value="{{ old('option2') }}"
class="form-control" required>
</div>

<div class="form-group">
<label class="form-label">Option 3 <span class="required">*</span></label>
<input type="text" name="option3" value="{{ old('option3') }}"
class="form-control" required>
</div>

<div class="form-group">
<label class="form-label">Option 4 <span class="required">*</span></label>
<input type="text" name="option4" value="{{ old('option4') }}"
class="form-control" required>
</div>

</div>


<div class="form-group">
<label class="form-label">
Correct Answer <span class="required">*</span>
</label>

<select name="correct" class="form-select" required>
<option value="">-- Select Correct Answer --</option>
<option value="option1">Option 1</option>
<option value="option2">Option 2</option>
<option value="option3">Option 3</option>
<option value="option4">Option 4</option>
</select>
</div>


<div class="form-group">
<label class="form-label">Explanation</label>

<textarea
name="explanation"
class="form-control"
placeholder="Enter explanation...">{{ old('explanation') }}</textarea>
</div>


<button type="submit" class="save-btn">
💾 Save Question
</button>

</form>

</div>
</div>
</div>

@endsection
