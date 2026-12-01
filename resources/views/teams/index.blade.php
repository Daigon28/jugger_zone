<x-base> 

    <x-slot name="title"> JuggerZone [Equipos] </x-slot>

    <p class="jz-subtitle-home mb-10">
        <a href="{{ route('team.create') }}"> Crear equipo </a>
    </p>

    <div class="m-50 mt-0 grid grid-cols-10">
        @foreach ($teams as $team)
            <div class="col-span-4">
                <a href="{{ route('team.show', $team) }}"> 
                    {{ $team->name }}
                </a>
            </div>
            <div class="col-span-3">
                <a href="{{ route('team.edit', $team) }}"> 
                    Editar
                </a>
            </div>
            <div class="col-span-3">
                <form action="{{ route('team.destroy', $team) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"> Eliminar </button>
                </form>
            </div>
        @endforeach
    </div>
        
</x-base>