@extends('layouts.admin')
@section('content')
<div class="py-3">
    <h1 class="h2 mb-4">تعديل المنتج</h1>
    <form method="POST" action="{{ url('products/update/'.$product->id) }}">
    @csrf
    <div class="mb-3">
        <label for="nameFormControlInput1" class="form-label">اسم المنتج</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}">
    </div>
    <div class="mb-3">
        <label for="quantityFormControlInput1" class="form-label">الكمية</label>
        <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $product->quantity }}">
    </div>
    <div class="mb-3">
        <label for="priceFormControlInput1" class="form-label">السعر</label>
        <input type="number" class="form-control" id="price" name="price" value="{{ $product->price }}">
    </div>
    <div class="mb-3">
        <label for="descriptionFormControlTextarea1" class="form-label">الوصف</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ $product->description }}</textarea>
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">اختر الصنف</label>
        <select class="form-control" id="category_id" name="category_id" required>
            <option value="{{ $category_name->id }}">{{ $category_name->name }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <input type="submit" class="btn btn-info" value="احفظ">
    </div>

</form>
</div>

@endsection
