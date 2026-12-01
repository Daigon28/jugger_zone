<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index(){ // listar equipos
        $teams = Team::orderBy('id','desc')->get();

        // return $teams;
        return view('teams.index', compact('teams'));
    }
    
    public function create(){ // crear equipo
        return view('teams.create');
    }
    public function store(Request $request){ // guardar equipo

        // 1. Validar los datos del formulario
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|string|max:255|unique:teams,slug',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp',
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp', //
            'description' => 'required|string|max:255'
        ]);
        

        // 2. Manejar la subida de la imagen
        if ($request->hasFile('image')) {
            // Guarda la imagen en storage/app/public/uploads y retorna la ruta relativa
            $imagePath = $request->file('image')->store('uploads', 'public');
            
            // Sobrescribimos el valor de 'image' en el array validado con la ruta del archivo
            $validated['image'] = $imagePath;
        }
        
        if ($request->hasFile('logo')) {
            // Guarda la imagen en storage/app/public/uploads y retorna la ruta relativa
            $imagePath = $request->file('logo')->store('uploads', 'public');
            
            // Sobrescribimos el valor de 'logo' en el array validado con la ruta del archivo
            $validated['logo'] = $imagePath;
        }
    

        // 3. Crear el registro en la base de datos de un solo golpe
        Team::create($validated);

        return redirect()->route('team.index');
    }

    public function edit(Team $team){ // editar equipo
        // $team = Team::find($team);
        return view('teams.create',compact("team"));
    }
    public function update(Request $request, Team $team){ // update info7 equipo
        // $team = Team::find ($team);
        
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|string|max:255',
            'image' => 'image|mimes:jpeg,png,jpg,webp',
            'logo' => 'image|mimes:jpeg,png,jpg,webp',
            'description' => 'required'
        ]);

        // 2. Manejar la subida de la imagen
        if ($request->hasFile('image')) {
            
            // Opcional: Borrar la imagen vieja del servidor si existe para no acumular basura
            if ($team->image && Storage::disk('public')->exists($team->image)) {
                Storage::disk('public')->delete($team->image);
            }

            // Guarda la imagen en storage/app/public/uploads y retorna la ruta relativa
            $imagePath = $request->file('image')->store('uploads', 'public');
            
            // Sobrescribimos el valor de 'image' en el array validado con la ruta del archivo
            $validated['image'] = $imagePath;
        }
        
        if ($request->hasFile('logo')) {
            
            // Opcional: Borrar la imagen vieja del servidor si existe para no acumular basura
            if ($team->logo && Storage::disk('public')->exists($team->logo)) {
                Storage::disk('public')->delete($team->logo);
            }
            
            // Guarda la imagen en storage/app/public/uploads y retorna la ruta relativa
            $imagePath = $request->file('logo')->store('uploads', 'public');
            
            // Sobrescribimos el valor de 'logo' en el array validado con la ruta del archivo
            $validated['logo'] = $imagePath;
        }

        $team->update($validated);
        
        return redirect()->route('team.index');
    }
    

    public function destroy(Team $team){ // update info7 equipo
        // $team = Team::find($team);
        $team->delete();
        return redirect()->route('team.index');
    }


    public function show(Team $team){ // mostrar equipo
        $players = Player::orderBy('id','desc')->get();
        
        return view('teams.team',compact("team","players"));
        
    }
}
