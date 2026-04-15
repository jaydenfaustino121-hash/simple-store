@extends('layouts.app')

@section('title', 'Home - My Portfolio')

@section('content')

<div style="background-color:#111; color:white; min-height:100vh; padding:40px; font-family:Arial, sans-serif; display:flex; flex-direction:column; justify-content:center; align-items:center;">

    <div style="max-width:800px; width:100%; text-align:center; background-color:#1a1a1a; padding:40px; border-radius:12px; box-shadow:0 0 20px rgba(255, 204, 0, 0.3);">
        
        <h1 style="color:#ffcc00; font-size:40px; margin-bottom:20px;">
            🐝 Welcome to My Portfolio
        </h1>

        <p style="font-size:18px; line-height:1.6; margin-bottom:40px;">
            Hello! My name is 
            <span style="color:#ffcc00; font-weight:bold;">Jayden Faustino</span>. 
            I'm a web developer passionate about creating amazing applications.
        </p>

        <nav>
            <ul style="list-style:none; padding:0; display:flex; flex-direction:column; align-items:center;">

                <li style="margin:15px 0;">
                    <a href="{{ route('about') }}" 
                       style="text-decoration:none; background-color:#ffcc00; color:black; padding:12px 25px; border-radius:8px; font-weight:bold; display:inline-block; width:250px; text-align:center;">
                       Learn more about me
                    </a>
                </li>

                <li style="margin:15px 0;">
                    <a href="{{ route('blog') }}" 
                       style="text-decoration:none; background-color:#ffcc00; color:black; padding:12px 25px; border-radius:8px; font-weight:bold; display:inline-block; width:250px; text-align:center;">
                       View My Blog
                    </a>
                </li>

                <li style="margin:15px 0;">
                    <a href="{{ route('contact') }}" 
                       style="text-decoration:none; background-color:#ffcc00; color:black; padding:12px 25px; border-radius:8px; font-weight:bold; display:inline-block; width:250px; text-align:center;">
                       Contact Me
                    </a>
                </li>

            </ul>
        </nav>

    </div>

</div>

@endsection