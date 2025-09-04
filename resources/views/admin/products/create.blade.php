@extends('Layouts.admin')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>افزودن محصول جدید</h2>
                <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="title">عنوان</label>
                        <input type="text" class="form-control" id="title" name="title">
                    </div>
                    <div class="form-group">
                        <label for="description">توضیحات</label>
                        <textarea class="form-control" id="description" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="price1">قیمت 1</label>
                        <input type="text" class="form-control" id="price1" name="price1">
                    </div>
                    <div class="form-group">
                        <label for="price2">قیمت 2</label>
                        <input type="text" class="form-control" id="price2" name="price2">
                    </div>
                    <div class="form-group">
                        <label for="price3">قیمت 3</label>
                        <input type="text" class="form-control" id="price3" name="price3">
                    </div>
                    <div class="form-group">
                        <label for="photo_addres">عکس</label>
                        <input type="file" class="form-control" id="photo_addres" name="photo_addres">
                    </div>
                    <div class="form-group">
                        <label for="Property_link">لینک</label>
                        <input type="text" class="form-control" id="Property_link" name="Property_link">
                    </div>
                    <button type="submit" class="btn btn-primary">افزودن</button>
                </form>
            </div>
        </div>
    </div>
@endsection