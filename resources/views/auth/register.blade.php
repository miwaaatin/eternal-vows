<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us</title>
    <script src="https://cdn.tailwindcss.com"></script>
                                    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        html { font-size: 14px !important; }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #fce4ec !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25' viewBox='0 0 1600 800'%3E%3Cpath fill='%23f8bbd0' d='M0 800V0c400 0 400 300 800 300s400-300 800-300v800H0z'/%3E%3Cpath fill='%23f48fb1' d='M0 800V200c400 0 400 300 800 300s400-300 800-300v600H0z'/%3E%3Cpath fill='%23f06292' d='M0 800V400c400 0 400 300 800 300s400-300 800-300v400H0z'/%3E%3C/svg%3E") !important;
            background-attachment: fixed !important;
            background-size: cover !important;
            color: #8c425e !important;
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, .font-serif, .font-black, .font-extrabold {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 800 !important;
            letter-spacing: -0.02em;
            color: #d45d82 !important;
        }
        
        .sidebar-pink { 
            background: rgba(255, 230, 238, 0.85) !important; 
            backdrop-filter: blur(20px) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.5) !important;
            border-radius: 0 2rem 2rem 0 !important;
            box-shadow: 10px 0 40px rgba(248, 165, 185, 0.2) !important;
        }
        .sidebar-pink nav a {
            color: #a85472 !important;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 1.15rem;
            padding: 0.75rem 1.5rem;
            border-radius: 1rem;
            transition: all 0.3s ease;
            text-decoration: none !important;
            border:none !important;
            letter-spacing: 0;
            text-transform: none;
            margin-bottom: 0.25rem;
        }
        .sidebar-pink nav a:hover, .sidebar-pink nav a.opacity-100 {
            color: #ffffff !important;
            background: #d45d82 !important;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(212, 93, 130, 0.3) !important;
            opacity: 1 !important;
        }

        .card-pink, .listing-card { 
            background: rgba(255, 245, 248, 0.95) !important; 
            backdrop-filter: blur(15px) !important;
            border: 2px solid rgba(248, 165, 185, 0.4) !important;
            border-radius: 2rem !important; 
            box-shadow: 0 10px 40px rgba(248, 165, 185, 0.15) !important;
            color: #8c425e !important;
            padding: 2rem !important;
        }
        
        .category-box { 
            background: rgba(255, 245, 248, 0.95) !important; 
            border: 2px solid rgba(248, 165, 185, 0.4) !important; 
            border-radius: 1.5rem !important; 
            color: #a85472 !important; 
            display: flex; align-items: center; justify-content: center; height: 120px; transition: all 0.4s ease; 
            font-weight: 700;
            font-size: 1.1rem;
        }
        .category-box:hover { 
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(248, 165, 185, 0.3) !important;
            background: #ffffff !important;
            border-color: #d45d82 !important;
            color: #d45d82 !important;
        }

        .text-white { color: inherit !important; }
        
        tr.bg-white\/10 { background: rgba(255, 255, 255, 0.7) !important; color: #8c425e !important; border: 1px solid rgba(248, 165, 185, 0.5); border-radius: 1rem;}
        tr.bg-white\/10:hover { background: #ffffff !important; }
        td.text-white { color: #8c425e !important; font-family: 'Poppins', sans-serif; font-size: 0.95rem; }

        .text-\[\#f8a5b9\], .text-\[\#f7adb9\], .text-label-pink, .text-pink-600 { color: #d45d82 !important; }
        .text-pink-300, .text-pink-700 { color: #a85472 !important; }
        .text-input-dark { color: #8c425e !important; }
        .bg-input-soft, .bg-\[\#fcdde5\] { background-color: rgba(255, 255, 255, 0.8) !important; border: 2px solid #f8a5b9 !important; border-radius: 1rem !important; }
        
        .bg-\[\#f8b4bc\], .bg-\[\#f8c6d3\], .bg-\[\#f8a5b9\] { background-color: #ffffff !important; color: #d45d82 !important; border: 2px solid #f8a5b9 !important; }
        .border-\[\#f8b4bc\] { border-color: #d45d82 !important; }
        
        .btn-main-pink, .btn-primary, .btn-outline { 
            background-color: transparent !important; 
            color: #d45d82 !important; 
            border: 2px solid #d45d82 !important; 
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 700 !important;
            font-size: 0.9rem;
            font-family: 'Poppins', sans-serif;
            border-radius: 9999px !important;
            padding: 0.75rem 2rem;
            display: inline-block;
            text-align: center;
        }
        .btn-main-pink:hover, .btn-primary:hover, .btn-outline:hover { 
            background-color: #d45d82 !important; 
            color: white !important; 
            transform: translateY(-2px) !important; 
            box-shadow: 0 10px 20px rgba(212, 93, 130, 0.3) !important;
        }

        /* Status colors strictly explicitly defined */
        .bg-\[\#00c853\], .bg-green-500 { background-color: #4ade80 !important; color: #064e3b !important; border:none !important; }
        .bg-yellow-400 { background-color: #fde047 !important; color: #713f12 !important; border:none !important; }
        .bg-red-400, .bg-\[\#f87171\] { background-color: #f87171 !important; color: #450a0a !important; border:none !important; }
        
        .bg-\[\#ffeb3b\] { background-color: #fde047 !important; color: #713f12 !important; border:none; }
        
        /* Auth layout container fixes */
        .bg-\[\#fff5f5\]\/90, .bg-\[\#fff5f5\]\/80 {
            background: rgba(255, 245, 248, 0.95) !important; 
            backdrop-filter: blur(25px) !important;
            border: 2px solid rgba(248, 165, 185, 0.4) !important;
            border-radius: 3rem !important; 
            box-shadow: 0 20px 60px rgba(248, 165, 185, 0.25) !important;
        }

        input:focus, select:focus, textarea:focus { 
            outline: none !important; 
            box-shadow: 0 0 0 3px rgba(248, 165, 185, 0.4) !important; 
            border-color: #d45d82 !important;
        }
        input, select, textarea {
            border: 2px solid rgba(248, 165, 185, 0.5) !important;
            background: rgba(255, 255, 255, 0.9) !important;
            color: #8c425e !important;
            border-radius: 1rem !important;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            padding: 0.75rem 1.25rem !important;
        }
        input::placeholder, textarea::placeholder { color: #d4a5ae !important; font-weight: 400; }

        .uppercase { letter-spacing: 0.05em; }
        dialog::backdrop { background: rgba(253, 251, 247, 0.8); backdrop-filter: blur(5px); }
        
        /* Fixing bubbly radius that was mangled */
        .rounded { border-radius: 2rem !important; }
        /* Keep pure rounded parts intact if specifically targeted */
        .rounded-full { border-radius: 9999px !important; }
    
        /* Active Category Pills */
        .pill-active, .pill-active * {
            background-color: #d45d82 !important;
            color: #ffffff !important;
            border-color: #d45d82 !important;
            box-shadow: 0 4px 15px rgba(212, 93, 130, 0.4) !important;
        }
        .pill-inactive {
            background-color: #ffffff !important;
            color: #d45d82 !important;
            border-color: #f8a5b9 !important;
        }
    </style>








    <script>
        function toggleWeddingDate() {
            var role = document.querySelector('input[name="role"]:checked').value;
            var container = document.getElementById('wedding_date_container');
            var input = document.getElementById('wedding_date');
            if (role === 'vendor') {
                container.style.display = 'none';
                input.required = false;
            } else {
                container.style.display = 'block';
                input.required = true;
            }
        }
    </script>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-[450px] bg-[#fff5f5]/80 backdrop-blur-md p-10 rounded-[3.5rem] border border-pink-100 shadow-2xl">
        
        <h2 class="text-4xl font-extrabold text-center text-[#f8a5b9] mb-8">Join Us</h2>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-[#f8a5b9] text-lg font-bold mb-1 ml-4">Full Name</label>
                <div class="bg-[#fcdde5] rounded-full p-1">
                    <input type="text" name="name" required 
                        class="w-full bg-transparent px-6 py-3 rounded-full border-none focus:ring-0 text-pink-700 placeholder-pink-300"
                        placeholder="Your name">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-[#f8a5b9] text-lg font-bold mb-1 ml-4">Email Address</label>
                <div class="bg-[#fcdde5] rounded-full p-1">
                    <input type="email" name="email" required 
                        class="w-full bg-transparent px-6 py-3 rounded-full border-none focus:ring-0 text-pink-700 placeholder-pink-300"
                        placeholder="Email">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-[#f8a5b9] text-lg font-bold mb-1 ml-4">Account Type</label>
                <div class="flex gap-4 ml-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="role" value="user" class="text-pink-500 focus:ring-pink-400" checked onchange="toggleWeddingDate()">
                        <span class="ml-2 text-pink-700 font-bold">User (Bride/Groom)</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="role" value="vendor" class="text-pink-500 focus:ring-pink-400" onchange="toggleWeddingDate()">
                        <span class="ml-2 text-pink-700 font-bold">Vendor</span>
                    </label>
                </div>
            </div>

            <div class="mb-4" id="wedding_date_container">
                <label class="block text-[#f8a5b9] text-lg font-bold mb-1 ml-4">Wedding Date</label>
                <div class="bg-[#fcdde5] rounded-full p-1">
                    <input type="date" name="wedding_date" id="wedding_date" required 
                        class="w-full bg-transparent px-6 py-3 rounded-full border-none focus:ring-0 text-pink-700">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-[#f8a5b9] text-lg font-bold mb-1 ml-4">Password</label>
                <div class="bg-[#fcdde5] rounded-full p-1">
                    <input type="password" name="password" required 
                        class="w-full bg-transparent px-6 py-3 rounded-full border-none focus:ring-0 text-pink-700"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-[#f8a5b9] text-lg font-bold mb-1 ml-4">Confirm Password</label>
                <div class="bg-[#fcdde5] rounded-full p-1">
                    <input type="password" name="password_confirmation" required 
                        class="w-full bg-transparent px-6 py-3 rounded-full border-none focus:ring-0 text-pink-700"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="flex justify-center">
                <button type="submit" 
                    class="w-full py-4 bg-[#f8a5b9] hover:bg-[#f48fb1] text-white text-xl font-black rounded-full transition-all transform hover:scale-[1.02] shadow-lg">
                    Register
                </button>
            </div>

            <p class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-[#f8a5b9] font-bold hover:underline">Already have an account? Log In</a>
            </p>
        </form>
    </div>

</body>
</html>








