<div class="p-6 bg-gray-100 min-h-screen flex items-center justify-center">
<div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-lg">
<h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Report an Incident</h1>

@if (session('success_message'))

<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
<span class="block sm:inline">{{ session('success_message') }}</span>
</div>
@endif

@if (session('error_message'))

<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
<span class="block sm:inline">{{ session('error_message') }}</span>
</div>
@endif

@if ($isAnonymous)

<p class="text-center text-gray-600 mb-6">You are submitting an anonymous report.</p>
@else
<p class="text-center text-gray-600 mb-6">You are submitting a non-anonymous report.</p>
@endif

<p class="text-center text-gray-800 mb-6">Abuse Type: {{ $selectedAbuseTypeName }}</p>

<form wire:submit.prevent="submitReport" enctype="multipart/form-data" class="space-y-6">
@if ($subtypes->isNotEmpty())
<div>
<label for="subtypeID" class="block text-sm font-medium text-gray-700">Subtype</label>
<select wire:model="subtypeID" id="subtypeID" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
<option value="">-- Select a Subtype --</option>
@foreach ($subtypes as $subtype)
<option value="{{ $subtype->id }}">{{ $subtype->sub_type_name }}</option>
@endforeach
</select>
@error('subtypeID') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
@endif

<div>
<label for="description" class="block text-sm font-medium text-gray-700">Description</label>
<textarea wire:model="description" id="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
@error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<!-- Personal Information Fields -->

<div class="text-center text-gray-500 text-sm">Note: Email Address is required to receive a case number confirmation.</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
@if (!$isAnonymous)
<div>
<label for="fullName" class="block text-sm font-medium text-gray-700">Full Name</label>
<input type="text" wire:model="fullName" id="fullName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
@error('fullName') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
@endif
<div>
<label for="age" class="block text-sm font-medium text-gray-700">Age</label>
<input type="number" wire:model="age" id="age" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
@error('age') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
<label for="location" class="block text-sm font-medium text-gray-700">Location</label>
<input type="text" wire:model="location" id="location" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
@error('location') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
<label for="schoolName" class="block text-sm font-medium text-gray-700">School Name</label>
<input type="text" wire:model="schoolName" id="schoolName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
@error('schoolName') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
<label for="phoneNumber" class="block text-sm font-medium text-gray-700">Phone Number</label>
<input type="text" wire:model="phoneNumber" id="phoneNumber" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
@error('phoneNumber') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
<label for="reporterEmail" class="block text-sm font-medium text-gray-700">Email Address</label>
<input type="email" wire:model="reporterEmail" id="reporterEmail" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
@error('reporterEmail') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
</div>

<div>
<label for="image" class="block text-sm font-medium text-gray-700">Upload Image (Optional)</label>
<input type="file" wire:model="image" id="image" class="mt-1 block w-full text-gray-700">
@if ($image)
<div class="mt-2 text-sm text-gray-500">
Image Preview: <img src="{{ $image->temporaryUrl() }}" class="mt-2 w-full h-auto rounded-md">
</div>
@endif
@error('image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<button type="submit" class="w-full py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Submit Report</button>

</form>

</div>
</div>
