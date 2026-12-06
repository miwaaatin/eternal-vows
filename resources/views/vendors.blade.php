<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #fff5f5; color: #f8a5b9; }
        .sidebar-pink { background-color: #f8b4bc; border-radius: 3rem; }
        .card-pink { background-color: #f8b4bc; border-radius: 2.5rem; color: white; }
        .bg-input-soft { background-color: #fcdde5; }
        .text-input-dark { color: #8a4f5d; }
        
        /* Custom scrollbar for the comparison columns */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        dialog::backdrop { background: rgba(0,0,0,0.3); backdrop-filter: blur(3px); }
    </style>
</head>
<body class="flex min-h-screen">
<aside class="w-72 sidebar-pink m-4 flex flex-col p-10 shadow-lg fixed h-[calc(100vh-2rem)]">
    <nav class="flex flex-col gap-8 text-white text-2xl font-black mt-10">
        <a href="{{ route('dashboard') }}" 
           class="{{ request()->routeIs('dashboard') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
           Dashboard
        </a>
        
        <a href="{{ route('checklist.index') }}" 
           class="{{ request()->routeIs('checklist.*') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
           Checklist Tracker
        </a>
        <a href="{{ route('budget.index') }}" 
           class="{{ request()->routeIs('budget.*') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
           Budget Tracker
        </a>
        <a href="{{ route('guests.index') }}" 
           class="{{ request()->routeIs('guests.*') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
           Guest List
        </a>
        <a href="{{ route('directory.index') }}" 
           class="{{ request()->routeIs('directory.*') ? 'opacity-100 underline decoration-4 underline-offset-8' : 'opacity-70' }} hover:opacity-100 transition">
           Vendor Directory
        </a>
    </nav>
</aside>

    <main class="flex-1 p-12 ml-72">
        
            <h1 class="text-5xl font-black mb-10 uppercase">Vendor Directory</h1>
            <p class="text-xl text-pink-300 font-bold mt-1 ">Compare your vendor and choose the best!</p>
        

        @forelse($vendors as $category => $groupedVendors)
            <div class="card-pink p-10 mb-12 shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 left-0 bg-white/20 px-10 py-3 rounded-br-[2rem]">
                    <h2 class="text-xl font-black uppercase tracking-tighter">{{ $category }}</h2>
                </div>

                <div class="flex mt-10">
                    <div class="w-48 flex flex-col gap-8 text-white/70 font-black uppercase text-xs pt-2">
                        <div class="h-8 flex items-center">Company Name</div>
                        <div class="h-8 flex items-center">Quotation</div>
                        <div class="h-8 flex items-center">Deposit</div>
                        <div class="h-8 flex items-center">Included</div>
                        <div class="h-8 flex items-center">Contact</div>
                        <div class="h-10 flex items-center">Action</div>
                    </div>

                    <div class="flex-1 flex gap-10 overflow-x-auto no-scrollbar pb-4">
                        @foreach($groupedVendors as $v)
                            <div class="flex-1 min-w-[220px] flex flex-col gap-8 text-white font-black border-l border-white/20 pl-6">
                                <div class="h-8 flex items-center justify-between">
                                    <span class="truncate text-lg">{{ $v->company_name }}</span>
                                    <form action="{{ route('vendors.select', $v->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="w-7 h-7 rounded-full border-2 border-white flex items-center justify-center transition hover:scale-110 {{ $v->is_selected ? 'bg-green-400 border-green-400 shadow-lg' : 'bg-transparent' }}">
                                            @if($v->is_selected) 
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </button>
                                    </form>
                                </div>

                                <div class="h-8 flex items-center text-xl">RM {{ number_format($v->quotation, 0) }}</div>
                                <div class="h-8 flex items-center text-xl">RM {{ number_format($v->deposit, 0) }}</div>
                                <div class="h-8 flex items-center opacity-90 text-sm italic">{{ $v->included ?? '-' }}</div>
                                
                                <div class="h-8 flex items-center">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $v->contact) }}" target="_blank" class="hover:underline flex items-center gap-2">
                                        {{ $v->contact }} <span class="text-lg">📲</span>
                                    </a>
                                </div>

                                <div class="h-10 flex items-center gap-2">
                                    <button class="bg-[#ffeb3b] text-[#8a4f5d] px-4 py-2 rounded-full font-black text-[10px] uppercase hover:scale-110 transition">Edit</button>
                                    <form action="{{ route('vendors.destroy', $v->id) }}" method="POST" onsubmit="return confirm('Delete this vendor?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-full font-black text-[10px] uppercase hover:scale-110 transition">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="card-pink p-20 text-center shadow-xl">
                <p class="text-3xl font-black opacity-50 uppercase tracking-widest">No vendors added yet!</p>
                <button onclick="document.getElementById('addVendorModal').showModal()" class="mt-6 bg-white text-pink-300 px-8 py-3 rounded-full font-black uppercase shadow-lg hover:scale-105 transition">Start Comparing</button>
            </div>
        @endforelse

        <button onclick="document.getElementById('addVendorModal').showModal()" class="fixed bottom-12 right-12 w-20 h-20 bg-[#00c853] rounded-full text-white text-5xl shadow-2xl flex items-center justify-center font-black hover:scale-110 transition z-50">+</button>
    </main>

    <dialog id="addVendorModal" class="p-10 rounded-[3rem] border-none bg-white shadow-2xl">
        <form action="{{ route('vendors.store') }}" method="POST" class="flex flex-col gap-4 w-96">
            @csrf
            <h3 class="text-2xl font-black text-pink-300 text-center uppercase mb-2">New Vendor Quote</h3>
            
            <div class="flex flex-col gap-1">
                <label class="text-[10px] font-black text-pink-200 px-4 uppercase">Service Category</label>
                <input type="text" name="category" placeholder="e.g. Photographer, MUA" required class="bg-input-soft p-4 rounded-full text-input-dark font-bold focus:outline-none focus:ring-2 ring-pink-200">
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-[10px] font-black text-pink-200 px-4 uppercase">Company Name</label>
                <input type="text" name="company_name" placeholder="Business Name" required class="bg-input-soft p-4 rounded-full text-input-dark font-bold focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-black text-pink-200 px-4 uppercase">Quote (RM)</label>
                    <input type="number" min="1" name="quotation" placeholder="0.00" required class="bg-input-soft p-4 rounded-full text-input-dark font-bold focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-black text-pink-200 px-4 uppercase">Deposit (RM)</label>
                    <input type="number" min="1" name="deposit" placeholder="0.00" required class="bg-input-soft p-4 rounded-full text-input-dark font-bold focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-[10px] font-black text-pink-200 px-4 uppercase">What's Included?</label>
                <input type="text" name="included" placeholder="e.g. 1 Event, 20 Page Album" class="bg-input-soft p-4 rounded-full text-input-dark font-bold focus:outline-none">
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-[10px] font-black text-pink-200 px-4 uppercase">Phone Number</label>
                <input type="text" name="contact" placeholder="e.g. 60123456789" required class="bg-input-soft p-4 rounded-full text-input-dark font-bold focus:outline-none">
            </div>

            <button type="submit" class="bg-[#00c853] text-white py-5 rounded-full font-black uppercase shadow-lg mt-4 hover:bg-[#00a846] transition text-lg">
                Save & Compare
            </button>
            <button type="button" onclick="this.closest('dialog').close()" class="text-pink-200 text-xs font-bold uppercase text-center mt-2 hover:text-pink-400">
                Cancel
            </button>
        </form>
    </dialog>

</body>
</html>



