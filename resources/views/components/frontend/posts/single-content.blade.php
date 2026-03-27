@props([
    'post',
])

<div class="gazatte-single-post-content-area mt-5">

    {{-- Categorieën --}}
    @if($post->categories->isNotEmpty())
        <div class="gazette-post-tag mb-3">
            @foreach($post->categories as $category)
                <a href="{{ route('frontend.categories.show', $category) }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Titel --}}
    <h2 class="font-pt mb-3">{{ $post->title }}</h2>

    {{-- Meta: auteur + datum --}}
    <div class="gazette-post-meta d-flex flex-wrap gap-3 mb-4 text-muted small">
        @if($post->user)
            <span>
                <i class="fa fa-user me-1"></i>
                {{ $post->user->name }}
            </span>
        @endif

        @if($post->published_at)
            <span>
                <i class="fa fa-calendar me-1"></i>
                {{ $post->published_at->format('F d, Y') }}
            </span>
        @endif
    </div>

    {{-- Uitgelichte afbeelding --}}
    @if($post->media)
        <div class="single-post-thumbnail mb-4">
            <img
                src="{{ $post->media->url() }}"
                alt="{{ $post->title }}"
                class="img-fluid w-100"
                style="max-height: 500px; object-fit: cover;"
            >
        </div>
    @endif

    {{-- Excerpt als inleiding --}}
    @if($post->excerpt)
        <p class="lead mb-4">{{ $post->excerpt }}</p>
    @endif

    {{-- Volledige inhoud --}}
    <div class="single-post-body">
        {!! nl2br(e($post->body)) !!}
    </div>

    {{-- Terug-link --}}
    <div class="mt-5">
        <a href="{{ route('frontend.posts.index') }}" class="btn btn-outline-secondary">
            &larr; Terug naar alle posts
        </a>
    </div>

</div>
