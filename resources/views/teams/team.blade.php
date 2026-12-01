<x-base> 

    <x-slot name="title"> JuggerZone [{{ $team->name }}] </x-slot>
    
    <div class="relative h-175 bg-contain bg-center bg-no-repeat py-20 px-20" style="background-image: url('{{ asset('storage/' . $team->image) }}')">
        {{-- <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo del equipo"> --}}
        <!-- Capa oscura semitransparente -->
        <div class="absolute inset-0 bg-black/40"></div> 
        
        <!-- nombre -->
        <div class="absolute bottom-20 left-45 z-10 p-6 text-white">
            <p class=" jz-title-home text-white orbitron">{{ $team->name }}</p>
        </div>
        {{-- Logo --}}
        <div class="absolute bottom-10 left-0 z-10 p-6 text-white">
            <div class="bg-cover bg-center bg-no-repeat py-20 px-20 rounded-full h-20 w-20" style="background-image: url('{{ asset('storage/' . $team->logo) }}')"></div>
        </div>
    </div>

    <div class="relative bg-white rounded-t-[40px] pt-16 px-10 mt-[-40px]">
        
        <div class="absolute -top-8 left-1/2 -translate-x-1/2 z-30 flex flex-col items-center">
            <svg class="w-55 h-8 " viewBox="0 0 200 40" fill="white" preserveAspectRatio="none">
                <!-- Curva vectorial con transiciones suaves hacia los lados -->
                <path d="M 0 40 C 35 40, 45 5, 75 5 L 125 5 C 155 5, 165 40, 200 40 Z" />
            </svg>
            <!-- Texto centrado flotando sobre el SVG -->
            {{-- <div class="absolute inset-0 flex items-center justify-center pt-2">
                <span class="text-xs tracking-wider font-bold uppercase text-gray-700">scroll down</span>
            </div> --}}
        </div>

        <!-- Contenido de tu sección blanca -->

        
        <div class="grid items-center justify-center px-50 p-4">
            <div>{{ $team->description }}</div>
        </div>
        
        <p>Creado: {{ $team->updated_at->format('d/m/Y') }}</p>
        <p>actualizado: {{ $team->updated_at->format('d/m/Y') }}</p>

        <!-- Contenedor Principal del Slider -->
        <div class="w-full py-10 px-55">

            <!-- Grilla / Flex deslizable horizontalmente -->
            <div id="cardSlider" class="flex gap-6 overflow-x-auto scrollbar-none py-4 cursor-grab select-none">

                @isset ($players)
                    @foreach ($players as $player)
                        <div class="jz-carousel-card">
                            <img src="{{ asset('storage/' . $player->photo) }}" 
                                class="w-full h-full object-cover" alt="Jugador">
                            
                            <!-- Badge superior derecha (Categoría) -->
                            <span class="absolute top-4 right-4 bg-lime-300 text-black font-bold text-xs px-3 py-1 rounded-full">
                                {{ $player->roles }}
                            </span>

                            <!-- Capa oscura inferior para legibilidad del texto -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

                            <!-- Texto inferior (Nombre y detalle) -->
                            <div class="absolute bottom-6 left-6 text-white">
                                <h3 class="text-xl font-bold">{{ $player->name }}</h3>
                                <p class="text-xs text-gray-300">since {{ $player->since }}</p>
                            </div>
                        </div>
                    @endforeach
                @endisset

            </div>
        </div>

        
        <div id="cardSlider" class="flex gap-6 overflow-x-auto scrollbar-none py-4 cursor-grab select-none">
            @isset ($events)
                @foreach ($events as $event)
                    <div class="jz-carousel-card">
                        <img src="{{ asset('storage/' . $player->photo) }}" 
                            class="w-full h-full object-cover" alt="Jugador">
                        
                        <!-- Badge superior derecha (Categoría) -->
                        <span class="absolute top-4 right-4 bg-lime-300 text-black font-bold text-xs px-3 py-1 rounded-full">
                            {{ $player->roles }}
                        </span>

                        <!-- Capa oscura inferior para legibilidad del texto -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

                        <!-- Texto inferior (Nombre y detalle) -->
                        <div class="absolute bottom-6 left-6 text-white">
                            <h3 class="text-xl font-bold">{{ $player->name }}</h3>
                            <p class="text-xs text-gray-300">since {{ $player->since }}</p>
                        </div>
                    </div>
                @endforeach
            @endisset

        </div>


        
        
    </div>

    {{-- <div class="content">
    </div> --}}
 
</x-base>



<!-- Script opcional para permitir el arrastre con el mouse ("Drag to Scroll") -->
<script>
    const slider = document.getElementById('cardSlider');
    let isDown = false;
    let startX;
    let scrollLeft;

    slider.addEventListener('mousedown', (e) => {
        isDown = true;
        slider.classList.add('cursor-grabbing');
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
    });

    slider.addEventListener('mouseleave', () => {
        isDown = false;
        slider.classList.remove('cursor-grabbing');
    });

    slider.addEventListener('mouseup', () => {
        isDown = false;
        slider.classList.remove('cursor-grabbing');
    });

    slider.addEventListener('mousemove', (e) => {
        if(!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 2; // Velocidad del arrastre
        slider.scrollLeft = scrollLeft - walk;
    });
</script>