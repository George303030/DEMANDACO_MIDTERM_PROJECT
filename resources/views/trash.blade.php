<x-layouts.app :title="__('Trash')">
    <div class="space-y-6">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="rounded-lg bg-green-900/30 p-4 text-sm text-green-200 dark:bg-green-900/50 dark:text-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-orange-800 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-950 dark:border-orange-900">
            <div class="flex h-full flex-col p-6">
                
                <h2 class="mb-4 text-lg font-semibold text-orange-400">Trash - Deleted Games</h2>

                <div class="mb-6 overflow-x-auto rounded-lg border border-orange-700">
                    <table class="w-full min-w-full text-left">
                        <thead>
                            <tr class="border-b border-orange-700 bg-gray-800/70">
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">#</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Photo</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Game Name</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Genre</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Deleted At</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-700">
                            @forelse($games as $game) 
                                <tr class="transition-colors hover:bg-gray-800/50">
                                    <td class="px-4 py-3 text-sm text-gray-400">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3">
                                        @if($game->photo)
                                            <img src="{{ asset('storage/' . $game->photo) }}" alt="{{ $game->name }}" 
                                                class="h-12 w-12 rounded-full object-cover border-2 border-orange-600">
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-orange-600 text-sm font-bold text-white border-2 border-orange-700">
                                                {{ $game->initials }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm font-medium text-white">{{ $game->name }}</td>
                                    <td class="px-4 py-3 text-sm text-orange-400">
                                        {{ $game->genre ? $game->genre->name : 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-400">
                                        {{ $game->deleted_at->format('M d, Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                                        <form action="{{ route('trash.games.restore', $game->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-green-400 transition-colors hover:text-green-300">
                                                Restore
                                            </button>
                                        </form>
                                        <span class="mx-1 text-orange-700">|</span>
                                        <form action="{{ route('trash.games.force', $game->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this game? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 transition-colors hover:text-red-400">
                                                Delete Permanently
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-orange-300">
                                        No deleted games found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h2 class="mb-4 mt-8 text-lg font-semibold text-orange-400">Trash - Deleted Genres</h2>

                <div class="overflow-x-auto rounded-lg border border-orange-700">
                    <table class="w-full min-w-full text-left">
                        <thead>
                            <tr class="border-b border-orange-700 bg-gray-800/70">
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">#</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Genre Name</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Description</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Deleted At</th>
                                <th class="px-4 py-3 text-sm font-semibold text-orange-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-700">
                            @forelse($genres as $genre) 
                                <tr class="transition-colors hover:bg-gray-800/50">
                                    <td class="px-4 py-3 text-center text-sm text-gray-400">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-white">{{ $genre->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-400">
                                        {{ Str::limit($genre->description, 50) ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-400">
                                        {{ $genre->deleted_at->format('M d, Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm whitespace-nowrap">
                                        <form action="{{ route('trash.genres.restore', $genre->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-green-400 transition-colors hover:text-green-300">
                                                Restore
                                            </button>
                                        </form>
                                        <span class="mx-1 text-orange-700">|</span>
                                        <form action="{{ route('trash.genres.force', $genre->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this genre? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 transition-colors hover:text-red-400">
                                                Delete Permanently
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-orange-300">
                                        No deleted genres found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
