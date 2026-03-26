<x-frontend.shell
    :title="$post->title . ' — ' . config('app.name')"
    :meta-description="$post->excerpt ?? Illuminate\Support\Str::limit(strip_tags($post->body), 160)"
>

    {{-- Breadcrumb: Home > Posts > Titel --}}
    <x-frontend.breadcrumb :items="[
        'Posts' => route('frontend.posts.index'),
        $post->title => '',
    ]" />

    <section class="gazatte-post-details-area section_padding_100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">

                    {{-- Hoofdinhoud van de post --}}
                    <x-frontend.posts.single-content :post="$post" />

                    {{-- Discussiegedeelte --}}
                    <x-frontend.posts.discussion-area :post="$post" />

                </div>
            </div>
        </div>
    </section>

</x-frontend.shell>
