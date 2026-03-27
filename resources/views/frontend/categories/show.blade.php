<x-frontend.shell
    :title="$category->name . ' — ' . config('app.name')"
    :meta-description="$category->description ?? 'Alle artikels in de categorie ' . $category->name"
>

    <x-frontend.breadcrumb :items="[
        'Posts'           => route('frontend.posts.index'),
        $category->name   => '',
    ]" />

    <section class="gazatte-post-details-area section_padding_100">
        <div class="container">

            {{-- Categorienaam + beschrijving --}}
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="font-pt">{{ $category->name }}</h2>

                    @if($category->description)
                        <p class="lead text-muted">{{ $category->description }}</p>
                    @endif

                    <p class="text-muted small">
                        {{ $posts->total() }} gepubliceerd artikel(s) in deze categorie.
                    </p>

                    <hr>
                </div>
            </div>

            {{-- Posts grid --}}
            <div class="row">
                @forelse($posts as $post)
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">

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

                                {{-- Andere categorieën van deze post --}}
                                @if($post->categories->isNotEmpty())
                                    <div class="gazette-post-tag mb-2">
                                        @foreach($post->categories->take(2) as $cat)
                                            <a href="{{ route('frontend.categories.show', $cat) }}">
                                                {{ $cat->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif

                                <h5 class="card-title font-pt">
                                    <a href="{{ route('frontend.posts.show', $post) }}" class="text-dark text-decoration-none">
                                        {{ $post->title }}
                                    </a>
                                </h5>

                                <p class="gazette-post-date small mb-2">
                                    {{ optional($post->published_at)->format('F d, Y') }}
                                    @if($post->user)
                                        &mdash; {{ $post->user->name }}
                                    @endif
                                </p>

                                <p class="card-text text-muted flex-grow-1">
                                    {{ $post->excerpt ?: Illuminate\Support\Str::limit(strip_tags($post->body), 120) }}
                                </p>

                                <a href="{{ route('frontend.posts.show', $post) }}" class="btn btn-outline-dark btn-sm mt-auto">
                                    Lees meer &rarr;
                                </a>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="fa fa-folder-open-o fa-3x text-muted mb-3 d-block"></i>
                        <h5>Geen artikels gevonden</h5>
                        <p class="text-muted">Er zijn nog geen gepubliceerde artikels in deze categorie.</p>
                        <a href="{{ route('frontend.posts.index') }}" class="btn btn-dark mt-2">
                            Bekijk alle posts
                        </a>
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
