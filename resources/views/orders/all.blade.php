@extends('layouts.app')


@section('content')



<div class="container">
    <div class="row">
        <div class="col-md-10">
            @if (session('massege_order'))
            <h4 class="alert alert-success text-center">{{ session('massege_order') }}</h4>


            @endif
            <div class="card mt-3 ml-5">
                <div class="card-header  ">
                  Users{{ $aa->count() }}
                </div>
                <div class="card-body">
            <table class="table  mt-3  text-center ">
                <thead class="table-dark" >
                    <tr>
                        <td>ID</td>
                        <td>Name User</td>
                        <td>Name Prduct</td>
                        <td>Total</td>
                        <td>status</td>
                        <td>operation</td>

                    </tr>
                  </thead>
                <tbody class="table-gray" >
                    @foreach ($aa as $item)
                    <tr >
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->user->name ??'null' }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->product->price }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a class="btn btn-danger m-1 "  href={{ route('order.delete',$item->id) }}><i class="fa-solid fa-trash h-3"></i></a>
                        </td>
                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>















@endsection
