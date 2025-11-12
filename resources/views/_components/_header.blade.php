<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport">
    <title>{{ $title ?? "StayEase" }}</title>
    @vite(['resources/scss/app.scss', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navigation-user">
        <div class="left">
            <a href="/dashboard">Stay<span>Ease</span></a>
        </div>
        
        <div class="middle">
            <a href="/dashboard">Home</a>
            <a href="/rooms">Rooms</a>
            <a href="/bookings">Bookings</a>
        </div>
        
        <div class="right">
            <a href="/profile">Profile</a>
            <form action="/logout" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
    </nav>
</body>
</html>