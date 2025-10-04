<tr class="{{ $post->is_archived ? 'bg-gray-200 border border-black text-gray-400' : ''}}">

    <td class="border px-2">{{ $post->id }}</td>
    <td class="border px-2">{{ $post->title }}</td>
    <td class="border px-2">{{ $post->content }}</td>
    <td class="border px-2">
        @if ($post->is_archived)
            <span class="text-red-600">Archived</span>
        @else
            <span class="text-green-600">Active</span>
        @endif
    </td>
    <td class="border px-2">
     
        <a href="#"
        wire:click="archive"
        wire:confirm="Confirmation"
        class="text-blue-600 hover:underline border px-4 py-2 bg-green-200 hover:bg-blue-400">Archive</a>
    </td>
</tr>