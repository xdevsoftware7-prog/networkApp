<x-master title="Histrique de Publication">
    <div class="container">
        <h4 class="text-center mx-auto w-50 border border-primary p-3">Historique de Profiles</h4>
        <div class="my-3">
            <a href="{{ route('profiles.create') }}" class="btn btn-outline-primary">Ajouter Profile</a>
        </div>

        <div class="row row-cols-1 w-75 mx-auto bg-light p-3">
            @foreach ($profiles as $profile)
                <x-card-profile-restore :profile="$profile"></x-card-profile-restore>
            @endforeach
        </div>
    </div>

</x-master>
