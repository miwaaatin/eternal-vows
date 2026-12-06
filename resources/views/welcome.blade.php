<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eternal Vows | Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        html { font-size: 14px !important; }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #fce4ec !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25' viewBox='0 0 1600 800'%3E%3Cpath fill='%23f8bbd0' d='M0 800V0c400 0 400 300 800 300s400-300 800-300v800H0z'/%3E%3Cpath fill='%23f48fb1' d='M0 800V200c400 0 400 300 800 300s400-300 800-300v600H0z'/%3E%3Cpath fill='%23f06292' d='M0 800V400c400 0 400 300 800 300s400-300 800-300v400H0z'/%3E%3C/svg%3E") !important;
            background-attachment: fixed !important;
            background-size: cover !important;
            color: #8c425e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        h1, .font-serif, .font-black {
            font-weight: 800 !important;
            letter-spacing: -0.02em;
            color: #d45d82 !important;
        }
        
        .glass-card { 
            background: rgba(255, 245, 248, 0.9) !important; 
            backdrop-filter: blur(25px) !important;
            border: 2px solid rgba(248, 165, 185, 0.4) !important;
            border-radius: 3rem !important; 
            box-shadow: 0 20px 60px rgba(248, 165, 185, 0.25) !important;
            z-index: 10;
            padding: 4rem;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }

        .btn-outline {
            border: 2px solid #d45d82;
            color: #d45d82;
            background: transparent;
            transition: all 0.3s ease; 
            display: inline-block;
            padding: 1rem 3rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.9rem;
            border-radius: 9999px;
            box-shadow: 0 4px 10px rgba(248, 165, 185, 0.1);
        }
        .btn-outline:hover {
            background: #d45d82;
            color: white;
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(212, 93, 130, 0.3);
        }
    </style>
</head>
<body>

    <div class="glass-card flex flex-col items-center">
        <!-- Made the logo significantly larger per requested -->
        <div class="bg-white rounded-[2rem] p-6 mb-6 shadow-sm border border-[#f8a5b9]">
            <img src="{{ asset('images/logo.jpg') }}" alt="Eternal Vows" class="w-48 h-48 object-contain hidden sm:block">
        </div>
        
        <h1 class="text-5xl md:text-6xl font-black mb-4">Eternal Vows</h1>
        
        <!-- Updated font colors to strictly use variations of pink rather than black or gray -->
        <p class="text-xl text-[#a85472] mb-12 font-medium leading-relaxed">
            Elegantly plan, seamlessly organize, and beautifully cherish every moment in style.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-outline">Go to Summary</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline">Sign In</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-outline">Register Here</a>
                @endif
            @endauth
        </div>
    </div>
</body>
</html>
