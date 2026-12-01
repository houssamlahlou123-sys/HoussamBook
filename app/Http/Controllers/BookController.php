<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageRequest;
use App\Http\Requests\ProfileFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index()
    {
        return view('book.index');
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
}
