@extends('layouts.app')


@section('content')



<div class="container">
    <div class="row">
        <div class="col-md-10">
            @if (session('massege_product'))
            <h4 class="alert alert-success text-center">{{ session('massege_product') }}</h4>


            @endif
            <div class="card mt-3 ml-5">
                <div class="card-header  ">
                  Users{{ $aa->count() }}
                  <a class= 'ml-5 btn btn-success' href={{ route('product.create') }}>create</a>
                </div>
                <div class="card-body">
            <table class="table  mt-3  text-center ">
                <thead class="table-dark" >
                    <tr>
                        <td>ID</td>
                        <td>Name</td>
                        <td>Description</td>
                        <td>Price</td>
                        <td>stock</td>
                        <td>Operation</td>

                    </tr>
                  </thead>
                <tbody class="table-gray" >
                    @foreach ($aa as $item)
                    <tr >
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->stock }}</td>
                        <td>
                            <a class="btn btn-success "  href={{ route('product.edit',$item->id) }}><i class="fa-solid fa-pen-to-square h-3"></i></a>
                            <a class="btn btn-danger m-1 "  href={{ route('product.delete',$item->id) }}><i class="fa-solid fa-trash h-3"></i></a>
                        </td>
                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>















@endsection
