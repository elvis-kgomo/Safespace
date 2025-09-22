<div class="p-6 bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-lg text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Check Report Status</h1>
        <p class="text-gray-600 mb-8">Enter your case number to view the status of your report.</p>

        <form wire:submit.prevent="checkStatus" class="space-y-4">
            <div>
                <label for="caseNumber" class="block text-gray-700 text-sm font-bold mb-2">Case Number</label>
                <input type="text" id="caseNumber" wire:model.live="caseNumber" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                @error('caseNumber') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="w-full py-3 px-4 rounded-md shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                Check Status
            </button>
        </form>

        @if ($message)
            <div class="mt-6 text-red-500 font-medium">
                {{ $message }}
            </div>
        @endif

        @if ($report)
            <div class="mt-8 p-6 bg-gray-50 rounded-lg border border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Report Details</h2>
                <div class="text-left space-y-2">
                    <p class="text-gray-600"><strong>Case Number:</strong> {{ $report->case_number }}</p>
                    <p class="text-gray-600"><strong>Abuse Type:</strong> {{ $report->abuseType->type_name }}</p>
                    <p class="text-gray-600"><strong>Subtype:</strong> {{ $report->subtype->sub_type_name }}</p>
                    <p class="text-gray-600"><strong>Status:</strong>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            @if($report->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($report->status == 'in-process') bg-blue-100 text-blue-800
                            @elseif($report->status == 'escalated') bg-red-100 text-red-800
                            @elseif($report->status == 'completed') bg-green-100 text-green-800
                            @endif">
                            {{ ucfirst($report->status) }}
                        </span>
                    </p>
                    <p class="text-gray-600"><strong>Description:</strong> {{ $report->description }}</p>
                </div>
            </div>
        @endif
    </div>
</div>
