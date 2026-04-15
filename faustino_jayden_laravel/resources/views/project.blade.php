@extends('layouts.app')
@section('title', 'My Projects')
@section('content')

<div style="background-color:#111; color:white; min-height:100vh; padding:40px; font-family:Arial, sans-serif; display:flex; flex-direction:column; align-items:center;">
    <h1 style="color:#ffcc00; text-align:center; margin-bottom:30px;">🐝 My Projects</h1>

    <div style="display:flex; flex-wrap:wrap; gap:25px; justify-content:center; max-width:1100px; width:100%;">
        @foreach($projects as $project)
        <div style="border:2px solid #ffcc00; border-radius:12px; padding:20px; width:300px; background-color:#1a1a1a; color:white; box-shadow:0 4px 10px rgba(255,204,0,0.2); transition: transform 0.2s;"
             onmouseover="this.style.transform='scale(1.03)';"
             onmouseout="this.style.transform='scale(1)';">
            <h3 style="margin-bottom:10px;">
                <a href="{{ route('project.show', $project['id']) }}" style="color:#ffcc00; text-decoration:none;">
                    {{ $project['title'] }}
                </a>
            </h3>
            <p>{{ $project['description'] }}</p>
            <a href="{{ route('project.show', $project['id']) }}" style="color:#ffcc00; text-decoration:underline; font-weight:bold;">
                View Details →
            </a>
        </div>
        @endforeach
    </div>
</div>

@endsection