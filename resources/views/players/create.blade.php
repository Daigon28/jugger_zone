<x-base> 

    <x-slot name="title"> JuggerZone [Agregar Jugador] </x-slot>    

    
    
     @isset($player)
          {{-- <form action="/players/update/{{ $player->id }}" method="POST"> --}}
          <form action="{{ route('player.update', $player) }}" method="POST" class="jz-form grid grid-cols-2" enctype="multipart/form-data">
               @csrf
               @method('PUT')

               <label class="col-span-2" for="name">Nombre</label>
               <input class="col-span-2" type="text" name="name" id="name" value="{{ old('name', $player->name) }}">
               @error('name')
                    <p>{{ $message }}</p>
               @enderror

     
               <label class="col-span-2" for="slug">Nombre SEO</label>
               <input class="col-span-2" type="text" name="slug" id="slug" value="{{ old('slug', $player->slug) }}">
               @error('slug')
                    <p>{{ $message }}</p>
               @enderror


               
               <label class="col-span-2" for="team_id">Equipo</label>
               <select name="team_id" id="team_id" class="col-span-2">
                        <option value="" class=" text-black">
                            
                        </option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" class="text-black" {{ $player->team_id == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
               </select>
               @error('team_id')
                    <p>{{ $message }}</p>
               @enderror

     
               <label class="col-span-2" for="roles">Roles</label>
               <input class="col-span-2" type="text" name="roles" id="roles" value="{{ old('roles', $player->roles) }}">
               @error('roles')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="photo">Foto</label>
               <input class="col-span-2" type="file" accept="photo/*" name="photo" id="photo" value="{{ old('photo', $player->asd) }}">
               @if($player->photo)
                    <div class="mb-4">
                         <p class="text-sm text-white">Foto actual:</p>
                         <img src="{{ asset('storage/' . $player->photo) }}" alt="Foto actual" class="w-20 h-20 object-cover rounded-lg border">
                    </div>
               @endif
               @error('photo')
                    <p>{{ $message }}</p>
               @enderror


               <label class="col-span-2" for="since">Jugador desde</label>
               <input class="col-span-2" type="since" name="since" id="since" value="{{ old('since', $player->since) }}">
               @error('since')
                    <p>{{ $message }}</p>
               @enderror
               
     @else
          {{-- <form action="/players/store" method="POST"> --}}
          <form action="{{ route('player.store') }}" method="POST" class="jz-form grid grid-cols-2" enctype="multipart/form-data">
               @csrf

               <label class="col-span-2" for="name">Nombre</label>
               <input class="col-span-2" type="text" name="name" id="name" value="{{ old('name') }}">
               @error('name')
                    <p>{{ $message }}</p>
               @enderror

     
               <label class="col-span-2" for="slug">Nombre SEO</label>
               <input class="col-span-2" type="text" name="slug" id="slug" value="{{ old('slug') }}">
               @error('slug')
                    <p>{{ $message }}</p>
               @enderror


               
               <label class="col-span-2" for="team_id">Equipo</label>
               <select name="team_id" id="team_id" class="col-span-2">
                        <option value="" class=" text-black">
                            
                        </option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" class=" text-black">
                            {{ $team->name }}
                        </option>
                    @endforeach
               </select>
               {{-- <input class="col-span-2" type="text" name="team_id" id="team_id" value="{{ old('team_id') }}"> --}}
               @error('team_id')
                    <p>{{ $message }}</p>
               @enderror

     
               <label class="col-span-2" for="roles">Roles</label>
               <input class="col-span-2" type="text" name="roles" id="roles" value="{{ old('roles') }}">
               @error('roles')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="photo">Foto</label>
               <input class="col-span-2" type="file" accept="photo/*" name="photo" id="photo" value="{{ old('photo') }}">
               @error('photo')
                    <p>{{ $message }}</p>
               @enderror


               <label class="col-span-2" for="since">Jugador desde</label>
               <input class="col-span-2" type="since" name="since" id="since" value="{{ old('since') }}">
               @error('since')
                    <p>{{ $message }}</p>
               @enderror
     @endisset
     
          {{-- cierre de form que inicia segun pagina --}}
               <button type="submit" class="rounded-full text-black bg-[#3CD7B8AA] p-3 mx-4 my-10 col-span-2 hover:bg-[#3CD7B8ff] hover:text-white transition-colors duration-200"> Guardar </button>
               {{-- <a href="#" class="rounded-full text-gray-900 bg-[#3CD7B8] p-3 m-4 ml-0 absolute bottom-0 right-0 inline-flex">  Conoce mas <i data-lucide="arrow-right" class="pl-2 shrink-0 w-7 h-7"></i> </a> --}}
          </form>



</x-base>

