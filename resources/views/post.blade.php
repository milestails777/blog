@extends('partials.layout')

@section('content')
    <section class="mx-auto max-w-3xl">
        <a href="{{ url('/') }}" class="btn btn-ghost mb-4">Back to posts</a>

        <article class="card bg-base-300 shadow-sm">
            <div class="card-body">
                <h1 class="card-title">{{ $post->title }}</h1>
                <p class="whitespace-pre-line">{{ $post->body ?? '' }}</p>
            </div>
        </article>
    </section>
@endsection
