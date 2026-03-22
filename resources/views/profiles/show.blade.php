<x-master title="Profile Page">
    <div class="container">
        <h4 class="text-center mx-auto w-50 border border-primary p-3">Profile Detail</h4>

        <div class="row row-cols-4 w-75 mx-auto bg-light p-3">
            <x-card-profile :profile="$profile"></x-card-profile>
        </div>
    </div>

</x-master>
