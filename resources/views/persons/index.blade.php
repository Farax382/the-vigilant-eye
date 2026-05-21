<x-app-layout>

<div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-10 px-6">

    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">
        Persons List
    </h2>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-600 text-white rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border border-gray-700 rounded-xl overflow-hidden">
            <thead class="bg-gray-800 text-gray-200">
                <tr>
                    <th class="px-4 py-3">Image</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200">
                @forelse($persons as $person)
                <tr class="border-b border-gray-700">
                    
                    <!-- IMAGE -->
                    <td class="px-4 py-3">
                 @if($person->image_path)
                     <img 
                     src="{{ asset('storage/' . $person->image_path) }}"
                       class="w-16 h-16 rounded-xl object-cover border border-gray-500">
                 @else
                     <div class="w-16 h-16 flex items-center justify-center bg-gray-500 rounded-xl text-white">
                     N/A
                    </div>
                 @endif
                </td>

                    <!-- NAME -->
                    <td class="px-4 py-3 font-semibold">
                        {{ $person->name }}
                    </td>

                    <!-- ROLE -->
                    <td class="px-4 py-3">
                        {{ $person->role ?? '—' }}
                    </td>

                    <!-- DESCRIPTION -->
                    <td class="px-4 py-3">
                        {{ $person->notes ?? 'No notes' }}
                    </td>

                    <!-- ACTIONS -->
                    <td class="px-4 py-3 flex gap-3">

                        <!-- EDIT -->
                        <a href="{{ route('persons.edit', $person->id) }}"
                           class="px-3 py-2 bg-blue-600 hover:bg-blue-800 text-white rounded-lg text-sm">
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form action="{{ route('persons.destroy', $person->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this person?');">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-2 bg-red-600 hover:bg-red-800 text-white rounded-lg text-sm">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500">
                        No persons found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</x-app-layout>