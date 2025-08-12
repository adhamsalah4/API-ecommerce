@extends('layouts.app')

@section('content')



<div class="container">
    <div class="row">
        <div class="col-md-10">
            <form action={{ route('Product.store') }} method="post" enctype="multipart/form-data">
                @csrf


                <input type="text" placeholder="ID" name="id" class="form-control mt-3">
                  @error('id')
                     <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
                <input type="text" placeholder="name" name="name" class="form-control mt-3">
                  @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <input type="text" placeholder="description" name="des" class="form-control mt-3">
                  @error('des')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <input type="text" placeholder="Price" name="price" class="form-control mt-3">
                  @error('price')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="text" placeholder="Stock" name="stock" class="form-control mt-3">


                  @error('stock')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

               <input type="submit" value="Create new product"
               class="form-control btn btn-primary mt-3">


            </form>
        </div>
    </div>
</div>




@endsection

