@props([
    'post',
])

<div class="gazatte-discussion-area section_padding_50 bg-gray mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">

                <div class="discussion-placeholder text-center py-5">
                    <i class="fa fa-comments fa-3x text-muted mb-3 d-block"></i>
                    <h5 class="font-pt mb-2">Discussie</h5>
                    <p class="text-muted mb-0">
                        Reacties op <em>{{ $post->title }}</em> komen hier te staan.
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
