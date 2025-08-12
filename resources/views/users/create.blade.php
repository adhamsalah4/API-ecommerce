@extends('layouts.app')

@section('content')



<div class="container">
    <div class="row">
        <div class="col-md-10">
            <form action={{ route('user.store') }} method="post" enctype="multipart/form-data">
                @csrf


                <input type="text" placeholder="ID" name="id" class="form-control mt-3">
                  @error('id')
                     <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
                <input type="text" placeholder="name" name="name" class="form-control mt-3">
                  @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <input type="text" placeholder="email" name="email" class="form-control mt-3">
                  @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <input type="text" placeholder="password" name="password" class="form-control mt-3">
                  @error('password')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror


                <select class="form-control mt-3 border border-dark" name="role" id="user_id" >
                    <option value="">role</option>

                        <option value="admin">admin</option>
                        <option value="user">user</option>


                </select>
                  @error('role')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

               <input type="submit" value="Create new user"
               class="form-control btn btn-primary mt-3">


            </form>
        </div>
    </div>
</div>




@endsection

