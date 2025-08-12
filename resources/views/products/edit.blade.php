@extends('layouts.app')

@section('content')



<div class="container">
    <div class="row">
        <div class="col-md-10">
            <form action={{ route('product.update') }} method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="old_id" value={{ $edit->id }} >
                <input type="text" placeholder="ID" name="id" value={{ $edit->id }} class="form-control mt-3">
                 @error('id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                 <input type="text" placeholder="name" name="name" value= {{ $edit->name }} class="form-control mt-3">
                  @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                 <input type="text" placeholder="description" name="description" value= {{ $edit->description }} class="form-control mt-3">
                  @error('description')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                  <input type="text" placeholder="price" name="price" value= {{ $edit->price }} class="form-control mt-3">
                  @error('price')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

              <input type="text" placeholder="stock" name="stock" value= {{ $edit->stock }} class="form-control mt-3">
                  @error('stock')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="submit" value="Update user"
                 class="form-control btn btn-primary mt-3">

            </form>
        </div>
    </div>
</div>









@endsection
