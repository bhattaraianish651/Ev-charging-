<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;



class StationController extends Controller
{
     public function index() {
        $stations = Station::latest()->paginate(10);
        return view('admin.stations.index', compact('stations'));
    }

    public function create() {
        return view('admin.stations.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'location' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'charger_type' => ['required', 'in:AC,DC'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'boolean'],
            'image' => ['nullable','image','mimes:jpeg,png,jpg,gif','max:2048'],
        ], [
            'name.regex' => 'Name must contain only letters and spaces.',
            'location.regex' => 'Location must contain only letters and spaces.',
            'capacity.integer' => 'Capacity must be a number.',
            'capacity.min' => 'Capacity must be a positive number.',
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/stations'), $imageName);
            $data['image'] = $imageName;
        }

        Station::create($data);

       // return redirect()->route('admin.stations.index')->with('success','Station added successfully.');
        toastr()->timeOut(5000)->closeButton()->addSuccess('Station Added Successfully');
      
         return redirect()->route('admin.stations.index');

    }

    public function edit($id){
        $station = Station::findOrFail($id);
        return view('admin.stations.edit', compact('station'));
    }

    public function update(Request $request, $id){
        $station = Station::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'location' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'charger_type' => ['required', 'in:AC,DC'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'boolean'],
            'image' => ['nullable','image','mimes:jpeg,png,jpg,gif','max:2048'],
        ], [
            'name.regex' => 'Name must contain only letters and spaces.',
            'location.regex' => 'Location must contain only letters and spaces.',
            'capacity.integer' => 'Capacity must be a number.',
            'capacity.min' => 'Capacity must be a positive number.',
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            if($station->image && file_exists(public_path('uploads/stations/'.$station->image))){
                unlink(public_path('uploads/stations/'.$station->image));
            }
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/stations'), $imageName);
            $data['image'] = $imageName;
        }

        $station->update($data);

        toastr()->timeOut(5000)->closeButton()->addSuccess('Station Updated Successfully');
        
         return redirect()->route('admin.stations.index');
    }

    public function destroy($id){
        $station = Station::findOrFail($id);
        if($station->image && file_exists(public_path('uploads/stations/'.$station->image))){
            unlink(public_path('uploads/stations/'.$station->image));
        }
        $station->delete();

        toastr()->timeOut(5000)->closeButton()->addSuccess('Station Deleted Successfully Successfully');
         return redirect()->route('admin.stations.index');
    }
    public function home()
{
    $stations = Station::latest()->take(6)->get(); // केवल 6 वटा Featured स्टेशन
    return view('home', compact('stations'));
}

    
}


   
    
    
    
    