@foreach($guests as $guest)
<tr class="bg-white/10 rounded-2xl overflow-hidden hover:bg-white/20 transition">
    <td class="py-4 pl-8">{{ $guest->name }}</td>
    <td>{{ $guest->group }}</td>
    <td>{{ $guest->pax }}</td>
    <td>{{ $guest->invitation_status }}</td>
    <td class="text-center">
        <span class="px-6 py-1 rounded-full text-sm font-black shadow-sm
            {{ $guest->rsvp_status == 'Attending' ? 'bg-[#00c853]' : ($guest->rsvp_status == 'Pending' ? 'bg-yellow-400' : 'bg-red-500') }}">
            {{ $guest->rsvp_status }}
        </span>
    </td>
    <td class="text-center space-x-2 pr-4">
        <button onclick="openEditGuestModal('{{ $guest->id }}', '{{ addslashes($guest->name) }}', '{{ addslashes($guest->group) }}', '{{ $guest->pax }}', '{{ $guest->invitation_status }}', '{{ $guest->rsvp_status }}')" 
                class="bg-[#ffeb3b] text-white px-6 py-1 rounded-full font-black shadow-sm transition transform hover:scale-105">
            Edit
        </button>
        <form action="{{ route('guests.destroy', $guest->id) }}" method="POST" class="inline">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-500/80 text-white px-4 py-1 rounded-full font-black">Delete</button>
        </form>
    </td>
</tr>
@endforeach
