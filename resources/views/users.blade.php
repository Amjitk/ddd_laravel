<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/users.js'])
</head>

<body class="bg-gradient-to-br from-slate-950 via-purple-950 to-slate-950 min-h-screen text-white">
    <!-- Background Effects -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div
            class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl animate-pulse delay-1000">
        </div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 container mx-auto px-4 py-8 max-w-7xl">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1
                    class="text-4xl font-bold bg-gradient-to-r from-purple-400 via-pink-400 to-blue-400 bg-clip-text text-transparent mb-2">
                    User Management
                </h1>
                <p class="text-slate-400">Manage your users with ease</p>
            </div>
            <button id="addUserBtn" class="btn-primary group">
                <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add User
            </button>
        </div>

        <!-- Notification Area -->
        <div id="notification" class="hidden mb-6 glass-card border-l-4 p-4 rounded-lg animate-slide-in">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <p id="notificationMessage" class="font-medium"></p>
            </div>
        </div>

        <!-- Loading State -->
        <div id="loadingState" class="glass-card p-12 text-center">
            <div
                class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-purple-500 border-t-transparent">
            </div>
            <p class="mt-4 text-slate-400">Loading users...</p>
        </div>

        <!-- Users Table -->
        <div id="usersTableContainer" class="hidden glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-white/5 border-b border-white/10">
                        <tr>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-purple-400 uppercase tracking-wider">
                                ID</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-purple-400 uppercase tracking-wider">
                                Name</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-purple-400 uppercase tracking-wider">
                                Email</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-purple-400 uppercase tracking-wider">
                                Address</th>
                            <th
                                class="px-6 py-4 text-right text-xs font-semibold text-purple-400 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody" class="divide-y divide-white/5">
                        <!-- Users will be inserted here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="hidden glass-card p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                </path>
            </svg>
            <h3 class="text-xl font-semibold text-slate-300 mb-2">No users yet</h3>
            <p class="text-slate-500 mb-6">Get started by adding your first user</p>
            <button onclick="document.getElementById('addUserBtn').click()" class="btn-primary">
                Add Your First User
            </button>
        </div>
    </div>

    <!-- User Modal (Create/Edit) -->
    <div id="userModal" class="modal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <div class="flex items-center justify-between mb-6">
                <h2 id="modalTitle"
                    class="text-2xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                    Add User
                </h2>
                <button id="closeModalBtn" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <form id="userForm">
                <input type="hidden" id="userId" name="id">

                <div class="space-y-4">
                    <div>
                        <label for="userName" class="block text-sm font-medium text-slate-300 mb-2">Name</label>
                        <input type="text" id="userName" name="name" required class="input-field"
                            placeholder="John Doe">
                        <p class="error-message hidden" id="nameError"></p>
                    </div>

                    <div>
                        <label for="userEmail" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                        <input type="email" id="userEmail" name="email" required class="input-field"
                            placeholder="john@example.com">
                        <p class="error-message hidden" id="emailError"></p>
                    </div>

                    <div>
                        <label for="userPassword" class="block text-sm font-medium text-slate-300 mb-2">
                            Password <span id="passwordOptional" class="text-slate-500 text-xs hidden">(leave blank to
                                keep current)</span>
                        </label>
                        <input type="password" id="userPassword" name="password" class="input-field"
                            placeholder="••••••••">
                        <p class="error-message hidden" id="passwordError"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Address</label>
                        <div class="space-y-3">
                            <input type="text" id="userStreet" name="street" required class="input-field"
                                placeholder="Street address">
                            <p class="error-message hidden" id="streetError"></p>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <input type="text" id="userCity" name="city" required class="input-field"
                                        placeholder="City">
                                    <p class="error-message hidden" id="cityError"></p>
                                </div>
                                <div>
                                    <input type="text" id="userState" name="state" required class="input-field"
                                        placeholder="State/Province">
                                    <p class="error-message hidden" id="stateError"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <input type="text" id="userPostalCode" name="postal_code" required
                                        class="input-field" placeholder="Postal code">
                                    <p class="error-message hidden" id="postalCodeError"></p>
                                </div>
                                <div>
                                    <input type="text" id="userCountry" name="country" required
                                        class="input-field" placeholder="Country">
                                    <p class="error-message hidden" id="countryError"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit" id="submitBtn" class="btn-primary flex-1">
                        <span id="submitBtnText">Create User</span>
                        <svg id="submitBtnLoader" class="hidden animate-spin h-5 w-5 ml-2" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </button>
                    <button type="button" id="cancelBtn" class="btn-secondary flex-1">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-overlay"></div>
        <div class="modal-content max-w-md">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-500/20 mb-4">
                    <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Delete User</h3>
                <p class="text-slate-400 mb-6">Are you sure you want to delete this user? This action cannot be undone.
                </p>

                <div class="flex gap-3">
                    <button id="confirmDeleteBtn" class="btn-danger flex-1">
                        <span id="deleteBtnText">Delete</span>
                        <svg id="deleteBtnLoader" class="hidden animate-spin h-5 w-5 ml-2" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </button>
                    <button id="cancelDeleteBtn" class="btn-secondary flex-1">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
