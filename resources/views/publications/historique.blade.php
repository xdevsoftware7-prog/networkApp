<x-master title="Histrique de Publication">
    <div class="container">
        <h4 class="text-center mx-auto w-50 border border-primary p-3">Historique de Publication</h4>
        <div class="my-3">
            <a href="{{ route('publications.create') }}" class="btn btn-outline-primary">Ajouter Publication</a>
        </div>

        <div class="row row-cols-1 w-75 mx-auto bg-light p-3">
            @foreach ($publications as $publication)
                <x-card-publication-restore :publication="$publication"></x-card-publication-restore>
            @endforeach
        </div>
    </div>

</x-master>
