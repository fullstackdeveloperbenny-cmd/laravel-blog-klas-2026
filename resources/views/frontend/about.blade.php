<x-frontend.shell
    title="Over Ons — {{ config('app.name') }}"
    meta-description="Lees meer over de missie, visie en het team achter {{ config('app.name') }}."
>
    <x-frontend.breadcrumb :items="['Over Ons' => '']" />

    <section class="gazatte-post-details-area section_padding_100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">

                    <h2 class="font-pt mb-4">Over Ons</h2>

                    <div class="about-content text-muted">
                        <p class="lead mb-4">
                            Welkom bij {{ config('app.name') }}. Wij zijn een gepassioneerd team van schrijvers, denkers en developers, toegewijd aan het brengen van de meest actuele en verdiepende verhalen.
                        </p>

                        <p class="mb-4">
                            Sinds onze oprichting hebben we ons gericht op één simpel doel: het leveren van kwalitatieve journalistiek en boeiende artikelen die er echt toe doen. Of het nu gaat om breaking news, diepgaande achtergrondverhalen of scherpe opiniestukken, wij geloven in de kracht van het geschreven woord.
                        </p>

                        <h4 class="font-pt mt-5 mb-3">Onze Missie</h4>
                        <p class="mb-4">
                            Onze missie is om complexe onderwerpen toegankelijk te maken voor iedereen. We streven ernaar om een platform te zijn waar verschillende stemmen gehoord worden en waar de lezer altijd centraal staat. Kwaliteit, integriteit en transparantie vormen de kern van alles wat we doen.
                        </p>

                        <h4 class="font-pt mt-5 mb-3">Het Team en de Architectuur</h4>
                        <p class="mb-5">
                            Achter dit platform staat een robuuste technologische fundering. We bouwen niet zomaar een website; we bouwen een schaalbaar systeem volgens de strengste webarchitectuur-standaarden. Zo garanderen we dat jouw leeservaring altijd snel, veilig en naadloos is.
                        </p>

                    </div>

                </div>
            </div>
        </div>
    </section>

</x-frontend.shell>
