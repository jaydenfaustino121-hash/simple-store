@extends('layouts.app')
@section('title', $project['title'])
@section('content')

<div style="background-color:#111; color:white; min-height:100vh; padding:40px; font-family:Arial, sans-serif; max-width:900px; margin:0 auto;">

  
    <div style="margin-bottom:20px;">
        <a href="{{ route('projects') }}" style="color:#ffcc00; text-decoration:none;">← Back to Projects</a>
    </div>


    <h1 style="color:#ffcc00; margin-bottom:15px;">{{ $project['title'] }}</h1>

  >
    <div style="background:#1a1a1a; padding:15px; border-radius:10px; margin-bottom:20px; border:1px solid #ffcc00;">
        <p><strong>Year:</strong> {{ $project['year'] }}</p>
    </div>

    <h2 style="margin-top:20px; color:#ffcc00;">About This Project</h2>
    <p style="font-size:1.1rem; line-height:1.6; margin-bottom:20px;">{{ $project['details'] }}</p>

  
    <h2 style="margin-top:20px; color:#ffcc00;">Technologies Used</h2>
    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
        @foreach($project['technologies'] as $tech)
        <span style="background:#ffcc00; color:black; padding:0.5rem 1rem; border-radius:9999px; font-size:0.875rem;">{{ $tech }}</span>
        @endforeach
    </div>

  
    <div style="margin-top:30px;">
        <a href="{{ route('contact') }}" style="background:#ffcc00; color:black; padding:0.75rem 1.5rem; text-decoration:none; border-radius:6px; display:inline-block; font-weight:bold;">
            Get in Touch About This Project
        </a>
    </div>

</div>

@endsection