<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hospital Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl p-8">
        <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Hospital Registration</h2>

        <form action="/register-hospital" method="POST" class="space-y-6">
            <!-- Hospital Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Hospital Name</label>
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
                    <textarea id="address" name="address" rows="3" required placeholder="Enter full address"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm resize-none"></textarea>
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email" name="email" required placeholder="hospital@example.com"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-phone"></i></span>
                    <input type="tel" id="phone" name="phone" required placeholder="+1 (123) 456-7890"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Blood Types -->
            <div>
                <label for="blood_types" class="block text-sm font-medium text-gray-700 mb-1">Blood Types
                    Handled</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-tint"></i></span>
                    <select id="blood_types" name="blood_types[]" multiple
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm bg-white">
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>
                <p class="mt-1 text-xs text-gray-500">Hold Ctrl (Windows) / Cmd (Mac) to select multiple options.</p>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" required placeholder="Enter a strong password"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm
                    Password</label>
                <div
                    class="flex items-center border border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-indigo-500">
                    <span class="px-3 text-gray-400"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        placeholder="Confirm your password"
                        class="flex-1 py-2 px-2 border-0 focus:outline-none focus:ring-0 text-sm" />
                </div>
            </div>

            <!-- Submit -->
            <div>
                <button type="submit"
                    class="w-full py-3 px-4 rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                    Register Hospital
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already registered?
            <a href="/login" class="text-indigo-600 hover:text-indigo-500">Log in here</a>
        </p>
    </div>

    <script>
        // Simple client-side password match validation
        document.querySelector('form').addEventListener('submit', (e) => {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            if (pass !== confirm) {
                e.preventDefault();
                alert('Passwords do not match!');
            }
        });
    </script>
</body>

</html>
