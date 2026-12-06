<!DOCTYPE html>
<html lang="en">
<head>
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

    <main class="flex-1 p-12 ml-72 relative">
        <div class="absolute top-10 right-12">
            <a href="{{ route('profile.edit') }}" class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md hover:scale-110 transition border border-pink-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#f8a5b9]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </a>
        </div>
        <div class="max-w-[1400px] w-full mx-auto">
            <h1 class="text-5xl font-black text-[#f8a5b9] mb-10 uppercase">Guest List Management</h1>

            <div class="grid grid-cols-3 gap-8 mb-12">
                <div class="card-pink p-8 text-center shadow-lg transform hover:scale-105 transition-all">
                    <h3 class="text-white text-xl font-bold mb-2">Total Invited:</h3>
                    <p class="text-4xl font-black text-white">{{ $totalInvited }} Pax</p>
                </div>
                <div class="card-pink p-8 text-center shadow-lg transform hover:scale-105 transition-all">
                    <h3 class="text-white text-xl font-bold mb-2">Confirmed Coming:</h3>
                    <p class="text-4xl font-black text-[#00c853]">{{ $confirmedComing }} Pax</p>
                </div>
                <div class="card-pink p-8 text-center shadow-lg border-4 border-white/30 transform hover:scale-105 transition-all">
                    <h3 class="text-white text-lg font-bold">Catering Recommendations:</h3>
                    <p class="opacity-80 text-sm mb-1">Suggested Order:</p>
                    <p class="text-4xl font-black text-[#00c853]">{{ $suggestedOrder }} Pax</p>
                    <p class="opacity-60 text-xs mt-1">(Includes 20% buffer)</p>
                </div>
            </div>

            <div class="flex items-center justify-between mb-8">
                <div class="flex gap-4">
                    @foreach(['All', "Bride's Side", "Groom's Side"] as $group)
                        <a href="{{ route('guests.index', ['group' => $group]) }}" 
                           class="px-8 py-2 rounded-full font-black border-2 transition-all 
                           {{ $selectedGroup == $group ? "pill-active" : "pill-inactive" }}">
                            {{ $group }}
                        </a>
                    @endforeach
                </div>
                <div class="w-1/3 relative">
    <input type="text" id="guestSearch" placeholder="Search Name..." 
           onkeyup="searchGuests()"
           class="w-full pl-6 pr-6 py-3 rounded-full border-none shadow-sm text-pink-700 font-bold placeholder-pink-200 focus:ring-2 focus:ring-pink-300">
</div>
            </div>
<div class="card-pink p-10 shadow-2xl relative">
    <table class="w-full text-left text-white border-separate border-spacing-y-4 table-fixed">
        <thead>
            <tr class="text-xl">
                <th class="pb-6 pl-4 w-[25%]"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full text-center">Guest Name</span></th>
                <th class="pb-6 w-[20%]"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full text-center">Group</span></th>
                <th class="pb-6 w-[10%]"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full text-center">Pax</span></th>
                <th class="pb-6 w-[15%]"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full text-center">Invitation Sent?</span></th>
                <th class="pb-6 w-[15%]"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full text-center">RSVP Status</span></th>
                <th class="pb-6 w-[15%] text-center"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full text-center">Action</span></th>
            </tr>
        </thead>
        <tbody id="guest-table-body">
            @foreach($guests as $guest)
            <tr class="bg-white/10 rounded-2xl overflow-hidden hover:bg-white/20 transition">
                <td class="py-4 pl-8 font-bold">{{ $guest->name }}</td>
                <td class="text-center font-bold">{{ $guest->group }}</td>
                <td class="text-center font-bold">{{ $guest->pax }}</td>
                <td class="text-center font-bold">{{ $guest->invitation_status }}</td>
                <td class="text-center">
                    <span class="px-6 py-1 rounded-full text-sm font-black shadow-sm inline-block w-28
                        {{ $guest->rsvp_status == 'Attending' ? 'bg-[#00c853]' : ($guest->rsvp_status == 'Pending' ? 'bg-yellow-400' : 'bg-red-500') }}">
                        {{ $guest->rsvp_status }}
                    </span>
                </td>
                <td class="text-center space-x-1 pr-4">
                    <button onclick="openEditGuestModal('{{ $guest->id }}', '{{ addslashes($guest->name) }}', '{{ addslashes($guest->group) }}', '{{ $guest->pax }}', '{{ $guest->invitation_status }}', '{{ $guest->rsvp_status }}')" 
                            class="bg-[#ffeb3b] text-white px-4 py-1 rounded-full font-black text-xs shadow-sm transition transform hover:scale-105">
                        Edit
                    </button>
                    <form action="{{ route('guests.destroy', $guest->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-500/80 text-white px-4 py-1 rounded-full font-black text-xs">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <button onclick="document.getElementById('addGuestModal').showModal()" 
            class="absolute -bottom-8 -right-8 w-16 h-16 bg-[#00c853] rounded-full text-white text-4xl shadow-lg flex items-center justify-center hover:scale-110 transition z-50">
        +
    </button>
