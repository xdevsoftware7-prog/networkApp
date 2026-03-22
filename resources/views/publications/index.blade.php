<x-master title="Publication Page">
    <div class="container">
        <h4 class="text-center mx-auto w-50 border border-primary p-3">Publication Page</h4>
        <div class="my-3">
            <a href="{{ route('publications.create') }}" class="btn btn-outline-primary">Ajouter Publication</a>
        </div>

        <div class="row row-cols-1 w-75 mx-auto bg-light p-3">
            @foreach ($publications as $publication)
                <x-card-publication :publication="$publication"></x-card-publication>
            @endforeach
        </div>
    </div>
    {{-- @section('script')
        <script>
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-reaction');
                if (btn) {
                    const pubId = btn.getAttribute('data-id');
                    const type = btn.getAttribute('data-type');
                    const container = btn.closest('.reactions-container');
                    const countSpan = container.querySelector('.like-count');

                    fetch(`/like/${pubId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                    'content'),
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                type: type
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            // 1. Mise à jour du compteur
                            countSpan.textContent = data.count;

                            // 2. Nettoyage de tous les boutons du conteneur (on enlève la sélection)
                            container.querySelectorAll('.btn-reaction').forEach(b => {
                                b.classList.remove('border-primary', 'shadow-sm');
                                const icon = b.querySelector('i');
                                icon.classList.remove('text-danger', 'text-warning', 'text-primary',
                                    'text-secondary');
                                icon.classList.add('text-muted', 'opacity-50');
                            });

                            // 3. Si l'action était "attached", on colore le bouton cliqué
                            if (data.status === 'attached') {
                                btn.classList.add('border-primary', 'shadow-sm');
                                const icon = btn.querySelector('i');
                                icon.classList.remove('text-muted', 'opacity-50');

                                // On remet la couleur spécifique selon le type
                                const colors = {
                                    'heart': 'text-danger',
                                    'smile': 'text-warning',
                                    'support': 'text-primary',
                                    'unsupport': 'text-secondary'
                                };
                                icon.classList.add(colors[type]);
                            }
                        })
                        .catch(err => console.error('Erreur:', err));
                }
            });
        </script>
    @endsection --}}
</x-master>
