@extends('layouts.app')
@section('title', 'My Blog')

@section('content')

<div style="background-color:#111; color:white; min-height:100vh; padding:40px; font-family:Arial, sans-serif; display:flex; flex-direction:column; align-items:center;">

    <div style="max-width:1100px; width:100%; background-color:#1a1a1a; padding:40px; border-radius:12px; box-shadow:0 0 20px rgba(255, 204, 0, 0.3);">

        <h1 style="text-align:center; margin-bottom:40px; color:#ffcc00; font-size:36px;">
            🐝 Jayden’s Blog
        </h1>

        <div style="display:flex; flex-wrap:wrap; gap:25px; justify-content:center;">

       
            <div style="border:2px solid #ffcc00; border-radius:12px; padding:20px; width:300px; background-color:#111; color:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.4);">
                <h3 style="margin-bottom:10px; color:#ffcc00;">My Journey as a BSIT Student</h3>
                <small style="color:#ccc;">By Jayden Faustino | Feb 28, 2026</small>
                <p style="margin:15px 0; line-height:1.5;">
                    Being a second-year BSIT student taught me that coding is not just about syntax, but about patience, logic, and creativity. Every project is a chance to learn something new.
                </p>
                <a href="#" style="color:#ffcc00; font-weight:bold; text-decoration:none;">Read More →</a>
            </div>

            <div style="border:2px solid #ffcc00; border-radius:12px; padding:20px; width:300px; background-color:#111; color:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.4);">
                <h3 style="margin-bottom:10px; color:#ffcc00;">Why I Love Designing Jerseys</h3>
                <small style="color:#ccc;">By Jayden Faustino | Feb 25, 2026</small>
                <p style="margin:15px 0; line-height:1.5;">
                    Designing jerseys lets me mix creativity with tech skills. It’s fun to see how colors, patterns, and style can represent teamwork and personality.
                </p>
                <a href="#" style="color:#ffcc00; font-weight:bold; text-decoration:none;">Read More →</a>
            </div>

            <div style="border:2px solid #ffcc00; border-radius:12px; padding:20px; width:300px; background-color:#111; color:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.4);">
                <h3 style="margin-bottom:10px; color:#ffcc00;">Guitar, Volleyball, and Balance in Life</h3>
                <small style="color:#ccc;">By Jayden Faustino | Feb 20, 2026</small>
                <p style="margin:15px 0; line-height:1.5;">
                    Life can be stressful as a student. Playing guitar and volleyball keeps me balanced, energized, and inspired to tackle challenges with a fresh mind.
                </p>
                <a href="#" style="color:#ffcc00; font-weight:bold; text-decoration:none;">Read More →</a>
            </div>

            <div style="border:2px solid #ffcc00; border-radius:12px; padding:20px; width:300px; background-color:#111; color:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.4);">
                <h3 style="margin-bottom:10px; color:#ffcc00;">Why 1800s Music Feels Different</h3>
                <small style="color:#ccc;">By Jayden Faustino | Feb 18, 2026</small>
                <p style="margin:15px 0; line-height:1.5;">
                    Listening to old classical music is calming. It’s timeless and raw, helping me focus, reflect, and even find inspiration for coding and design projects.
                </p>
                <a href="#" style="color:#ffcc00; font-weight:bold; text-decoration:none;">Read More →</a>
            </div>

        </div>

        <div style="text-align:center; margin-top:40px;">
            <a href="{{ route('contact') }}" 
               style="background-color:#ffcc00; color:black; font-weight:bold; text-decoration:none; padding:12px 25px; border-radius:8px; display:inline-block;">
               Get in Touch
            </a>
        </div>

    </div>

</div>

@endsection