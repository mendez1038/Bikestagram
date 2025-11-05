@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="data-user d-flex  align-items-center mb-4  col-md-8">
            <div class="col-md-4 d-inline-block">
                @if($user->image)
                <div class="container-avatar">
                    <img class="col-md-6 avatar" src="{{route('avatar', ['filename'=>$user->image])}}" alt="User Avatar">
                </div>
                @endif
            </div>
            <div class="col-md-7 d-inline-block">
                <h1>{{$user->nickname}}</h1>
                <h2>{{$user->name . " " . $user->surname}}</h2>
                <p>{{'Se unió: '.FormatTime::LongTimeFilter($user->created_at)}}</p>
            </div>
        </div>
        <div class="col-md-8 d-flex flex-wrap justify-content-center">
            @foreach($user->images as $image)
            <div class="card mb-5 w-25 me-4">
                <div class="card-header">
                    <a href="{{route ('profile', ['id' => $image->user->id])}}" class="link-profile">
                        @if($image->user->image)
                        <img class="col-md-6 avatar" src="{{route('avatar', ['filename'=>$image->user->image])}}" alt="User Avatar">
                        @endif
                        <div class="d-inline fw-bold ms-2">{{$image->user->nickname}}</div>
                    </a>
                    <div class="d-inline ms-2 date-profile">{{FormatTime::LongTimeFilter($image->created_at)}}</div>

                </div>

                <div class="card-body p-0">
                    <a href="{{route('detail', ['id' => $image->id])}}">
                        <img src="{{route('file',['filename' => $image->image_path])}}" class="w-100 img-fluid">
                    </a>
                    <div class="description ps-3 py-2">
                        <a href="{{route ('profile', ['id' => $image->user->id])}}" class="link-profile"><span class="fw-bold"> {{$image->user->nickname}}</span></a> {{$image->description}}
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
                    <div class=" d-inline-block">
                        <a href="{{route('detail', ['id' => $image->id])}}" class=" btn btn-warnning btn-sm ">Comentarios {{count($image->comments)}}</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection