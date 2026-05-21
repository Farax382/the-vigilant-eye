<x-app-layout>

<div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-10 px-6">

    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">
        Edit Person
    </h2>

    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-700">

        <form action="{{ route('persons.update', $person->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- NAME -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Full Name
                </label>
                <input type="text" name="name" required value="{{ $person->name }}"
                       class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 rounded-xl px-4 py-3">
            </div>

            <!-- ROLE -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Role / Label
                </label>
                <input type="text" name="role" value="{{ $person->role }}"
                       class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 rounded-xl px-4 py-3">
            </div>

            <!-- IMAGE -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Current Image
                </label>
                <img src="{{ asset('storage/' . $person->image_path) }}" class="w-24 h-24 rounded-xl mb-3">

                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Change Image (Optional)
                </label>
                <input type="file" name="image"
                       class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 rounded-xl px-4 py-3">
            </div>

            <!-- DESCRIPTION -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Description
                </label>
                <textarea name="description" rows="4"
                          class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 rounded-xl px-4 py-3">{{ $person->notes }}</textarea>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold">
                Save Changes
            </button>

        </form>

    </div>

</div>

</x-app-layout>
