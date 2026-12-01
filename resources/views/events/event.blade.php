<x-base> 

    <x-slot name="title"> JuggerZone [Evento {{ $event->title }}] </x-slot>

    {{-- <p class="jz-subtitle-home mb-10">
        <a href="{{ route('event.create') }}" > Crear evento </a>
    </p> --}}

    <div class="jz-showcase">
        <div class="jz-title">{{ $event->title }} </div>
        
        <div >Descripcion {{ $event->description }} </div>
        <div>Ubicacion {{ $event->location }} </div>
        <div>Hora de inicio {{ $event->start_time }} </div>
        <div>Hora de finalizacion {{ $event->end_time }} </div>
        <div>Fecha: {{ \Carbon\Carbon::parse($event->date)->format('d-m-Y') }}</div>
    </div>

    
 
</x-base>