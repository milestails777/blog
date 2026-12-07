@extends('partials.layout')
@section('content')
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <article class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p>{{ \Illuminate\Support\Str::limit($post->body ?? '', 150) }}</p>
                </div>
            </article>
        @empty
            <p class="col-span-full text-center">No posts yet.</p>
        @endforelse
    </div>
    <div class="my-6">
        {{ $posts->links() }}
    </div>
@endsection
