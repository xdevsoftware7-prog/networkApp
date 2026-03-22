<div class="container my-3">
    @if (session('success'))
        <x-flash-msg type='success'>
            {{ session('success') }}
        </x-flash-msg>
    @endif
    @if (session('error'))
        <x-flash-msg type='warning'>
            {{ session('error') }}
        </x-flash-msg>
    @endif
</div>
