@extends('partials.layout')
@section('content')
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="card-body">
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p>{{ \Illuminate\Support\Str::limit($post->body ?? '', 150) }}</p>
                    <div class="card-actions justify-end">

                    </div>
                </div>


@endsection