</div>

            <div class="mt-12">
                <a href="{{ route('dashboard') }}" class="bg-[#00c853] text-white px-10 py-4 rounded-full font-black shadow-lg">Back To Home</a>
            </div>
        </div>
    </main>

    <dialog id="addGuestModal" class="p-10 rounded border-none bg-[#fff5f5] shadow-2xl">
        <form action="{{ route('guests.store') }}" method="POST" class="flex flex-col gap-4 w-80">
            @csrf
            <h3 class="text-2xl font-black text-[#f8a5b9] mb-2">Add New Guest</h3>
            <input type="text" name="name" placeholder="Guest Name" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
            <select name="group" class="p-4 rounded-full border-none shadow-sm text-pink-700">
                <option value="" disabled selected>Select Group</option>
                <option value="Bride's Side">Bride's Side</option>
                <option value="Groom's Side">Groom's Side</option>
            </select>
            <input type="number" min="1" name="pax" placeholder="Pax" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
            <select name="invitation_status" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
                <option value="" disabled selected>Invitation Sent?</option>
                <option value="No">No</option>
                <option value="Yes">Yes</option>
            </select>
            <select name="rsvp_status" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
                <option value="" disabled selected>RSVP Status</option>
                <option value="Pending">Pending</option>
                <option value="Attending">Attending</option>
                <option value="Declined">Declined</option>
            </select>
            <button type="submit" class="bg-[#f8b4bc] text-white py-4 rounded-full font-black shadow-md mt-4">Save Guest</button>
            <button type="button" onclick="this.closest('dialog').close()" class="text-pink-300 font-bold mt-2">Cancel</button>
        </form>
    </dialog>

    <dialog id="editGuestModal" class="p-10 rounded border-none bg-[#fff5f5] shadow-2xl">
        <form id="editGuestForm" method="POST" class="flex flex-col gap-4 w-80">
            @csrf
            @method('PATCH')
            <h3 class="text-2xl font-black text-[#f8a5b9] mb-2">Edit Guest</h3>
            <input type="text" name="name" id="editName" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
            <select name="group" id="editGroup" class="p-4 rounded-full border-none shadow-sm text-pink-700">
                <option value="" disabled>Select Group</option>
                <option value="Bride's Side">Bride's Side</option>
                <option value="Groom's Side">Groom's Side</option>
            </select>
            <input type="number" min="1" name="pax" id="editPax" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
            <select name="invitation_status" id="editInvitation" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
                <option value="" disabled>Invitation Sent?</option>
                <option value="No">No</option>
                <option value="Yes">Yes</option>
            </select>
            <select name="rsvp_status" id="editRSVP" required class="p-4 rounded-full border-none shadow-sm text-pink-700">
                <option value="" disabled>RSVP Status</option>
                <option value="Pending">Pending</option>
                <option value="Attending">Attending</option>
                <option value="Declined">Declined</option>
            </select>
            <button type="submit" class="bg-[#f8b4bc] text-white py-4 rounded-full font-black shadow-md mt-4">Update Guest</button>
            <button type="button" onclick="this.closest('dialog').close()" class="text-pink-300 font-bold mt-2">Cancel</button>
        </form>
    </dialog>

    <script>
        function openEditGuestModal(id, name, group, pax, invitation, rsvp) {
            const modal = document.getElementById('editGuestModal');
            const form = document.getElementById('editGuestForm');
            
            form.action = '/guests/' + id;
            
            document.getElementById('editName').value = name;
            document.getElementById('editGroup').value = group;
            document.getElementById('editPax').value = pax;
            document.getElementById('editInvitation').value = invitation;
            document.getElementById('editRSVP').value = rsvp;
            
            modal.showModal();
        }
        function searchGuests() {
    let query = document.getElementById('guestSearch').value;

    fetch("{{ route('guests.index') }}?search=" + query, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        // This replaces the rows in your table body
        document.getElementById('guest-table-body').innerHTML = html;
    });
}
    </script>
</body>
</html>
