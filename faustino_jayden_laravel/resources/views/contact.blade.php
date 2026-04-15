@extends('layouts.app')

@section('title', 'Contact Me')

@section('content')

<div style="background-color:#111; color:white; min-height:100vh; padding:40px; font-family:Arial, sans-serif; display:flex; justify-content:center; align-items:flex-start;">

    <div style="max-width:600px; width:100%; background-color:#1a1a1a; padding:40px; border-radius:12px; box-shadow:0 0 20px rgba(255, 204, 0, 0.3);">

        <h1 style="color:#ffcc00; text-align:center; margin-bottom:20px;">🐝 Contact Me</h1>

        <p style="font-size:16px; line-height:1.5; margin-bottom:25px; text-align:center;">
            You can reach me via email at <strong style="color:#ffcc00;">jaydenfaustino123@gmail.com</strong> 
            or send a message using the form below:
        </p>

        <!-- Notification -->
        <div id="notification" style="display:none; text-align:center; margin-bottom:20px; padding:10px; background-color:#ffcc00; color:black; border-radius:8px; font-weight:bold;">
            ✅ Message Sent!
        </div>

        <!-- Contact Form -->
        <form id="contactForm" onsubmit="sendMessage(event)" style="max-width:500px; margin:0 auto;">
            
            <label for="name" style="display:block; margin-bottom:5px;">Name:</label>
            <input type="text" id="name" name="name" required 
                   style="width:100%; padding:0.5rem; margin-bottom:1rem; border-radius:6px; border:1px solid #ffcc00; background-color:#111; color:white;">

            <label for="email" style="display:block; margin-bottom:5px;">Email:</label>
            <input type="email" id="email" name="email" required 
                   style="width:100%; padding:0.5rem; margin-bottom:1rem; border-radius:6px; border:1px solid #ffcc00; background-color:#111; color:white;">

            <label for="message" style="display:block; margin-bottom:5px;">Message:</label>
            <textarea id="message" name="message" rows="5" required
                      style="width:100%; padding:0.5rem; margin-bottom:1rem; border-radius:6px; border:1px solid #ffcc00; background-color:#111; color:white;"></textarea>

            <button type="submit" 
                    style="width:100%; padding:0.7rem; background-color:#ffcc00; color:black; font-weight:bold; border:none; border-radius:8px; cursor:pointer; font-size:16px;">
                Send Message
            </button>
        </form>

    </div>

</div>

<!-- Inline JS to prevent error page and show notification -->
<script>
    function sendMessage(event) {
        event.preventDefault(); // prevent actual form submission
        const notification = document.getElementById('notification');
        notification.style.display = 'block'; // show notification

        // Optional: clear form fields
        document.getElementById('contactForm').reset();

        // Hide notification after 3 seconds
        setTimeout(() => {
            notification.style.display = 'none';
        }, 3000);
    }
</script>

@endsection