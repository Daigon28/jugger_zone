<x-base> 

    <x-slot name="title"> JuggerZone [Eventos] </x-slot>

    <p class="jz-title mb-10">
        <a href="{{ route('event.create') }}" > Crear evento </a>
    </p>

    <div class="m-50 mt-0 grid grid-cols-10">
        @foreach ($events as $event)
            <div class="col-span-4">
                <a href="{{ route('event.show', $event) }}"> 
                    {{ $event->title }}
                </a>
            </div>
            <div class="col-span-3">
                <a href="{{ route('event.edit', $event) }}"> 
                    Editar
                </a>
            </div>
            <div class="col-span-3">
                <form action="{{ route('event.destroy', $event) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"> Eliminar </button>
                </form>
            </div>
        @endforeach
    </div>
        
</x-base>