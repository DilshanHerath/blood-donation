<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Donor Blood Donation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl p-8">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Donor Blood Donation</h2>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('donor-blood-donations.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="row align-items-center mb-4">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="bloodBankCheck"
                                name="is_blood_bank" onchange="toggleHospitalDropdown()">
                            <label class="form-check-label" for="bloodBankCheck">
                                Blood Bank
                            </label>
                        </div>
                    </div>

                    {{-- hospital --}}
                    <div class="col-md-8">
                        <label for="hospital" class="block text-sm font-medium text-gray-700 mb-1">Hospital Name
                            *</label>
                        <select id="hospital" name="hospital_id" required
                            class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Select Hospital --</option>
                            @foreach ($hospitals as $hospital)
                                <option value="{{ $hospital->id }}"
                                    {{ old('hospital_id') == $hospital->id ? 'selected' : '' }}>
                                    {{ $hospital->name }}</option>
                            @endforeach
                        </select>
                        @error('hospital_id')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Blood Type -->
                <div>
                    <label for="blood_type" class="block text-sm font-medium text-gray-700 mb-1">Blood Type *</label>
                    <select id="blood_type" name="blood_type" required
                        class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Select Blood Type --</option>
                        @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                            <option value="{{ $type }}" {{ old('blood_type') == $type ? 'selected' : '' }}>
                                {{ $type }}</option>
                        @endforeach
                    </select>
                    @error('blood_type')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Donation Date -->
                <div>
                    <label for="donation_date" class="block text-sm font-medium text-gray-700 mb-1">Donation Date
                        *</label>
                    <input type="date" min="{{ now()->format('Y-m-d') }}" id="donation_date" name="donation_date"
                        value="{{ old('donation_date') }}" required
                        class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('donation_date')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea id="notes" name="notes" rows="3"
                        class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <div>
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Add Donation
                    </button>
                </div>
            </form>
            <div class="mt-6 text-center">
                <a href="/"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md shadow-sm hover:bg-gray-300 transition text-decoration-none">
                    <i class="fas fa-home mr-2"></i> Back to Home
                </a>
            </div>
        </div>
    </div>

    <script>
        function toggleHospitalDropdown() {
            const bloodBankCheck = document.getElementById('bloodBankCheck');
            const hospitalDropdown = document.getElementById('hospital');
            hospitalDropdown.disabled = bloodBankCheck.checked;
            if (bloodBankCheck.checked) {
                hospitalDropdown.value = ''; // Reset the dropdown selection
            }
        }

        // Run on page load to set initial state
        document.addEventListener('DOMContentLoaded', toggleHospitalDropdown);
    </script>
</body>

</html>
