<x-frontend.shell
    title="Posts — {{ config('app.name') }}"
    meta-description="Alle gepubliceerde artikels op {{ config('app.name') }}"
>

    <x-frontend.breadcrumb :items="['Posts' => '']" />

    <section class="gazatte-post-details-area section_padding_100">
        <div class="container">

            {{-- Zoekbalk --}}
            <div class="row mb-5">
                <div class="col-12 col-md-6">
                    <form action="{{ route('frontend.posts.index') }}" method="GET">
                        <div class="input-group">
                            <input
                                type="search"
                                name="q"
                                value="{{ $q }}"
                                class="form-control"
                                placeholder="Zoek in artikels..."
                            >
                            <button class="btn btn-dark" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Zoekresultaat melding --}}
                @if($q)
                    <div class="col-12 mt-3">
                        <p class="text-muted">
                            Zoekresultaten voor <strong>"{{ $q }}"</strong>
                            — {{ $posts->total() }} artikel(s) gevonden.
                            <a href="{{ route('frontend.posts.index') }}">Wis zoekopdracht</a>
                        </p>
                    </div>
                @endif
            </div>

            {{-- Posts grid --}}
            <div class="row">
                @forelse($posts as $post)
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">

                            {{-- Afbeelding --}}
                            @if($post->media)
                                <a href="{{ route('frontend.posts.show', $post) }}">
                                    <img
                                        src="{{ $post->media->url() }}"
                                        class="card-img-top"
                                        alt="{{ $post->title }}"
                                        style="height: 200px; object-fit: cover;"
                                    >
                                </a>
                            @endif

                            <div class="card-body d-flex flex-column">

                                {{-- Categorieën --}}
                                @if($post->categories->isNotEmpty())
                                    <div class="gazette-post-tag mb-2">
                                        @foreach($post->categories->take(2) as $category)
                                            <a href="{{ route('frontend.categories.show', $category) }}">
                                                {{ $category->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Titel --}}
                                <h5 class="card-title font-pt">
                                    <a href="{{ route('frontend.posts.show', $post) }}" class="text-dark text-decoration-none">
                                        {{ $post->title }}
                                    </a>
                                </h5>

                                {{-- Datum + auteur --}}
                                <p class="gazette-post-date small mb-2">
                                    {{ optional($post->published_at)->format('F d, Y') }}
                                    @if($post->user)
                                        &mdash; {{ $post->user->name }}
                                    @endif
                                </p>

                                {{-- Excerpt --}}
                                <p class="card-text text-muted flex-grow-1">
                                    {{ $post->excerpt ?: Illuminate\Support\Str::limit(strip_tags($post->body), 120) }}
                                </p>

                                {{-- Lees meer --}}
                                <a href="{{ route('frontend.posts.show', $post) }}" class="btn btn-outline-dark btn-sm mt-auto">
                                    Lees meer &rarr;
                                </a>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="fa fa-newspaper-o fa-3x text-muted mb-3 d-block"></i>
                        <h5>Geen artikels gevonden</h5>
                        @if($q)
                            <p class="text-muted">Probeer een andere zoekterm.</p>
                            <a href="{{ route('frontend.posts.index') }}" class="btn btn-dark mt-2">
                                Toon alle posts
                            </a>
                        @else
                            <p class="text-muted">Er zijn nog geen gepubliceerde artikels.</p>
                        @endif
                    </div>
                @endforelse
            </div>

            {{-- Paginering --}}
            @if($posts->hasPages())
                <div class="row mt-4">
                    <div class="col-12 d-flex justify-content-center">
                        {{ $posts->links() }}
                    </div>
                </div>
            @endif

        </div>
    </section>

</x-frontend.shell>
