@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-3">
                 <div class=" nav-item my-3">
                    <a href={{ route('user.all') }} class="nav-link active btn btn-primary">

                        <i class="fa-solid fa-user"></i>
                        <br>
                        <span class="material-symbols-outlined m-3 ">Users-Table</span>

                    </a>
                 </div>
        </div>
        <div class="col-md-3">
                 <div class=" nav-item my-3">
                    <a href={{ route('product.all') }} class="nav-link active btn btn-primary">

                        <i class="fa-solid fa-user"></i>
                        <br>
                        <span class="material-symbols-outlined m-3 ">Product-Table</span>

                    </a>
                 </div>
        </div>
         <div class="col-md-3">
                 <div class=" nav-item my-3">
                    <a href={{ route('order.all') }} class="nav-link active btn btn-primary">

                        <i class="fa-solid fa-user"></i>
                        <br>
                        <span class="material-symbols-outlined m-3 ">Order-Table</span>

                    </a>
                 </div>
        </div>
    </div>
</div>
@endsection
