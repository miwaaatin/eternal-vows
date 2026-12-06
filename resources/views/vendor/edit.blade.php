<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Listing</title>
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
           class="opacity-70 hover:opacity-100 transition">
           Dashboard
        </a>
        
        <a href="{{ route('directory.index') }}" 
           class="opacity-70 hover:opacity-100 transition">
           Vendor Directory
        </a>
    </nav>
</aside>

<div class="flex-1 relative p-12 ml-80">
    <div class="absolute top-10 right-12">
        <a href="{{ route('profile.edit') }}" class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md hover:scale-110 transition border border-pink-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#f8a5b9]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </a>
    </div>
    <header class="mb-12">
        <h1 class="text-5xl font-black text-[#f8a5b9] mb-4 uppercase">
            Edit Listing
        </h1>
        <a href="{{ route('vendor.dashboard.index') }}" class="text-xl text-pink-300 font-bold mb-10 hover:underline">
            &larr; Back to Dashboard
        </a>
    </header>

    <div class="card-pink p-12 relative max-w-2xl shadow-sm">
        <form action="{{ route('vendor.dashboard.update', $listing->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf
            @method('PATCH')
            
            <div>
                <label class="block text-white text-xl font-bold mb-2">Category</label>
                <select name="category" required class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full font-bold focus:outline-none focus:ring-4 focus:ring-pink-300">
                    @foreach(['Photographer', 'Henna', 'MUA', 'Emcee', 'Food Stall', 'Doorgift', 'Bridal', 'Wedding Decoration'] as $cat)
                        <option value="{{ $cat }}" {{ (old('category', $listing->category) == $cat) ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-white text-xl font-bold mb-2">Company Name</label>
                <input type="text" name="company_name" required value="{{ old('company_name', $listing->company_name) }}"
                    class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full font-bold placeholder-pink-200 focus:outline-none focus:ring-4 focus:ring-pink-300">
                @error('company_name') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-white text-xl font-bold mb-2">Location (State)</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 p-6 bg-white/50 backdrop-blur-sm rounded-[2rem] border-2 border-pink-100">
                    @foreach(['Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis', 'Pulau Pinang', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'W.P. Kuala Lumpur', 'W.P. Labuan', 'W.P. Putrajaya'] as $state)
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" name="state[]" value="{{ $state }}" 
                                {{ in_array($state, old('state', is_array($listing->state) ? $listing->state : [])) ? 'checked' : '' }}
                                class="w-5 h-5 text-[#d45d82] bg-white border-2 border-pink-200 rounded focus:ring-pink-300 focus:ring-2 cursor-pointer transition-all duration-200">
                            <span class="text-[#8c425e] font-bold group-hover:text-[#d45d82] transition-colors">{{ $state }}</span>
                        </label>
                    @endforeach
                </div>
                @error('state') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                @error('state.*') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-white text-xl font-bold mb-2">Price Range / Starting Price</label>
                <div class="grid grid-cols-2 gap-4">
                    <input type="number" min="1" name="price_from" value="{{ old('price_from', $listing->price_from) }}"
                        class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full font-bold placeholder-pink-200 focus:outline-none focus:ring-4 focus:ring-pink-300"
                        placeholder="From (RM)">
                    <input type="number" min="1" name="price_to" value="{{ old('price_to', $listing->price_to) }}"
                        class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full font-bold placeholder-pink-200 focus:outline-none focus:ring-4 focus:ring-pink-300"
                        placeholder="To (RM)">
                </div>
                @error('price_from') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                @error('price_to') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-white text-xl font-bold mb-2">Contact Details</label>
                <input type="text" name="contact" value="{{ old('contact', $listing->contact) }}"
                    class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full font-bold placeholder-pink-200 focus:outline-none focus:ring-4 focus:ring-pink-300">
            </div>

            <div>
                <label class="block text-white text-xl font-bold mb-2">Social Media</label>
                <input type="text" name="social_media" value="{{ old('social_media', $listing->social_media) }}"
                    class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full font-bold placeholder-pink-200 focus:outline-none focus:ring-4 focus:ring-pink-300"
                    placeholder="E.g., instagram.com/yourpage or @yourhandle">
                @error('social_media') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-white text-xl font-bold mb-2">Description</label>
                <textarea name="description" id="description" rows="6" class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded font-bold placeholder-pink-200 focus:outline-none focus:ring-4 focus:ring-pink-300">{{ old('description', $listing->description) }}</textarea>
                <p id="description-word-count" class="text-sm text-pink-200 mt-2">0 / 100 words</p>
                <p class="text-sm text-pink-200 mt-1">Max 100 words. The input will stop after 100 words.</p>
            </div>

            <div>
                <label class="block text-white text-xl font-bold mb-2">Update Images (replaces old images)</label>
                @if(is_array($listing->images) && count($listing->images) > 0)
                    <div class="flex flex-wrap gap-4 mb-4">
                        @foreach($listing->images as $img)
                            <div class="w-24 h-24 rounded-xl overflow-hidden shadow">
                                <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="images[]" multiple accept="image/*"
                    class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full font-bold focus:outline-none focus:ring-4 focus:ring-pink-300">
                @error('images') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                @error('images.*') <p class="text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="w-full bg-white text-[#f8b4bc] px-6 py-4 rounded-full text-2xl font-black shadow hover:bg-pink-50 transition">
                    Update Listing
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const description = document.getElementById('description');
        const countDisplay = document.getElementById('description-word-count');
        const maxWords = 100;

        if (!description || !countDisplay) {
            return;
        }

        const updateCount = () => {
            const text = description.value;
            const words = [...text.matchAll(/\S+/g)];

            if (words.length > maxWords) {
                const lastMatch = words[maxWords - 1];
                description.value = text.slice(0, lastMatch.index + lastMatch[0].length);
            }

            countDisplay.textContent = `${Math.min(words.length, maxWords)} / ${maxWords} words`;
        };

        description.addEventListener('input', updateCount);
        updateCount();
    });
</script>

</body>
</html>











