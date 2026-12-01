<x-base> 

    <x-slot name="title"> JuggerZone [Crear Evento] </x-slot>

    {{-- @if ($errors->any())
          <h2> Errores </h2>
          @foreach ($errors->all() as $error)
               <p>{{ $error }}</p>
          @endforeach
    @endif --}}

    
    
     @isset($event)
          {{-- <form action="/events/update/{{ $event->id }}" method="POST"> --}}
          <form action="{{ route('event.update', $event) }}" method="POST" class="jz-form grid grid-cols-2">
               @csrf
               @method('PUT')

               <label class="col-span-2" for="title">Titulo</label>
               <input class="col-span-2" type="text" name="title" id="title" value="{{ old('title', $event->title) }}">
               @error('title')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="slug">Titulo SEO</label>
               <input class="col-span-2" type="text" name="slug" id="slug" value="{{ old('slug', $event->slug) }}">
               @error('slug')
                    <p>{{ $message }}</p>
               @enderror
               

               <label class="col-span-2" for="description">Descripción</label>
               <textarea class="col-span-2" name="description" id="description">{{ old('description', $event->description) }}</textarea>
               @error('description')
                    <p>{{ $message }}</p>
               @enderror


               <label class="col-span-2" for="location">Ubicacion</label>
               <input class="col-span-2" type="text" name="location" id="location" value="{{ old('location', $event->location) }}">
               @error('location')
                    <p>{{ $message }}</p>
               @enderror


               <label class="col-span-1" for="start_time">Hora de inicio</label>
               <label class="col-span-1 ml-2" for="end_time">Hora de finalización</label>
               <input class="col-span-1 mr-2" type="time" name="start_time" id="start_time" value="{{ old('start_time', $event->start_time) }}">
               @error('start_time')
                    <p>{{ $message }}</p>
               @enderror
               <input class="col-span-1 ml-2" type="time" name="end_time" id="end_time" value="{{ old('end_time', $event->end_time) }}">
               @error('end_time')
                    <p>{{ $message }}</p>
               @enderror


               <label class="col-span-2" for="date">Fecha</label>
               <input class="col-span-2" type="date" name="date" id="date" value="{{ old('date', $event->date) }}">
               @error('date')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="winner">1er Lugar</label>
               <select name="winner" id="winner" class="col-span-2">
                        <option value="" class=" text-black">
                            
                        </option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" class="text-black" {{ old('winner', $event->winner) == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
               </select>
               @error('winner')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="second">2do Lugar</label>
               <select name="second" id="second" class="col-span-2">
                        <option value="" class=" text-black">
                            
                        </option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" class="text-black" {{ old('second', $event->second) == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
               </select>
               @error('second')
                    <p>{{ $message }}</p>
               @enderror
               
               
               
               <label class="col-span-2" for="third">3er Lugar</label>
               <select name="third" id="third" class="col-span-2">
                        <option value="" class=" text-black">
                            
                        </option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" class="text-black" {{ old('third', $event->third) == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
               </select>
               @error('third')
                    <p>{{ $message }}</p>
               @enderror
     @else
          {{-- <form action="/events/store" method="POST"> --}}
          <form action="{{ route('event.store') }}" method="POST" class="jz-form grid grid-cols-2">
               @csrf
               
               <label class="col-span-2" for="title">Titulo</label>
               <input class="col-span-2" type="text" name="title" id="title"  value="{{ old('title') }}">
               @error('title')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="slug">Titulo SEO</label>
               <input class="col-span-2" type="text" name="slug" id="slug"  value="{{ old('slug') }}">
               @error('slug')
                    <p>{{ $message }}</p>
               @enderror
               

               <label class="col-span-2" for="description">Descripción</label>
               <textarea class="col-span-2" name="description" id="description">{{ old('description') }}</textarea>
               @error('description')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="location">Ubicacion</label>
               <input class="col-span-2" type="text" name="location" id="location" value="{{ old('location') }}">
               @error('location')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-1" for="start_time">Hora de inicio</label>
               <label class="col-span-1 ml-2" for="end_time">Hora de finalización</label>
               <input class="col-span-1 mr-2" type="time" name="start_time" id="start_time" value="{{ old('start_time') }}">
               @error('start_time')
                    <p>{{ $message }}</p>
               @enderror
               
               <input class="col-span-1 ml-2" type="time" name="end_time" id="end_time" value="{{ old('end_time') }}">
               @error('end_time')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="date">Fecha</label>
               <input class="col-span-2" type="date" name="date" id="date" value="{{ old('date') }}">
               @error('date')
                    <p>{{ $message }}</p>
               @enderror
     @endisset
          {{-- cierre de form que inicia segun pagina --}}
               <button type="submit" class="rounded-full text-black bg-[#3CD7B8AA] p-3 mx-4 my-10 col-span-2 hover:bg-[#3CD7B8ff] hover:text-white transition-colors duration-200"> Guardar </button>
               {{-- <a href="#" class="rounded-full text-gray-900 bg-[#3CD7B8] p-3 m-4 ml-0 absolute bottom-0 right-0 inline-flex">  Conoce mas <i data-lucide="arrow-right" class="pl-2 shrink-0 w-7 h-7"></i> </a> --}}
          </form>



</x-base>

