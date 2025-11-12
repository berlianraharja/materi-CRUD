<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\models\student;
class studentcontroller extends Controller
{
 
    public function index()
    {
        $student = student::all();
        return view('student.view',compact('student'));
    }


    public function create()
    {
        return view ('student.create');
    }

    public function store(Request $request)
    {
        $request -> validate( [
            'nim' => 'required',
            'name' => 'required',
            'gender' => 'required',
            'domisili' => 'required',
            'angkatan' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required'
        ]);
        student::create($request ->all());
        return redirect()->route('dashboard')->with('success','data mahasiswa berhasil di tambahkan');
    }


    public function show(string $id)
    {
        $student = student::findOrFail($id);
        return view ('student.edit',compact('student'));
    }


    public function edit(string $id)
    {
        $student = student::findOrFail($id);
        return view ('student.edit',compact('student'));
    }

    

    public function update(Request $request, string $id)
    {
        $student = student::findOrFail($id);
        $request -> validate([
            'nim' => 'required',
            'name' => 'required',
            'gender' => 'required',
            'domisili' => 'required',
            'angkatan' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required'

        ]);
        $student ->update($request->all());
 
        return redirect()->route('dashboard')->with('success','data mahasiswa berhasil di tambahkan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student =student::findOrFail($id);
        $student ->delete();
        return redirect()->route('dashboard')->with('success','data mahasiswa berhasil di input');
    }
}
