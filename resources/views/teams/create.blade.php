<x-base> 

    <x-slot name="title"> JuggerZone [Crear equipo] </x-slot>

    {{-- @if ($errors->any())
          <h2> Errores </h2>
          @foreach ($errors->all() as $error)
               <p>{{ $error }}</p>
          @endforeach
    @endif --}}

{{--     
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image');
            $table->string('logo');
            $table->string('description');
            $table->datetime('update_at');
            $table->timestamps(); --}}

    
    
     @isset($team)
          {{-- <form action="/teams/update/{{ $team->id }}" method="POST"> --}}
          <form action="{{ route('team.update', $team) }}" method="POST" class="jz-form grid grid-cols-2" enctype="multipart/form-data">
               @csrf
               @method('PUT')

               <label class="col-span-2" for="name">Nombre</label>
               <input class="col-span-2" type="text" name="name" id="name" value="{{ old('name', $team->name) }}">
               @error('name')
                    <p>{{ $message }}</p>
               @enderror

     
               <label class="col-span-2" for="slug">Nombre SEO</label>
               <input class="col-span-2" type="text" name="slug" id="slug" value="{{ old('slug', $team->slug) }}">
               @error('slug')
                    <p>{{ $message }}</p>
               @enderror
               
               
               <label class="col-span-2" for="image">Imagen</label>
               <input class="col-span-2" type="file" accept="image/*" name="image" id="image" value="{{ old('image', $team->image) }}">
               @if($team->image)
                    <div class="mb-4">
                         <p class="text-sm text-white">Imagen actual:</p>
                         <img src="{{ asset('storage/' . $team->image) }}" alt="Logo actual" class="w-20 h-20 object-cover rounded-lg border">
                    </div>
               @endif
               @error('image')
                    <p>{{ $message }}</p>
               @enderror
               

               <label class="col-span-2" for="logo">Logo</label>
               <input class="col-span-2" type="file" accept="image/*" name="logo" id="logo" value="{{ old('logo', $team->logo) }}">
               @if($team->logo)
                    <div class="mb-4">
                         <p class="text-sm text-white">logo actual:</p>
                         <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo actual" class="w-20 h-20 object-cover rounded-lg border">
                    </div>
               @endif
               @error('logo')
                    <p>{{ $message }}</p>
               @enderror
               

               <label class="col-span-2" for="description">Descripción</label>
               <textarea class="col-span-2" name="description" id="description" cols="30" rows="10">{{ old('description', $team->description) }}</textarea>
               @error('description')
                    <p>{{ $message }}</p>
               @enderror
     @else
          {{-- <form action="/teams/store" method="POST"> --}}
          <form action="{{ route('team.store') }}" method="POST" class="jz-form grid grid-cols-2" enctype="multipart/form-data">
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
               

               <label class="col-span-2" for="image">Imagen</label>
               <input class="col-span-2 border border-black" type="file" accept="image/*" name="image" id="image" value="{{ old('image') }}">
               @error('image')
                    <p>{{ $message }}</p>
               @enderror
               

               <label class="col-span-2" for="logo">Logo</label>
               <input class="col-span-2 border border-black" type="file" accept="image/*" name="logo" id="logo" value="{{ old('logo') }}">
               @error('logo')
                    <p>{{ $message }}</p>
               @enderror
               

               <label class="col-span-2" for="description">Descripción</label>
               <textarea class="col-span-2" name="description" id="description" cols="30" rows="10">{{ old('description') }}</textarea>
               @error('description')
                    <p>{{ $message }}</p>
               @enderror
     @endisset
     
          {{-- cierre de form que inicia segun pagina --}}
               <button type="submit" class="rounded-full text-black bg-[#3CD7B8AA] p-3 mx-4 my-10 col-span-2 hover:bg-[#3CD7B8ff] hover:text-white transition-colors duration-200"> Guardar </button>
               {{-- <a href="#" class="rounded-full text-gray-900 bg-[#3CD7B8] p-3 m-4 ml-0 absolute bottom-0 right-0 inline-flex">  Conoce mas <i data-lucide="arrow-right" class="pl-2 shrink-0 w-7 h-7"></i> </a> --}}
          </form>



</x-base>

