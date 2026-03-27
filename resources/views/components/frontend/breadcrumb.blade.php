@props([
    'items' => [],
])

<div class="gazatte-breadcumb-area section_padding_50 bg-gray">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Home</a>
                        </li>

                        @foreach($items as $label => $url)
                            @if($loop->last)
                                <li class="breadcrumb-item active" aria-current="page">
                                    {{ $label }}
                                </li>
                            @else
                                <li class="breadcrumb-item">
                                    <a href="{{ $url }}">{{ $label }}</a>
                                </li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
