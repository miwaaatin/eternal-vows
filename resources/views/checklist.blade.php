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

    <h1 class="text-5xl font-black mb-10 uppercase">Checklist Tracker</h1>

    @if ($errors->any())
        <div class="mb-8 p-6 bg-white border-2 border-red-400 rounded-2xl shadow-sm text-red-500 font-bold">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-8">
        <p class="text-2xl font-black mb-2">{{ $progress }}% Completed</p>
        <div class="w-full bg-white rounded-full h-6 shadow-inner">
            <div class="bg-[#00c853] h-6 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
        </div>
    </div>

    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-2 overflow-x-auto pb-2">
            @php
                $categories = [
                    'all' => 'All',
                    '12_months' => '12 Months', '9_months' => '9 Months', '6_months' => '6 Months',
                    '3_months' => '3 Months', '1_month' => '1 Month', '1_week' => '1 Week', 'd_day' => 'D-Day'
                ];
            @endphp
            @foreach($categories as $key => $label)
                <a href="{{ route('checklist.index', ['category' => $key]) }}" 
                   class="px-5 py-2 rounded-full text-sm font-black border-2 transition whitespace-nowrap
                   {{ $selectedCategory == $key ? "pill-active" : "pill-inactive" }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <input type="text" id="taskSearch" onkeyup="liveSearch()" placeholder="Search tasks..." class="w-1/5 px-6 py-3 rounded-full border-none shadow-sm text-pink-700 font-bold">
    </div>

    <div class="card-pink p-10 shadow-2xl relative">
        <table class="w-full text-left text-white border-separate border-spacing-y-4 table-fixed">
            <thead>
                <tr class="text-xl">
                    <th class="pb-6 pl-4 w-[45%] text-center"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full">Item</span></th>
                    <th class="pb-6 w-[20%] text-center"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full">Due</span></th>
                    <th class="pb-6 w-[15%] text-center"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full">Status</span></th>
                    <th class="pb-6 w-[20%] text-center"><span class="bg-white/30 px-6 py-2 rounded-full shadow-sm inline-block w-full">Action</span></th>
                </tr>
            </thead>
            <tbody id="checklist-table-body">
                @forelse($tasks as $task)
                <tr class="bg-white/10 rounded-2xl overflow-hidden hover:bg-white/20 transition">
                    <td class="py-4 pl-8 font-bold text-white">{{ $task->item }}</td>
                    <td class="text-center text-white">{{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <span class="px-6 py-1 rounded-full text-xs font-black shadow-sm inline-block w-28
                            {{ $task->status == 'Completed' ? 'bg-[#00c853]' : ($task->status == 'In Progress' ? 'bg-yellow-400' : 'bg-[#f87171]') }}">
                            {{ $task->status }}
                        </span>
                    </td>
                    <td class="text-center space-x-1 pr-4">
                        <button onclick="openEditTaskModal('{{ $task->id }}', '{{ addslashes($task->item) }}', '{{ $task->status }}', '{{ $task->due_date }}')" 
                                class="bg-[#ffeb3b] text-white px-4 py-1 rounded-full font-black text-xs shadow-sm">
                            Edit
                        </button>
                        <form action="{{ route('checklist.destroy', $task->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500/80 text-white px-4 py-1 rounded-full font-black text-xs shadow-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-10 text-white opacity-50 font-bold">No tasks found!</td></tr>
                @endforelse
            </tbody>
        </table>
        <button onclick="document.getElementById('addTaskModal').showModal()" class="absolute -bottom-8 -right-8 w-16 h-16 bg-[#00c853] rounded-full text-white text-4xl shadow-lg flex items-center justify-center hover:scale-110 transition">+</button>
    </div>
    <div class="mt-12"><a href="{{ route('dashboard') }}" class="bg-[#00c853] text-white px-10 py-4 rounded-full font-black shadow-lg">Back To Home</a></div>
</main>

<dialog id="addTaskModal" class="p-10 rounded-[3rem] border-none bg-[#fff5f5] shadow-2xl">
    <form action="{{ route('checklist.store') }}" method="POST" class="flex flex-col gap-4 w-80 text-center">
        @csrf
        <h3 class="text-3xl font-black text-[#f8a5b9] mb-4 uppercase">New Task</h3>
        
        <input type="text" name="item" placeholder="Task Name" 
            class="bg-white p-4 rounded-full border-none shadow-sm text-pink-700 font-bold" required>
        
        <input type="date" name="due_date" 
            class="bg-white p-4 rounded-full border-none shadow-sm text-pink-700 font-bold" required>

        <button type="submit" class="bg-[#f8b4bc] text-white py-5 rounded-full font-black text-xl shadow-md mt-4 hover:scale-105 transition">
            Add Task
        </button>
        <button type="button" onclick="this.closest('dialog').close()" class="text-pink-300 font-bold mt-2 uppercase text-xs">Cancel</button>
    </form>
</dialog>

<dialog id="editTaskModal" class="p-10 rounded border-none bg-[#fff5f5] shadow-2xl">
    <form id="editTaskForm" method="POST" class="flex flex-col gap-4 w-80">
        @csrf
        @method('PATCH')
        <input type="hidden" name="item" id="hiddenItem">
        <input type="hidden" name="category" value="{{ $selectedCategory }}">
        <h3 id="editTaskTitle" class="text-2xl font-black text-[#f8a5b9] mb-2">Update Task</h3>
        <input type="date" name="due_date" id="editDueDate" class="p-4 rounded-full border-none shadow-sm text-pink-700 bg-white">
        <select name="status" id="editStatus" class="p-4 rounded-full border-none shadow-sm text-pink-700 bg-white">
            <option value="Not Yet">Not Yet</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>
        <button type="submit" class="bg-[#f8b4bc] text-white py-4 rounded-full font-black shadow-md mt-4">Save Changes</button>
        <button type="button" onclick="this.closest('dialog').close()" class="text-pink-300 font-bold mt-2">Cancel</button>
    </form>
</dialog>

<script>
    // Search Functionality
    function liveSearch() {
        let input = document.getElementById('taskSearch');
        let filter = input.value.toLowerCase();
        let rows = document.querySelectorAll('#checklist-table-body tr');

        rows.forEach(row => {
            let text = row.querySelector('td:first-child').textContent.toLowerCase();
            row.style.display = text.includes(filter) ? "" : "none";
        });
    }

    // Edit Functionality
    function openEditTaskModal(id, item, status, dueDate) {
        const modal = document.getElementById('editTaskModal');
        const form = document.getElementById('editTaskForm');
        document.getElementById('editTaskTitle').innerText = item;
        document.getElementById('hiddenItem').value = item;
        document.getElementById('editStatus').value = status;
        document.getElementById('editDueDate').value = dueDate.split(' ')[0];
        form.action = '/checklist/' + id;
        modal.showModal();
    }
</script>
</body>
</html>











