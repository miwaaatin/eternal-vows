<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        .card-pink { 
            background: rgba(255, 245, 248, 0.95) !important; 
            backdrop-filter: blur(15px) !important;
            border: 2px solid rgba(248, 165, 185, 0.4) !important;
            border-radius: 2rem !important; 
            box-shadow: 0 10px 40px rgba(248, 165, 185, 0.15) !important;
            color: #8c425e !important;
            padding: 2rem !important;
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
        input:focus { 
            outline: none !important; 
            box-shadow: 0 0 0 3px rgba(248, 165, 185, 0.4) !important; 
            border-color: #d45d82 !important;
        }
        .btn-main-pink { 
            background-color: #d45d82 !important; 
            color: white !important; 
            border: none !important; 
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 700 !important;
            font-size: 0.9rem;
            border-radius: 9999px !important;
            padding: 0.75rem 2rem;
        }
        .btn-main-pink:hover { 
            background-color: #a85472 !important; 
            transform: translateY(-2px) !important; 
            box-shadow: 0 10px 20px rgba(212, 93, 130, 0.3) !important;
        }
    </style>
</head>
<body class="flex min-h-screen">

<aside class="w-72 sidebar-pink m-4 flex flex-col p-10 shadow-lg fixed h-[calc(100vh-2rem)] z-10">
    <div class="mb-10 flex justify-center bg-white rounded-[2rem] p-4 shadow-md border border-pink-200">
        <img src="{{ asset('images/logo.jpg') }}" alt="Eternal Vows" class="w-40 h-40 object-contain">
    </div>
    <nav class="flex flex-col gap-8 text-white text-2xl font-black mt-10">
        <a href="{{ route('admin.dashboard.index') }}" 
           class="opacity-100 underline decoration-4 underline-offset-8 transition">
           Manage Listings
        </a>
        <a href="{{ route('directory.index') }}" 
           class="opacity-70 hover:opacity-100 transition">
           Vendor Directory
        </a>
    </nav>
</aside>

<div class="flex-1 relative p-12 ml-80">
    <div class="absolute top-10 right-12 flex gap-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="h-16 px-6 bg-white rounded-full flex items-center justify-center shadow-md hover:scale-110 transition border border-pink-100 text-[#f8a5b9] font-bold">
                Logout
            </button>
        </form>
    </div>

    <header class="mb-12">
        <h1 class="text-5xl font-black text-[#f8a5b9] mb-4 uppercase">
            Admin Dashboard
        </h1>
        <p class="text-xl text-pink-300 font-bold mb-10">
            Manage and monitor vendor listings
        </p>
    </header>

    <div class="max-w-[1400px] w-full mx-auto card-pink">
        <div class="flex justify-between items-center mb-8 pb-4 border-b border-pink-200">
            <h3 class="text-2xl font-black">All Vendor Listings</h3>
            
            <form action="{{ route('admin.dashboard.index') }}" method="GET" class="flex w-1/3 gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search listings..." class="flex-1">
                <button type="submit" class="btn-main-pink">Search</button>
            </form>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 mb-6 rounded-[1rem] shadow-sm font-bold border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white/50 rounded-[1rem] shadow-sm border border-pink-100 p-4">
            <table class="min-w-full">
                <thead>
                    <tr class="text-left text-pink-700 uppercase tracking-wider text-sm border-b border-pink-200">
                        <th class="px-6 py-4 font-black">Vendor</th>
                        <th class="px-6 py-4 font-black">Listing</th>
                        <th class="px-6 py-4 font-black">Price Range</th>
                        <th class="px-6 py-4 font-black text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pink-100">
                    @forelse ($listings as $listing)
                        <tr class="hover:bg-pink-50/50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $listing->company_name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $listing->user->email ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $listing->category }}</div>
                                <div class="text-sm text-gray-500">
                                    @if($listing->state)
                                        {{ is_array($listing->state) ? implode(', ', $listing->state) : $listing->state }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-600">
                                {{ $listing->price_range ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <button type="button" onclick="document.getElementById('view-modal-{{ $listing->id }}').showModal()" class="bg-[#f8b4bc] hover:bg-pink-400 text-white px-4 py-2 rounded-full font-bold transition shadow-md">
                                        View
                                    </button>
                                    
                                    <form action="{{ route('admin.listings.destroy', $listing->id) }}" method="POST" onsubmit="return confirm('Delete this listing permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white px-4 py-2 rounded-full font-bold transition shadow-md">
                                            Delete
                                        </button>
                                    </form>
                                </div>

                                <!-- View Modal -->
                                <dialog id="view-modal-{{ $listing->id }}" class="p-8 rounded-[2rem] shadow-2xl border-2 border-pink-200 w-11/12 max-w-3xl text-left bg-white backdrop:bg-black/40 backdrop:backdrop-blur-sm">
                                    <div class="flex justify-between items-start mb-6 border-b border-pink-100 pb-4">
                                        <div>
                                            <h2 class="text-3xl font-black text-pink-600">{{ $listing->company_name }}</h2>
                                            <p class="text-sm text-gray-500">{{ $listing->user->email ?? 'N/A' }}</p>
                                        </div>
                                        <form method="dialog">
                                            <button class="text-pink-400 hover:text-pink-600 font-bold text-3xl leading-none">&times;</button>
                                        </form>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                        <div>
                                            @if(is_array($listing->images) && count($listing->images) > 0)
                                                <img src="{{ asset('storage/' . $listing->images[0]) }}" class="w-full h-64 object-cover rounded-2xl shadow-inner mb-4">
                                            @else
                                                <div class="w-full h-64 bg-pink-50 rounded-2xl flex items-center justify-center font-bold text-pink-300 mb-4 border border-pink-100 border-dashed">No Image</div>
                                            @endif
                                        </div>
                                        <div class="flex flex-col gap-3 text-base">
                                            <p><span class="font-bold text-[#f8a5b9] w-24 inline-block">Category:</span> <span class="font-medium">{{ $listing->category }}</span></p>
                                            <p><span class="font-bold text-[#f8a5b9] w-24 inline-block">Price:</span> <span class="font-medium">{{ $listing->price_range ?? 'N/A' }}</span></p>
                                            <p><span class="font-bold text-[#f8a5b9] w-24 inline-block">Location:</span> <span class="font-medium">{{ $listing->state ? (is_array($listing->state) ? implode(', ', $listing->state) : $listing->state) : 'N/A' }}</span></p>
                                            <p><span class="font-bold text-[#f8a5b9] w-24 inline-block">Contact:</span> 
                                                @if($listing->whatsapp_url)
                                                    <a href="{{ $listing->whatsapp_url }}" target="_blank" class="text-pink-500 hover:underline font-medium">{{ $listing->contact }}</a>
                                                @else
                                                    <span class="font-medium">{{ $listing->contact ?? 'N/A' }}</span>
                                                @endif
                                            </p>
                                            <p><span class="font-bold text-[#f8a5b9] w-24 inline-block">Social:</span> 
                                                @if($listing->social_media_link)
                                                    <a href="{{ $listing->social_media_link }}" target="_blank" class="text-pink-500 hover:underline font-medium">{{ $listing->social_media }}</a>
                                                @else
                                                    <span class="font-medium">{{ $listing->social_media ?? 'N/A' }}</span>
                                                @endif
                                            </p>
                                        </div>
                                        @if($listing->description)
                                            <div class="col-span-1 md:col-span-2 mt-2">
                                                <p class="font-bold text-[#f8a5b9] mb-2">Description:</p>
                                                <div class="bg-pink-50/50 p-4 rounded-xl border border-pink-100 max-h-40 overflow-y-auto whitespace-pre-wrap font-medium text-gray-700">{{ $listing->description }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </dialog>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500 font-bold">
                                No listings found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $listings->links() }}
        </div>
    </div>
</div>

</body>
</html>
