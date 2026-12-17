@extends('layouts.admin')
@section('content')
<div class="py-5">
    <h1 class="h2 mb-4">قائمة الأصناف</h1>
    <a href="{{ url('categories/create') }}" class="btn btn-primary mb-3">إضافة صنف جديد</a>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">اسم الصنف</th>
      <th scope="col">الاحداث</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categories as $catogery)
        <tr>
        <th scope="row">{{ $catogery->id }}</th>
        <td>{{ $catogery->name }}</td>
        <td>
            <a href="{{ url('categories/delete/'.$catogery->id) }}" class="btn btn-danger">حذف</a>
            <a href="{{ url('categories/edit/'.$catogery->id) }}" class="btn btn-info">تعديل</a>
        </td>
        </tr>
    @endforeach

  </tbody>
</table>
{{ $categories->links() }}
</div>

@endsection
