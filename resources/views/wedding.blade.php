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
            <h1 class="text-5xl font-black mb-10 text-label-pink uppercase">Wedding Budget</h1>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 relative shadow-md">
                    <ul class="list-disc list-inside font-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-5 gap-4 mb-12">
                <div class="bg-white p-6 rounded shadow-xl border border-pink-50 text-center">
                    <span class="text-sm font-black text-label-pink uppercase tracking-widest">Total Savings</span>
                    <p class="text-2xl font-black {{ ($totals['act'] ?? 0) > ($totalSavings ?? 0) ? '!text-red-500' : '!text-[#00c853]' }} mt-1">RM {{ number_format($totalSavings ?? 0, 0) }}</p>
                </div>

                <div class="bg-white p-6 rounded shadow-xl border border-pink-50 text-center">
                    <span class="text-sm font-black text-label-pink uppercase tracking-widest">Estimated</span>
                    <p class="text-2xl font-black !text-[#8c425e] mt-1">RM {{ number_format($totals['est'] ?? 0, 0) }}</p>
                </div>

                <div class="bg-white p-6 rounded shadow-xl border border-pink-50 text-center">
                    <span class="text-sm font-black text-label-pink uppercase tracking-widest">Actual Cost</span>
                    <p class="text-2xl font-black !text-[#8c425e] mt-1">RM {{ number_format($totals['act'] ?? 0, 0) }}</p>
                </div>

                <div class="bg-white p-6 rounded shadow-xl border border-pink-50 text-center">
                    <span class="text-sm font-black text-label-pink uppercase tracking-widest">Total Paid</span>
                    <p class="text-2xl font-black !text-[#00c853] mt-1">RM {{ number_format($totals['paid'] ?? 0, 0) }}</p>
                </div>

                <div class="bg-white p-6 rounded shadow-xl border-2 border-red-50 text-center">
                    <span class="text-sm font-black text-red-400 uppercase tracking-widest">Outstanding</span>
                    <p class="text-2xl font-black !text-red-500 mt-1">RM {{ number_format($outstanding ?? 0, 0) }}</p>
                </div>
            </div>

            <div class="card-pink p-10 shadow-2xl relative">
                <table class="w-full text-left text-white border-separate border-spacing-y-4">
                    <thead>
                        <tr class="text-[11px] font-black tracking-widest">
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Item</span></th>
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Budget</span></th>
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Actual</span></th>
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Paid</span></th>
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Balance</span></th>
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Due Date</span></th>
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Files</span></th>
                            <th class="pb-6 px-2 text-center"><span class="bg-white/30 px-4 py-2 rounded-full inline-block w-full">Action</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($budgets as $b)
                        <tr class="bg-white/10 rounded-2xl overflow-hidden hover:bg-white/20 transition">
                            <td class="py-4 px-6 font-bold text-lg">{{ $b->item }}</td>
                            <td class="text-center">RM {{ number_format($b->budget_estimate, 0) }}</td>
                            <td class="text-center font-bold text-input-dark bg-white/20">RM {{ number_format($b->actual_cost, 0) }}</td>
                            <td class="text-center text-[#00c853] font-black">RM {{ number_format($b->amount_paid, 0) }}</td>
                            <td class="text-center text-red-500 font-black">RM {{ number_format($b->actual_cost - $b->amount_paid, 0) }}</td>
                            <td class="text-center font-bold ">
                                {{ $b->due_date ? \Carbon\Carbon::parse($b->due_date)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="text-center">
                                @php 
                                    $attachCount = 0;
                                    if(is_array($b->attachments)) {
                                        $attachCount = count($b->attachments);
                                    } elseif(is_string($b->attachments)) {
                                        $dec = json_decode($b->attachments, true);
                                        if(is_array($dec)) $attachCount = count($dec);
                                    }
                                @endphp
                                @if($attachCount > 0)
                                    <div class="flex flex-col gap-1 items-center">
                                        @foreach(is_array($b->attachments) ? $b->attachments : (json_decode($b->attachments, true) ?? []) as $path)
                                            @php $finalPath = is_array($path) ? ($path[0] ?? '') : $path; @endphp
                                            @if(!empty($finalPath))
                                                <a href="{{ asset('storage/' . $finalPath) }}" target="_blank" 
                                                class="bg-white/20 px-2 py-1 rounded-full text-[10px] font-black hover:bg-[#00c853] transition block w-fit">
                                                    📎 View
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="opacity-30">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openEditBudgetModal('{{ $b->id }}', '{{ addslashes(preg_replace('/\r|\n/', ' ', $b->item)) }}', '{{ $b->budget_estimate }}', '{{ $b->actual_cost }}', '{{ $b->amount_paid }}', '{{ $b->due_date }}', '{{ addslashes(preg_replace('/\r|\n/', ' ', $b->remark)) }}', {{ $attachCount }})" 
                                            class="bg-[#ffeb3b] text-[#8a4f5d] px-4 py-2 rounded-full font-black text-[10px] hover:scale-110 transition whitespace-nowrap">
                                        Edit
                                    </button>
                                    <form action="{{ route('budget.wedding.destroy', $b->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500/80 text-white px-4 py-2 rounded-full font-black text-[10px] hover:scale-110 transition whitespace-nowrap" 
                                                onclick="return confirm('Delete this expense?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <button onclick="document.getElementById('addBudgetModal').showModal()" class="absolute -bottom-8 -right-8 w-16 h-16 bg-[#00c853] rounded-full text-white text-4xl shadow-lg flex items-center justify-center font-black hover:scale-110 transition">+</button>
            </div>

            <div class="mt-12">
                <a href="{{ route('budget.index') }}" class="bg-[#00c853] text-white px-10 py-4 rounded-full font-black shadow-lg hover:bg-[#00a846] transition inline-block">
                    Back To Hub
                </a>
            </div>
        </main>

    <dialog id="addBudgetModal" class="p-10 rounded-[2.5rem] border-none bg-white shadow-2xl">
        <form action="{{ route('budget.wedding.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3 w-80">
            @csrf
            <h3 class="text-xl font-black text-label-pink text-center uppercase">New Expense</h3>
            
            <input type="text" name="item" placeholder="Item name" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <input type="number" min="1" name="budget_estimate" placeholder="Budget estimate" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <input type="number" min="1" name="actual_cost" placeholder="Actual cost" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <input type="number" min="1" name="amount_paid" placeholder="Amount paid" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            
            <label class="text-[9px] font-black text-label-pink px-4 uppercase">Due Date</label>
            <input type="date" name="due_date" class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            
            <input type="text" name="remark" placeholder="Remark" class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            
            <label class="text-[9px] font-black text-label-pink px-4 uppercase">Attachments (Max 5)</label>
            <input type="file" name="attachments[]" multiple class="text-[10px] px-4 font-bold text-pink-300" onchange="if(this.files.length > 5) { alert('You can only select up to 5 files.'); this.value = ''; }">

            <button type="submit" class="bg-[#00c853] text-white py-4 rounded-full font-black uppercase shadow-md mt-2 hover:bg-[#00a846] transition">
                Save Expense
            </button>
            <button type="button" onclick="this.closest('dialog').close()" class="text-pink-300 text-xs font-bold uppercase text-center mt-2">
                Cancel
            </button>
        </form>
    </dialog>

    <dialog id="editBudgetModal" class="p-10 rounded-[2.5rem] border-none bg-white shadow-2xl">
        <form id="editBudgetForm" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3 w-80">
            @csrf @method('PATCH')
            <h3 class="text-xl font-black text-label-pink text-center uppercase">Update Expense</h3>
            <input type="text" name="item" id="editItem" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <input type="number" min="1" name="budget_estimate" id="editEst" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <input type="number" min="1" name="actual_cost" id="editAct" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <input type="number" min="1" name="amount_paid" id="editPaid" required class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <label class="text-[9px] font-black text-label-pink px-4 uppercase">Due Date</label>
            <input type="date" name="due_date" id="editDueDate" class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            <input type="text" name="remark" id="editRemark" placeholder="Remark" class="bg-input-soft p-3 rounded-full text-input-dark font-bold">
            
            <div id="editFileArea">
                <label id="editFileLabel" class="text-[9px] font-black text-label-pink px-4 uppercase">Add Files (Max 5 Total)</label>
                <input type="file" id="editFileInput" name="attachments[]" multiple class="text-[10px] px-4 font-bold text-pink-300" onchange="const currentCount = parseInt(document.getElementById('editFileInput').dataset.currentCount || 0); if(this.files.length + currentCount > 5) { alert('You can only have up to 5 files total.'); this.value = ''; }">
            </div>
            
            <div id="editFileWarning" style="display: none;" class="bg-[#fff5f5] text-red-400 p-3 rounded-xl text-[10px] font-black text-center border border-red-100 mt-2">
                ⚠️ Maximum limit of 5 attachments reached.
            </div>

            <button type="submit" class="bg-[#f8b4bc] text-white py-4 rounded-full font-black uppercase shadow-md mt-2">Update</button>
            <button type="button" onclick="this.closest('dialog').close()" class="text-pink-300 text-xs font-bold uppercase text-center mt-2">Cancel</button>
        </form>
    </dialog>

    <script>
        function openEditBudgetModal(id, item, est, act, paid, dueDate, remark, attachCount) {
            const modal = document.getElementById('editBudgetModal');
            const form = document.getElementById('editBudgetForm');
            
            document.getElementById('editItem').value = item;
            document.getElementById('editEst').value = est;
            document.getElementById('editAct').value = act;
            document.getElementById('editPaid').value = paid;
            document.getElementById('editRemark').value = (remark && remark !== 'null') ? remark : '';
            document.getElementById('editDueDate').value = (dueDate && dueDate !== 'null') ? dueDate.split(' ')[0] : '';
            
            const count = parseInt(attachCount) || 0;
            const fileArea = document.getElementById('editFileArea');
            const fileWarning = document.getElementById('editFileWarning');
            const fileLabel = document.getElementById('editFileLabel');
            const fileInput = document.getElementById('editFileInput');
            
            // Clear the file input in case it had old selections
            fileInput.value = '';
            fileInput.dataset.currentCount = count;
            
            if (count >= 5) {
                fileArea.style.display = 'none';
                fileWarning.style.display = 'block';
            } else {
                fileArea.style.display = 'block';
                fileWarning.style.display = 'none';
                const remaining = 5 - count;
                fileLabel.innerText = `Add Files (Max 5 Total. Current: ${count})`;
            }
            
            form.action = '/budget/wedding/' + id; 
            modal.showModal();
        }
    </script>
</body>
</html>
