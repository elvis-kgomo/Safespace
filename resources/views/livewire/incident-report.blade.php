<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold mb-4 text-center text-gray-800">Report an Incident</h1>
        <p class="mb-6 text-center text-gray-500">Please provide the details of the incident below.</p>

        @if (session()->has('success_message'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
                <p>{{ session('success_message') }}</p>
            </div>
        @endif

        <form wire:submit.prevent="submitReport" class="space-y-6">
            <!-- Abuse Type Dropdown -->
            <div class="mb-4">
                <label for="abuseTypeID" class="block text-sm font-medium text-gray-700">Type of Abuse</label>
                <select wire:model.live="abuseTypeID" id="abuseTypeID" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="">Select a type of abuse</option>
                    @foreach ($abuseTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->type_name }}</option>
                    @endforeach
                </select>
                @error('abuseTypeID') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Subtype Dropdown (Dynamically Loaded) -->
            @if ($subtypes->count() > 0)
                <div class="mb-4">
                    <label for="subtypeID" class="block text-sm font-medium text-gray-700">Subtype</label>
                    <select wire:model="subtypeID" id="subtypeID" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Select a subtype</option>
                        @foreach ($subtypes as $subtype)
                            <option value="{{ $subtype->id }}">{{ $subtype->sub_type_name }}</option>
                        @endforeach
                    </select>
                    @error('subtypeID') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            @endif

            <!-- Description Textarea -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description of the Incident</label>
                <textarea wire:model="description" id="description" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Reporter's Email Field -->
            <div class="mb-4">
                <label for="reporterEmail" class="block text-sm font-medium text-gray-700">Your Email Address</label>
                <input type="email" wire:model="reporterEmail" id="reporterEmail" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('reporterEmail') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Reporter's Phone Number Field -->
            <div class="mb-4">
                <label for="phoneNumber" class="block text-sm font-medium text-gray-700">Your Phone Number (Optional)</label>
                <input type="text" wire:model="phoneNumber" id="phoneNumber" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('phoneNumber') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Submit Report
                </button>
            </div>
        </form>
    </div>
</div>
