<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageRequest;
use App\Http\Requests\ProfileFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\Profile;
use App\Models\Post;
use App\Http\Requests\ChangePasswordRequest;

class BookController extends Controller
{
    public function index()
    {
        $data = Post::latest()->get();

        return view('book.index',compact('data'));
    }

    public function profile()
    {
        return view('book.profile');
    }

    public function updateProfile(Request $request, ProfileFormRequest $formRequest)
    {
        $validationData = $formRequest->validated();
        $user = Auth::user();
        $user->update($validationData);

        return back()->with('successModification', 'Profile updated successfully.');
    }

    public function updateProfileImage(Request $request, ImageRequest $formRequest)
    {
        $user = Auth::user();
        if ($formRequest->hasFile('picture')) {
            $image = $formRequest->file('picture');
            $imageName = $image->hashName();
            $image->move(public_path('images'), $imageName);
            $user->picture = $imageName;
            $user->save();
        }

        return back()->with('successModification', 'Profile image updated successfully.');
    }

    public function showChangePasswordForm()
    {
        return view('book.changePassword');
    }

    public function changePassword(ChangePasswordRequest $formRequest){
        $validationData = $formRequest->validated();
        $user = Auth::user();
        if (!Hash::check($validationData['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ]);
        }
    
        $user->password = Hash::make($validationData['password']);
        $user->save();
        
        return back()->with('successModification', 'Password changed successfully.');
        
    }
    public function resend(){
        
    }
}
