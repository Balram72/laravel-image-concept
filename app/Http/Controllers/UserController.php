<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('file-upload', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $request->validate([
            'photo' => 'required|mimes:jpeg,png,jpg,gif,svg|max:3000',
        ]);

        $file = $request->file('photo');

        // $extesion = $file->getClientOriginalExtension();
        // return $extesion; //ex:- .png

        // $ext = $file->extension();
        // return $ext; //ex:- png

        // $hasName = $file->hashName();
        // return $hasName; //ex:- rename the image name -> xDCsAIa3jOwVOtQoIwaKnpZvULICK7gM8vSLDVvr.png

        // get the file type
        // $type = $file->getClientMimeType();
        // return $type; //ex:- image/png

        // check the file size
        // $size = $file->getSize();
        // return $size; //ex:- 3000

        // use the Public disk
        //$path = $request->file('photo')->store('images', 'public');
        // use the Local disk  
        //$path = $request->file('photo')->store('images', 'local');

        // Use the StorAs Method
        $FileName = time() . '-' . $file->getClientOriginalName();
        $path = $request->file('photo')->storeAs('images', $FileName, 'public');

        // Use the Move Method
        // $photo = $request->file('photo');
        // $fileName = time() . '-' . $photo->getClientOriginalName();
        // $path = $photo->move(public_path('storage/images'), $fileName);
        // User::create([
        //     'file_name' => $fileName
        // ]);

        User::create([
            'file_name' => $path
        ]);


        return redirect()->route('user.index')->with('status', 'User Image uploded Successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        return view('file-update', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $user = User::find($id);

        if ($request->hasFile('photo')) {


            $image_Path = public_path('storage/' . $user->file_name);
            if (file_exists($image_Path)) {
                unlink($image_Path);
            }

            $photo = $request->file('photo');
            $FileName = time() . '-' . $photo->getClientOriginalName();
            $path = $photo->storeAs('images', $FileName, 'public');

            $user->file_name = $path;
            $user->save();

            return redirect()->route('user.index')->with('status', 'User Image Updated Successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $user = User::find($id);

        $user->delete();
        $image_Path = public_path('storage/' . $user->file_name);
        if (file_exists($image_Path)) {
            unlink($image_Path);
        }

        return redirect()->route('user.index')->with('status', 'User Image Deleted Successfully.');
    }
}
