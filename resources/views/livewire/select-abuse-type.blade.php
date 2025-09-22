<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-2xl text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Type of Abuse</h1>
        <p class="text-gray-500 mb-8">You have chosen to report: Anonymously/With details</p>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach ($abuseTypes as $type)
                <a href="{{ route('report.form', ['abuseTypeID' => $type->id]) }}" class="px-6 py-4 bg-blue-500 text-white font-semibold rounded-lg shadow-md hover:bg-blue-600 transition duration-300 ease-in-out">
                    {{ $type->type_name }}
                </a>
            @endforeach
        </div>
    </div>
</div>
