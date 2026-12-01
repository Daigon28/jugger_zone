<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function index(){ // listar jugador
        $players = Player::orderBy('id','desc')->get();

        // return $players;
        return view('players.index', compact('players'));
    }
    
    public function create(){ // crear jugador
        $teams = Team::orderBy('id','desc')->get();

        return view('players.create',compact('teams'));
    }
    public function store(Request $request){ // guardar jugador


        // 1. Validar los datos del formulario
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|string|max:255|unique:players,slug',
            'team_id' => 'nullable',
            'roles' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp',
            'since' => 'required|string'
        ]);
        

        
        if ($request->hasFile('photo')) {
            // Guarda la imagen en storage/app/public/uploads y retorna la ruta relativa
            $imagePath = $request->file('photo')->store('uploads', 'public');
            
            // Sobrescribimos el valor de 'photo' en el array validado con la ruta del archivo
            $validated['photo'] = $imagePath;
        }
    

        // 3. Crear el registro en la base de datos de un solo golpe
        Player::create($validated);

        return redirect()->route('player.index');
    }

    public function edit(Player $player){ // editar jugador
        $team = Team::find($player->id)->get();
        $teams = Team::orderBy('id','desc')->get();
        return view('players.create',compact("player","teams","team"));
    }
    public function update(Request $request, Player $player){ // update info7 jugador
        // $player = Team::find ($player);
        
        
        $validated = $request->validate([
            'name'      => 'required',
            'slug'      => 'required|string|max:255',
            'team_id' => 'nullable',
            'roles'     => 'required',
            'photo'     => 'image|mimes:jpeg,png,jpg,webp',
            'since'     => 'required|string'
        ]);

        // 2. Manejar la subida de la imagen
        if ($request->hasFile('image')) {
            
            // Opcional: Borrar la imagen vieja del servidor si existe para no acumular basura
            if ($player->image && Storage::disk('public')->exists($player->image)) {
                Storage::disk('public')->delete($player->image);
            }

            // Guarda la imagen en storage/app/public/uploads y retorna la ruta relativa
            $imagePath = $request->file('image')->store('uploads', 'public');
            
            // Sobrescribimos el valor de 'image' en el array validado con la ruta del archivo
            $validated['image'] = $imagePath;
        }
        
        if ($request->hasFile('logo')) {
            
            // Opcional: Borrar la imagen vieja del servidor si existe para no acumular basura
            if ($player->logo && Storage::disk('public')->exists($player->logo)) {
                Storage::disk('public')->delete($player->logo);
            }
            
            // Guarda la imagen en storage/app/public/uploads y retorna la ruta relativa
            $imagePath = $request->file('logo')->store('uploads', 'public');
            
            // Sobrescribimos el valor de 'logo' en el array validado con la ruta del archivo
            $validated['logo'] = $imagePath;
        }

        $player->update($request->all());
        
        return redirect()->route('player.index');
    }
    

    public function destroy(Player $player){ // update info7 jugador
        // $player = Team::find($player);
        $player->delete();
        return redirect()->route('player.index');
    }


    public function show(Player $player){ // mostrar jugador
        // $player = Team::find($player);
        return view('players.player',[
            'player' => $player
        ]);
        
    }
}
