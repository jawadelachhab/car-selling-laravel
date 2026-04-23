<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        return view('cars.index');
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('cars.index')->with('success', 'Car created successfully!');
    }

    public function show($id)
    {
        return view('cars.show', ['id' => $id]);
    }

    public function edit($id)
    {
        return view('cars.edit', ['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('cars.index')->with('success', 'Car updated successfully!');
    }

    public function destroy($id)
    {
        return redirect()->route('cars.index')->with('success', 'Car deleted successfully!');
    }

    public function search($id)
    {
        return view('cars.search');
    }

}
