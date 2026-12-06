@foreach($tasks as $task)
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
        <button class="bg-[#ffeb3b] text-white px-4 py-1 rounded-full font-black text-xs">Edit</button>
        <form action="{{ route('checklist.destroy', $task->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this task?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="bg-red-500/80 text-white px-4 py-1 rounded-full font-black text-xs shadow-sm hover:bg-red-600 transition">
        Del
    </button>
</form>
    </td>
</tr>
@endforeach
