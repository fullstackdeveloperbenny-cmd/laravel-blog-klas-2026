<x-frontend.shell
    title="Contact — {{ config('app.name') }}"
    meta-description="Neem contact op met ons via dit formulier."
>
    <x-frontend.breadcrumb :items="['Contact' => '']" />

    <section class="gazatte-post-details-area section_padding_100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">

                    <h2 class="font-pt mb-2">Contact</h2>
                    <p class="text-muted mb-5">
                        Vul het formulier hieronder in. Met de vragen die je hebt
                    </p>

                    @if(session('status'))
                        <div class="alert alert-success mb-4">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form action="{{ route('frontend.contact.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Naam</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                            >
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                            >
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Bericht</label>
                            <textarea
                                name="message"
                                id="message"
                                rows="8"
                                class="form-control @error('message') is-invalid @enderror"
                            >{{ old('message') }}</textarea>
                            @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-dark px-5">
                                Verzenden
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>

</x-frontend.shell>
