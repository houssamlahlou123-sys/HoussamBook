@extends('layouts.master')
@section('title', 'Home')
@section('content')

    <div class="div1">
        <div class="div2">
            <div class="l-div">
                <div class="profil-cont">
                    <img src="{{ isset(auth()->user()->picture) ? asset('images/' . auth()->user()->picture) : asset('images/user-placeholder.png') }}" alt="User Picture" class="rounded-circle" width="40" height="40">
                    <strong>{{auth()->user()->name }} </strong>
                </div>
                <div class="ligneP"> 
                    <hr>
                </div>
                <div class="list">
                    <ul class="nav-bar">
                        <li class="nav-item">Create Post</li>
                        <li class="nav-item">Your posts</li>
                        <li class="nav-item">Your saves</li>
                    </ul>
                </div>
                
            </div>
            <div class="c-div">
                <div class="postCreate">
                    <img src="{{ isset(auth()->user()->picture) ? asset('images/'.auth()->user()->picture):asset('images/user-placeholder.png') }}" alt="" width="40px" height="40px" >
                    <form action="{{ route('posts.form.post') }}" method="POST" class="form-create formText" enctype="multipart/form-data">
                        @csrf
                        <input type="text" class="form-control tx-inp" name="post" id="post" placeholder="What's on your mind {{auth()->user()->name}}" style="cursor: pointer;" readonly onclick='this.form.submit()' >
                    </form>
                    <form action="{{ route('posts.form.post') }}" method="POST" class="form-create">
                        @csrf
                        <input type="file"
                            name="image"
                            id="image"
                            accept="image/*"
                            class="d-none"
                            onchange="this.form.submit()">

                        <label for="image" style="cursor: pointer;" class="fs-4 text-success">
                            <i class="bi bi-file-earmark-image"></i>
                        </label>
                    </form>
                </div>
            
                <div class="posts">
                    
                    @foreach ($data as $post)
                        <x-postComponent :post="$post" />
                    @endforeach
                   
                </div>
            </div>
            <div class="r-div">
                <p>Role: {{ auth()->user()->role ?? 'Guest' }}</p>
            </div>

        </div>
    </div>
@endsection