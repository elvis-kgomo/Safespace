<div class="p-6 bg-gray-100 min-h-screen flex flex-col items-center justify-center">
<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg">
<h1 class="text-2xl font-bold text-gray-800 mb-4 text-center">Choose Your Report Type</h1>
<p class="text-center text-gray-600 mb-6">Would you like to report this incident anonymously or with your details?</p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<button wire:click="selectReportType(true)" class="p-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
Anonymous Report
</button>
<button wire:click="selectReportType(false)" class="p-4 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
Non-Anonymous Report
</button>
</div>
</div>
</div>
