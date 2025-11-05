@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card-body">
                @if(session('message'))
                <div class="alert alert-success">
                    {{session('message')}}
                </div>
                @endif
            </div>
            <div class="card mb-5">
                <div class="card-header">
                    <a href="{{route ('profile', ['id' => $image->user->id])}}" class="link-profile">
                        @if($image->user->image)
                        <img class="col-md-6 avatar" src="{{route('avatar', ['filename'=>$image->user->image])}}" alt="User Avatar">
                        @endif
                        <div class="d-inline fw-bold ms-2">{{$image->user->nickname}}</div>
                    </a>
                    <div class="d-inline ms-2">{{FormatTime::LongTimeFilter($image->created_at)}}</div>
                    @if(Auth::user() && Auth::user()-> id == $image->user->id)
                    <div class="d-inline ms-2 actions">
                        <a href="{{route('edit',['id' => $image->id])}}" class="btn btn-sm btn-primary">Editar</a>
                        <a href="{{route('deleteImage', ['id' => $image->id])}}" class="btn btn-sm btn-danger">Borrar</a>
                    </div>
                    @endif
                </div>

                <div class="card-body p-0">
                    <img src="{{route('file',['filename' => $image->image_path])}}" class="w-100 img-fluid">
                    <div class="description ps-3 py-2">
                        <a href="{{route ('profile', ['id' => $image->user->id])}}" class="link-profile">
                            <span class="fw-bold"> {{$image->user->nickname}}</span>
                        </a>
                        {{$image->description}}
                    </div>
                    <div class="likes d-inline-block pt-3 ps-3 mb-3">
                        <?php $user_like = false; ?>
                        @foreach($image->likes as $like)
                        @if($like->user->id == Auth::user()->id)
                        <?php $user_like = true; ?>
                        @endif
                        @endforeach
                        @if($user_like)
                        <img src="{{asset('/img/heart-red.png')}}" class="w-50 btn-like" data-id="{{$image->id}}">
                        @else
                        <img src="{{asset('/img/heart.png')}}" class="w-50 btn-dislike" data-id="{{$image->id}}">
                        @endif
                        {{count($image->likes)}}

                    </div>
                    <div class="d-inline-block">
                        <div>Comentarios {{count($image->comments)}}</div>

                    </div>
                    <div class="d-inline-block ms-2">
                        <form action="{{route('saveComment')}}" method="POST" class="d-flex align-items-start">
                            @csrf
                            <input type="hidden" name="image_id" value="{{$image->id}}">
                            <input type="text" name="content" class="form-control {{$errors->has('content') ? 'is-invalid' : ''}}" required></input>
                            @if($errors->has('content'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{$errors->first('content')}}</strong>
                            </span>
                            @endif
                            <button type="submit" class="btn btn-success ms-3">Enviar</button>
                        </form>
                    </div>
                    @foreach($image->comments as $comment)
                    <div class="comment ps-3">
                        <span class="fw-bold">{{ $comment->user?->nickname ?? 'Usuario desconocido' }}</span> {{$comment->content}}
                        <div class="d-inline ms-2 fw-light text-muted">{{FormatTime::LongTimeFilter($comment->created_at)}}</div>
                        @if (Auth::check() && ($comment->user_id == Auth::user()->id || $comment->image->user->id == Auth::user()->id))
                        <a class="btn btn-sm btn-danger p-0 px-1" href="{{route('deleteComment',['id' => $comment->id])}}">Eliminar</a>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endsection