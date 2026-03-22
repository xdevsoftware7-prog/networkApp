@props(['profile'])
<div class="col">
    <div class="card my-3" style="height: 350px;">
        <div class="card-header">
            <div class="text-center">
                <img style="height: 100px; width:100px;"
                    src="{{ $profile->image ? asset('storage/' . $profile->image) : asset('storage/default_img.png') }}"
                    class="card-img-top" alt="...">
            </div>
            <div class="text-center">
                <p><strong>{{ $profile->name }}</strong></p>
            </div>

        </div>
        <div class="card-body">
            <h5 class="card-title">Biographie</h5>
            <p class="card-text text-center">{{ $profile->bio }} </p>

        </div>
        <div class="card-footer text-center">
            @can('restore', App\Models\Profile::class)
                <form class="d-inline me-1" action="{{ route('restoreProfile', $profile->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">Restore</a>
                </form>
                <button class="btn btn-outline-danger" data-bs-toggle="modal"
                    data-bs-target="#delete_{{ $profile->id }}">Supprimer</button>
                <div class="modal fade" id="delete_{{ $profile->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="false">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmation de Suppression</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Voulez Vriament supprimer ce Profile?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <form class="d-inline" action="{{ route('hardDeleteProfile', $profile->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger" type="submit">Confirmer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    </div>
</div>
