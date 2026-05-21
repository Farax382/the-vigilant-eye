<x-app-layout>

<div class="h-screen bg-gray-100 dark:bg-gray-900 flex items-center justify-center px-6">

    <div class="w-full max-w-3xl bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-700">

        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6 text-center">
            Add New Person
        </h2>
        
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

        <form action="{{ route('persons.store') }}" method="POST" enctype="multipart/form-data">
            @csrf


            <!-- FULL NAME -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Full Name
                </label>
                <input type="text" name="name" required
                       class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 
                       rounded-xl px-4 py-3 text-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- ROLE -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Role / Label
                </label>
                <input type="text" name="role" placeholder="Student, Employee, Visitor"
                       class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 
                       rounded-xl px-4 py-3 text-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- IMAGE -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Reference Photo
                </label>
                <input type="file" name="image" required
                       class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 
                       rounded-xl px-4 py-3 text-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- DESCRIPTION -->
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-2">
                    Notes / Description (Optional)
                </label>
                <textarea name="description" rows="4"
                          class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-400 dark:border-gray-600 
                          rounded-xl px-4 py-3 text-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <!-- SUBMIT BUTTON -->
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold tracking-wide shadow-lg transition">
                Add Person
            </button>

        </form>

    </div>

</div>

</x-app-layout>
