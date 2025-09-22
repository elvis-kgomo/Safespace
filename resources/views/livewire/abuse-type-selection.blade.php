<div class="p-6 bg-gray-100 min-h-screen flex flex-col items-center justify-center">
<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg">
<h1 class="text-2xl font-bold text-gray-800 mb-4 text-center">Select an Abuse Type</h1>
@if ($isAnonymous)
<p class="text-center text-gray-600 mb-6">You have chosen to report: Anonymously</p>
@else
<p class="text-center text-gray-600 mb-6">You have chosen to report: With your details</p>
@endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach ($abuseTypes as $abuseType)
            <button wire:click="selectAbuseType({{ $abuseType->id }})" class="p-4 bg-gray-200 text-gray-800 font-semibold rounded-lg shadow-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition ease-in-out duration-150 text-left">
                {{ $abuseType->type_name }}
            </button>
        @endforeach
    </div>
</div>

</div>
