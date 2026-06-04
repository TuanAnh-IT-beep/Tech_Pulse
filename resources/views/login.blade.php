@extends('layout.head')

<body class="min-h-screen flex items-center justify-center p-4 mountain-bg">

    <div class="bg-neutral-900/80 backdrop-blur-lg rounded-3xl p-12 w-full max-w-md shadow-2xl flex flex-col items-center">
        
        <h1 class="text-white text-6xl font-bold tracking-tight mb-12">Login</h1>

        <div class="w-full flex flex-col gap-y-6 mb-10">
            
            <input
            name="email"
                type="email" 
                placeholder="Enter your email" 
                class="w-full bg-transparent border-2 border-white/70 rounded-xl px-5 py-4 text-white text-lg placeholder-white/80 focus:border-white focus:ring-2 focus:ring-white/50 outline-none transition duration-150"
            >
            <input 
            name="password"
                type="password" 
                placeholder="Enter your password" 
                class="w-full bg-transparent border-2 border-white/70 rounded-xl px-5 py-4 text-white text-lg placeholder-white/80 focus:border-white focus:ring-2 focus:ring-white/50 outline-none transition duration-150"
            >
        </div>
        <button 
            type="submit" 
            class="w-full bg-white text-neutral-950 font-bold text-xl py-4 px-10 rounded-full hover:bg-neutral-200 transition duration-150 shadow-md active:scale-95"
        >
            Log in
        </button>

    </div>
</body>

