@extends('layouts.admin')
@section('content')
<div class="py-3">
    <h1 class="h2 mb-4">تعديل الصنف</h1>
    <form method="POST" action="{{ url('categories/update/'.$category->id) }}">
    @csrf
    <div class="mb-3">
        <label for="nameFormControlInput1" class="form-label">اسم الصنف</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}">
    </div>
    <div class="mb-3">
        <input type="submit" class="btn btn-info" value="احفظ">
    </div>

</form>
</div>

@endsection
