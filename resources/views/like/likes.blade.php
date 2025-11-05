@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1>Me gustas</h1>
            @foreach($likes as $like)
            <div class="card mb-5">
                <div class="card-header">
                    <a href="{{route ('profile', ['id' => $like->image->user->id])}}" class="link-profile">
                        @if($like->image->user->image)
                        <img class="col-md-6 avatar" src="{{route('avatar', ['filename'=>$like->image->user->image])}}" alt="User Avatar">
                        @endif
                        <div class="d-inline fw-bold ms-2">{{$like->image->user->nickname}}</div>
                    </a>
                    <div class="d-inline ms-2">{{FormatTime::LongTimeFilter($like->image->created_at)}}</div>

                </div>

                <div class="card-body p-0">
                    <a href="{{route('detail', ['id' => $like->image->id])}}">
                        <img src="{{route('file',['filename' => $like->image->image_path])}}" class="w-100 img-fluid">
                    </a>
                    <div class="description ps-3 py-2">
                        <a href="{{route ('profile', ['id' => $like->image->user->id])}}" class="link-profile">
                            <span class="fw-bold"> {{$like->image->user->nickname}}</span>
                        </a>
                        {{$like->image->description}}
                    </div>
                    <div class="likes d-inline-block pt-3 ps-3 mb-3">
                        <?php $user_like = false; ?>
                        @foreach($like->image->likes as $like)
                        @if($like->user->id == Auth::user()->id)
                        <?php $user_like = true; ?>
                        @endif
                        @endforeach
                        @if($user_like)
                        <img src="{{asset('/img/heart-red.png')}}" class="w-50 btn-like" data-id="{{$like->image->id}}">
                        @else
                        <img src="{{asset('/img/heart.png')}}" class="w-50 btn-dislike" data-id="{{$like->image->id}}">
                        @endif
                        {{count($like->image->likes)}}

                    </div>
                    <div class=" d-inline-block">
                        <a href="{{route('detail', ['id' => $like->image->id])}}" class=" btn btn-warnning btn-sm ">Comentarios {{count($like->image->comments)}}</a>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- Paginacion -->
            {{$likes->links()}}
        </div>
    </div>
</div>
@endsection