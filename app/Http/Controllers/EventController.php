<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(){ // listar eventos
        $events = Event::orderBy('id','desc')->get();

        // return $events;
        return view('events.index', compact('events'));
    }
    
    public function create(){ // crear evento
        return view('events.create');
    }
    public function store(Request $request){ // guardar evento

        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'location' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'date' => 'required'
        ]);

        $event = new Event();
        Event::create($request->all());

        return redirect()->route('event.index');
    }

    public function edit(Event $event){ // editar evento
        $teams = Team::orderBy('id','desc')->get();
        return view('events.create',compact("event","teams"));
    }
    public function update(Event $event, Request $request){ // update info7 evento
        // $event = Event::find ($event);
        
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'location' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'date' => 'required'
        ]);

        $event->update($request->all());
        
        return redirect()->route('event.index');
    }
    

    public function destroy(Event $event){ // update info7 evento
        // $event = Event::find($event);
        $event->delete();
        return redirect()->route('event.index');
    }


    public function show(Event $event){ // mostrar evento
        // $event = Event::find($event);
        return view('events.event',[
            'event' => $event
        ]);
        
    }
}
