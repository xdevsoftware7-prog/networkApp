<x-master title="Profiles Page">
    <div class="container">
        <h4 class="text-center mx-auto w-50 border border-primary p-3">Profiles Page</h4>
        <div class="my-3">
            <a href="{{ route('profiles.create') }}" class="btn btn-outline-primary">Ajouter Profile</a>
        </div>

        <div class="row row-cols-4 w-100 mx-auto bg-light p-3">
            @foreach ($profiles as $profile)
                <x-card-profiles :profile="$profile"></x-card-profiles>
            @endforeach
        </div>
        {{ $profiles->links() }}
    </div>

</x-master>
