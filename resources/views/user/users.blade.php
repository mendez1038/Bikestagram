@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1>Explora</h1>
            <form action="{{route('users')}}" method="GET" class="mb-3" id="buscador">
                <input type="text" id="search" class="form-control mb-3 d-inline-block w-50">
                <input type="submit" value="Buscar" class="btn btn-primary d-inline-block ms-3">
            </form>

            @foreach($users as $user)
            <div class="data-user d-flex  align-items-center mb-4 col-md-8 border border-1 border-dark p-3">
                <div class=" col-md-4 d-inline-block">
                    @if($user->image)
                    <div class="container-avatar">
                        <img class="col-md-6 avatar" src="{{route('avatar', ['filename'=>$user->image])}}" alt="User Avatar">
                    </div>
                    @endif
                </div>
                <div class="col-md-7 d-inline-block">
                    <h2>{{$user->nickname}}</h2>
                    <h3>{{$user->name . " " . $user->surname}}</h3>
                    <p>{{'Se unió: '.FormatTime::LongTimeFilter($user->created_at)}}</p>
                    <a href="{{route('profile', ['id' => $user->id])}}" class="btn btn-primary">Ver perfil</a>
                </div>
            </div>
            @endforeach
            <!-- Paginacion -->
            {{$users->links()}}
            </>
        </div>
    </div>
    @endsection