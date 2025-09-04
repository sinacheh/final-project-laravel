@extends('admin.layouts.master')

@section('admincontent')


<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-12">
            <h2 class="text-center">ویرایش محصول</h2>
            <form action="{{ route('products.update', $product->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="title" class="text-light">عنوان</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $product->title }}">
                </div>
                <div class="form-group">
                    <label for="description" class="text-light">توضیحات</label>
                    <textarea class="form-control" id="description" name="description">{{ $product->description }}</textarea>
                </div>
                <div class="form-group">
                    <label for="price1" class="text-light">قیمت 1</label>
                    <input type="text" class="form-control" id="price1" name="price1" value="{{ $product->price1 }}">
                </div>
                <div class="form-group">
                    <label for="price2" class="text-light">قیمت 2</label>
                    <input type="text" class="form-control" id="price2" name="price2" value="{{ $product->price2 }}">
                </div>
                <div class="form-group">
                    <label for="price3" class="text-light">قیمت 3</label>
                    <input type="text" class="form-control" id="price3" name="price3" value="{{ $product->price3 }}">
                </div>
                <div class="form-group">
                    <label for="photo_addres" class="text-light">عکس</label>
                    <input type="file" class="form-control" id="photo_addres" name="photo_addres">
                </div>
                <div class="form-group">
                    <label for="Property_link" class="text-light">لینک</label>
                    <input type="text" class="form-control" id="Property_link" name="Property_link" value="{{ $product->Property_link }}">
                </div>
                <button type="submit" class="btn btn-primary mt-4">ویرایش</button>
            </form>
        </div>
    </div>
</div>
@endsection