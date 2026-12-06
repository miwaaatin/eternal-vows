<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard</title>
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








</head>

<body class="flex min-h-screen">

    <aside class="w-72 sidebar-pink m-4 flex flex-col p-10 shadow-lg fixed h-[calc(100vh-2rem)] z-10">
    <div class="mb-10 flex justify-center bg-white rounded-[2rem] p-4 shadow-md border border-pink-200">
        <img src="{{ asset('images/logo.jpg') }}" alt="Eternal Vows" class="w-40 h-40 object-contain">
    </div>
        <nav class="flex flex-col gap-8 text-white text-2xl font-black mt-10">
            <a href="{{ route('vendor.dashboard.index') }}"
                class="{{ request()->routeIs('vendor.dashboard.index') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
                Dashboard
            </a>
            
            <a href="{{ route('directory.index') }}" class="opacity-70 hover:opacity-100 transition">
                Vendor Directory
            </a>
        </nav>
    </aside>

    <div class="flex-1 relative p-12 ml-80">

        <div class="absolute top-10 right-12">
            <a href="{{ route('profile.edit') }}"
                class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md hover:scale-110 transition border border-pink-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#f8a5b9]" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </a>
        </div>

        <header class="mb-12">
            <h1 class="text-5xl font-black text-[#f8a5b9] mb-4 uppercase">
                Vendor Dashboard
            </h1>
            <p class="text-xl text-pink-300 font-bold mb-10">
                Welcome, {{ Auth::user()->name }}
            </p>
        </header>

        @if(session('success'))
            <div class="mb-6 card-pink p-4 flex items-center justify-center font-bold">
                {{ session('success') }}
            </div>
        @endif

        <div class="max-w-7xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-black">Your Listings</h2>
                <a href="{{ route('vendor.dashboard.create') }}"
                    class="bg-[#f8b4bc] text-white px-6 py-3 rounded-full font-bold hover:bg-pink-400 transition shadow-md">
                    + Create New Listing
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-start">
                @forelse($listings as $listing)
                    <div class="card-pink p-8 shadow-sm flex flex-col self-start">
                        <div>
                            @if(is_array($listing->images) && count($listing->images) > 0)
                                <a href="{{ asset('storage/' . $listing->images[0]) }}" target="_blank" class="block overflow-hidden rounded-3xl mb-4 shadow-inner">
                                    <img src="{{ asset('storage/' . $listing->images[0]) }}" class="w-full h-52 object-cover transition-transform duration-300 hover:scale-105">
                                </a>
                            @else
                                <div class="h-52 w-full mb-4 rounded-3xl bg-white/20 flex items-center justify-center font-bold text-pink-100 shadow-inner">
                                    No Images
                                </div>
                            @endif
                            <div class="text-sm uppercase tracking-widest opacity-80 mb-2">{{ $listing->category }}</div>
                            <h3 class="text-2xl font-black mb-4">{{ $listing->company_name }}</h3>
                            @if($listing->state)
                                <p class="text-lg mb-2">Location: {{ is_array($listing->state) ? implode(', ', $listing->state) : $listing->state }}</p>
                            @endif
                            @if($listing->price_range)
                                <p class="text-lg mb-2">Price: {{ $listing->price_range }}</p>
                            @endif
                            @if($listing->contact)
                                <p class="text-lg opacity-90 mb-2">
                                    Contact: 
                                    @if($listing->whatsapp_url)
                                        <a href="{{ $listing->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="text-[#d45d82] underline">
                                            {{ $listing->contact }}
                                        </a>
                                    @else
                                        {{ $listing->contact }}
                                    @endif
                                </p>
                            @endif
                            @if($listing->social_media)
                                <p class="text-lg opacity-90 mb-4">
                                    Social: 
                                    @if($listing->social_media_link)
                                        <a href="{{ $listing->social_media_link }}" target="_blank" rel="noopener noreferrer" class="text-[#d45d82] underline">
                                            {{ $listing->social_media }}
                                        </a>
                                    @else
                                        {{ $listing->social_media }}
                                    @endif
                                </p>
                            @endif
                            @if($listing->description)
                                <div class="mt-4 mb-2">
                                    <p class="text-xl font-black text-[#d45d82] mb-2">Description:</p>
                                    <div class="bg-white/50 backdrop-blur-md p-4 rounded-2xl text-input-dark font-medium shadow-inner border border-pink-100 whitespace-pre-wrap">{{ trim($listing->description) }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="flex gap-4 mt-6">
                            <a href="{{ route('vendor.dashboard.edit', $listing->id) }}"
                                class="flex-1 text-center bg-white text-[#f8b4bc] font-bold py-2 rounded-full hover:bg-pink-50 transition">Edit</a>
                            <form action="{{ route('vendor.dashboard.destroy', $listing->id) }}" method="POST"
                                class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full bg-red-400 text-white font-bold py-2 rounded-full hover:bg-red-500 transition"
                                    onclick="return confirm('Are you sure you want to delete this listing?')">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full card-pink p-10 flex flex-col items-center justify-center h-64 text-center">
                        <p class="text-2xl font-black mb-4">No listings yet.</p>
                        <p class="text-xl">Create your first listing to appear in the directory!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</body>

</html>

