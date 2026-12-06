<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Directory</title>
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
        @if(Auth::check() && Auth::user()->role === 'vendor')
            <a href="{{ route('vendor.dashboard.index') }}" 
               class="opacity-70 hover:opacity-100 transition">
               Dashboard
            </a>
            
            <a href="{{ route('directory.index') }}" 
               class="{{ request()->routeIs('directory.*') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
               Vendor Directory
            </a>
        @elseif(Auth::check() && Auth::user()->role === 'user')
            <a href="{{ route('dashboard') }}" 
               class="opacity-70 hover:opacity-100 transition">
               Dashboard
            </a>
            
            <a href="{{ route('checklist.index') }}" 
               class="opacity-70 hover:opacity-100 transition">
               Checklist Tracker
            </a>
            <a href="{{ route('budget.index') }}" 
               class="opacity-70 hover:opacity-100 transition">
               Budget Tracker
            </a>
            <a href="{{ route('guests.index') }}" 
               class="opacity-70 hover:opacity-100 transition">
               Guest List
            </a>
            <a href="{{ route('directory.index') }}" 
               class="{{ request()->routeIs('directory.*') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
               Vendor Directory
            </a>
        @elseif(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard.index') }}" 
               class="opacity-70 hover:opacity-100 transition">
               Manage Listings
            </a>
            <a href="{{ route('directory.index') }}" 
               class="{{ request()->routeIs('directory.*') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
               Vendor Directory
            </a>
        @else
            <a href="{{ route('login') }}" class="opacity-70 hover:opacity-100 transition">Login</a>
            <a href="{{ route('register') }}" class="opacity-70 hover:opacity-100 transition">Register</a>
            <a href="{{ route('directory.index') }}" class="opacity-100 underline decoration-4 underline-offset-8 transition">Vendor Directory</a>
        @endif
    </nav>
</aside>

<div class="flex-1 relative p-12 ml-80">
    @auth
    <div class="absolute top-10 right-12">
        <a href="{{ route('profile.edit') }}" class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md hover:scale-110 transition border border-pink-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#f8a5b9]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </a>
    </div>
    @endauth

    <header class="mb-10 mt-8 flex items-center gap-12">
        <h1 class="text-4xl font-black text-[#f7adb9] uppercase tracking-wide">
            Vendor Directory
        </h1>
        
        @if(request('category'))
        <form action="{{ route('directory.index') }}" method="GET" class="relative">
            <input type="hidden" name="category" value="{{ request('category') }}">
            <select name="location" onchange="this.form.submit()"
                class="w-80 bg-white/90 text-[#f8b4bc] px-6 py-3 rounded-full font-bold border border-pink-200 focus:outline-none focus:ring-4 focus:ring-pink-300 shadow-sm backdrop-blur-sm appearance-none cursor-pointer">
                <option value="">All Locations</option>
                @foreach(['Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis', 'Pulau Pinang', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'W.P. Kuala Lumpur', 'W.P. Labuan', 'W.P. Putrajaya'] as $state)
                    <option value="{{ $state }}" {{ request('location') == $state ? 'selected' : '' }}>{{ $state }}</option>
                @endforeach
            </select>
            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#f8b4bc]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </form>
        @endif
    </header>

    <div class="max-w-[1400px] w-full mx-auto">
        @if(request('category'))
            <div class="mb-8 flex items-center justify-between">
                <span class="text-2xl font-bold pill-active px-6 py-2 rounded-full">{{ request('category') && strtolower(request('category')) !== 'all' ? request('category') . ' Listings' : 'All Listings' }}</span>
                <a href="{{ route('directory.index') }}" class="text-[#f7adb9] font-bold hover:underline">View All Categories</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                @forelse($listings as $listing)
                    <div class="listing-card flex flex-col gap-3 group relative overflow-hidden self-start">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-pink-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                        <div class="z-10">
                            @if(is_array($listing->images) && count($listing->images) > 0)
                                <a href="{{ asset('storage/' . $listing->images[0]) }}" target="_blank" class="block overflow-hidden rounded-[2rem] mb-4">
                                    <img src="{{ asset('storage/' . $listing->images[0]) }}" class="w-full h-64 object-cover transition-transform duration-300 hover:scale-105">
                                </a>
                            @endif
                            <h2 class="text-3xl font-black text-pink-600">{{ $listing->company_name }}</h2>
                            <p class="text-[#f8a5b9] font-bold mb-2">{{ $listing->category }} Vendor</p>
                            
                            @if($listing->state)
                                <p class="text-[#f8a5b9]"><strong>Location:</strong> {{ is_array($listing->state) ? implode(', ', $listing->state) : $listing->state }}</p>
                            @endif
                            
                            @if($listing->price_range)
                                <p class="text-[#f8a5b9]"><strong>Price:</strong> {{ $listing->price_range }}</p>
                            @endif
                            
                            @if($listing->contact)
                                <p class="text-[#f8a5b9]"><strong>Contact:</strong>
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
                                <p class="text-[#f8a5b9]"><strong>Social:</strong>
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
                                <div class="mt-4">
                                    <p class="text-[#f8a5b9] font-bold mb-1">Description:</p>
                                    <p class="text-[#f8a5b9] bg-pink-50/50 p-4 rounded-xl border border-pink-100 whitespace-pre-wrap">{{ trim($listing->description) }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center p-12 border-4 border-dashed border-[#f7adb9] rounded">
                        <p class="text-2xl font-bold mb-4">No vendors found for this category yet.</p>
                        <a href="{{ route('directory.index') }}" class="bg-[#f7adb9] text-white px-6 py-3 rounded-full font-bold shadow hover:bg-pink-400 transition">Go Back</a>
                    </div>
                @endforelse
            </div>
        @else
            <!-- The specific category layout grid that matches the user's image -->
            @php
                $categories = [
                    'Photographer', 'Henna',
                    'MUA', 'Emcee',
                    'Food Stall', 'Doorgift',
                    'Bridal', 'Wedding Decoration'
                ];
            @endphp
            <div class="grid grid-cols-2 gap-x-12 gap-y-8 max-w-4xl">
                @foreach($categories as $category)
                    <a href="{{ route('directory.index', ['category' => $category]) }}" class="category-box text-3xl font-black shadow-md drop-shadow-sm">
                        {{ $category }}
                    </a>
                @endforeach
                <a href="{{ route('directory.index', ['category' => 'All']) }}" class="category-box text-3xl font-black shadow-md drop-shadow-sm col-span-2 bg-[#d4a5ae]/20">
                    All Categories
                </a>
            </div>
        @endif
    </div>
</div>

</body>
</html>












