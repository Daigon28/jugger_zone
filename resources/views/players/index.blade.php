<x-base> 

    <x-slot name="title"> JuggerZone [Jugadores] </x-slot>

    <p class="jz-subtitle-home mb-10">
        <a href="{{ route('player.create') }}"> Agregar jugador </a>
    </p>

    <div class="m-50 mt-0 grid grid-cols-10">
        @foreach ($players as $player)
            <div class="col-span-4">
                    {{ $player->name }}
                {{-- <a href="{{ route('player.show', $player) }}"> 
                </a> --}}
            </div>
            <div class="col-span-3">
                <a href="{{ route('player.edit', $player) }}"> 
                    Editar
                </a>
            </div>
            <div class="col-span-3">
                <form action="{{ route('player.destroy', $player) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"> Eliminar </button>
                </form>
            </div>
        @endforeach
    </div>
        
</x-base>