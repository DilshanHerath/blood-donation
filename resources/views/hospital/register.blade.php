<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hospital Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl p-8">
        <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Hospital Registration</h2>

        <form action="{{ route('hospital.register.store') }}" method="POST" class="space-y-6">
            @csrf
            <!-- Hospital Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Hospital Name *</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-hospital"></i></span>
                    <input type="text" id="name" name="name" required placeholder="Enter hospital name"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <div
                    class="flex items-start border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 pt-2 text-gray-400"><i class="fas fa-map-marker-alt"></i></span>
                    <textarea id="address" name="address" rows="3" placeholder="Enter full address"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm resize-none"></textarea>
                </div>
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-phone"></i></span>
                    <input type="tel" id="phone_number" name="phone_number" maxlength="15"
                        placeholder="+1 (123) 456-7890"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email" name="email" required placeholder="hospital@example.com"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Contact Person -->
            <div>
                <label for="contact_person" class="block text-sm font-medium text-gray-700 mb-1">Contact Person</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-user"></i></span>
                    <input type="text" id="contact_person" name="contact_person"
                        placeholder="Enter contact person's name"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- License Number -->
            <div>
                <label for="license_number" class="block text-sm font-medium text-gray-700 mb-1">License Number</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-id-card"></i></span>
                    <input type="text" id="license_number" name="license_number" placeholder="Enter license number"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" placeholder="Enter password"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Is Active -->
            <div class="flex items-center">
                <input id="is_active" name="is_active" type="checkbox" checked
                    class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <label for="is_active" class="ml-2 block text-sm text-gray-700">Active</label>
            </div>

            <!-- Submit -->
            <div>
                <button type="submit"
                    class="w-full py-3 px-4 rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                    Register Hospital
                </button>
            </div>
        </form>
    </div>

</body>

</html>
