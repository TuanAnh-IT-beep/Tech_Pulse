<header style="width: 100%; height: 80px; background-color: crimson; display: flex; align-items: center; justify-content: space-between; padding: 0 40px;">
    
    <div style="flex: 1; display: flex; justify-content: flex-start;">
        <h2 style="color: white; font-weight: bold; font-size: 1.5rem; margin: 0; font-family: sans-serif;">
            TECH PULSE
        </h2>
    </div>

    <div style="flex: 1; display: flex; justify-content: flex-end;">
        <div style="width: 50px; height: 50px; position: relative;">
            @guest
                <a href="{{ route('login') }}">Login</a>
            @endguest
        </div>
    </div>

</header>