@extends('layouts.app')

@section('title', 'About Me')

@section('content')

<div style="background-color:#111; color:white; min-height:100vh; padding:40px; font-family:Arial, sans-serif; display:flex; justify-content:center; align-items:center;">

    <div style="max-width:800px; width:100%; text-align:center; background-color:#1a1a1a; padding:40px; border-radius:12px; box-shadow:0 0 20px rgba(255, 204, 0, 0.3);">

        <img src="{{ asset('img/j.jpeg') }}" 
             alt="Profile Image" 
             style="width:200px; height:auto; border-radius:12px; margin-bottom:20px; border:3px solid #ffcc00;">

        <h1 style="color:#ffcc00; font-size:36px; margin-bottom:20px;">
            🐝 About Me
        </h1>

        <p style="font-size:18px; line-height:1.6; margin-bottom:25px;">
            Hello! My name is 
            <span style="color:#ffcc00; font-weight:bold;">Jayden Faustino</span>. 
            a second year college of BSU-Bokod Campus, currently taking BSIT course. I'm a web developer and IT student passionate about creating web applications and blogs.
        </p>

        <p style="color:#ffcc00; font-weight:bold; margin-bottom:10px;">Hobbies:</p>

        <ul style="list-style:none; padding:0; margin-bottom:30px;">
            <li style="margin:8px 0;">🎸 Playing guitar</li>
            <li style="margin:8px 0;">🏐 Volleyball</li>
            <li style="margin:8px 0;">🎨 Drawing</li>
            <li style="margin:8px 0;">💃 Dancing</li>
            <li style="margin:8px 0;">🎵 Listening to 1800s and 1900s songs for comfort</li>
        </ul>

        <p style="font-size:16px;">
            Check out my 
            <a href="{{ route('blog') }}" 
               style="color:#ffcc00; font-weight:bold; text-decoration:none;">
               blog
            </a> 
            or 
            <a href="{{ route('contact') }}" 
               style="color:#ffcc00; font-weight:bold; text-decoration:none;">
               contact me
            </a> 
            for more info.
        </p>

    </div>

</div>

@endsection