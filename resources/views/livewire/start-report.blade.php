<div class="p-6 bg-gray-100 min-h-screen flex flex-col items-center justify-center">
<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg text-center">
<h1 class="text-2xl font-bold text-gray-800 mb-4">Choose Your Report Type</h1>
<p class="text-gray-600 mb-6">Would you like to report this incident anonymously or non-anonymously?</p>
<div class="space-y-4 md:space-y-0 md:space-x-4 flex flex-col md:flex-row justify-center">
<button wire:click="setAnonymous" class="w-full md:w-auto px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
Anonymous Report
</button>
<button wire:click="setNonAnonymous" class="w-full md:w-auto px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
Non-Anonymous Report
</button>
</div>
</div>
</div>
