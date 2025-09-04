<!-- products.blade.php -->
@extends('admin.layouts.master')
@section('admincontent')
<div class="container mt-5 mb-5">
    <div class="row mt-1">
        <div class="col">
            <h2 class="fw-bold text-center Hwhy" id="Hwhy">محصولات</h2>
            <table class="table table-striped ">
                <thead>
                    <tr>
                        <th>عنوان</th>
                        <th>تصویر</th>
                        <th>توضیحات</th>
                        <th>قیمت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $item)
                    <tr>
                        <td>{{$item->title}}</td>
                        <td><img src="{{$item->photo_addres}}" alt="{{$item->title}}" width="50" height="50"></td>
                        <td>{{$item->description}}</td>
                        <td>{{$item->price1}} / {{$item->price2}} / {{$item->price3}}</td>
                        <td>
                            <a href="{{ route('products.edit', $item->id) }}" class="btn btn-sm btn-primary m-1">ویرایش</a>
                            <form action="{{ route('products.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید حذف کنید؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger m-1">حذف</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- فرم افزودن محصولات جدید -->
<div class="container mt-5 mb-5">
    <div class="row mt-3">
        <div class="col">
            <h2 class="fw-bold text-center Hwhy" id="Hwhy">افزودن محصول جدید</h2>
            <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="title" class="text-light">عنوان</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="photo_addres" class="text-light">تصویر</label>
                    <input type="file" class="form-control" id="photo_addres" name="photo_addres" required>
                </div>
                <div class="form-group">
                    <label for="description" class="text-light">توضیحات</label>
                    <textarea class="form-control" id="description" name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label for="price1" class="text-light">قیمت 1</label>
                    <input type="text" class="form-control" id="price1" name="price1" required>
                </div>
                <div class="form-group">
                    <label for="price2" class="text-light">قیمت 2</label>
                    <input type="text" class="form-control" id="price2" name="price2" required>
                </div>
                <div class="form-group">
                    <label for="price3" class="text-light">قیمت 3</label>
                    <input type="text" class="form-control" id="price3" name="price3" required>
                </div>
                <div class="form-group">
                    <label for="Property_link" class="text-light">لینک</label>
                    <input type="text" class="form-control" id="Property_link" name="Property_link">
                </div>

                <button type="submit" class="btn btn-primary mt-3">افزودن</button>
            </form>

        </div>
    </div>
</div>
@endsection