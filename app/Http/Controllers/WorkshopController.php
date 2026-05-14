<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function index()
    {
        $workshops = Workshop::paginate(10);
        return view('workshop.index', compact('workshops'));
    }

    public function create()
    {
        return view('workshop.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
             'capacity' => 'nullable|integer|min:1',
        ]);

        Workshop::create($request->all());
        return redirect()->route('workshops.index')->with('success', 'Workshop đã được tạo');
    }

    public function edit($id)
    {
        $workshop = Workshop::findOrFail($id);
        return view('workshop.edit', compact('workshop'));
    }

    public function update(Request $request, $id)
    {
        $workshop = Workshop::findOrFail($id);
        $workshop->update($request->all());
        return redirect()->route('workshops.index')->with('success', 'Workshop đã được cập nhật');
    }

    public function destroy($id)
    {
        Workshop::destroy($id);
        return redirect()->route('workshops.index')->with('success', 'Workshop đã được xóa');
    }
}