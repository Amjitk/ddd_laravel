// User Management JavaScript Module

const API_BASE_URL = '/api/users';
let currentUserId = null;

// DOM Elements
const elements = {
    loadingState: null,
    usersTableContainer: null,
    usersTableBody: null,
    emptyState: null,
    userModal: null,
    deleteModal: null,
    userForm: null,
    notification: null,
    notificationMessage: null,
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    initializeElements();
    setupEventListeners();
    loadUsers();
});

// Initialize DOM element references
function initializeElements() {
    elements.loadingState = document.getElementById('loadingState');
    elements.usersTableContainer = document.getElementById('usersTableContainer');
    elements.usersTableBody = document.getElementById('usersTableBody');
    elements.emptyState = document.getElementById('emptyState');
    elements.userModal = document.getElementById('userModal');
    elements.deleteModal = document.getElementById('deleteModal');
    elements.userForm = document.getElementById('userForm');
    elements.notification = document.getElementById('notification');
    elements.notificationMessage = document.getElementById('notificationMessage');
}

// Setup event listeners
function setupEventListeners() {
    // Add user button
    document.getElementById('addUserBtn').addEventListener('click', () => openUserModal());

    // Modal close buttons
    document.getElementById('closeModalBtn').addEventListener('click', closeUserModal);
    document.getElementById('cancelBtn').addEventListener('click', closeUserModal);
    document.getElementById('cancelDeleteBtn').addEventListener('click', closeDeleteModal);

    // Modal overlay clicks
    elements.userModal.querySelector('.modal-overlay').addEventListener('click', closeUserModal);
    elements.deleteModal.querySelector('.modal-overlay').addEventListener('click', closeDeleteModal);

    // Form submission
    elements.userForm.addEventListener('submit', handleFormSubmit);

    // Delete confirmation
    document.getElementById('confirmDeleteBtn').addEventListener('click', handleDelete);
}

// API Functions
async function fetchUsers() {
    const response = await fetch(API_BASE_URL, {
        headers: {
            'Accept': 'application/json',
        }
    });

    if (!response.ok) {
        throw new Error('Failed to fetch users');
    }

    const data = await response.json();
    return data.users || [];
}

async function createUser(userData) {
    const response = await fetch(API_BASE_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(userData),
    });

    if (!response.ok) {
        const error = await response.json();
        throw error;
    }

    return await response.json();
}

async function updateUser(id, userData) {
    const response = await fetch(`${API_BASE_URL}/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(userData),
    });

    if (!response.ok) {
        const error = await response.json();
        throw error;
    }

    return await response.json();
}

async function deleteUser(id) {
    const response = await fetch(`${API_BASE_URL}/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
    });

    if (!response.ok) {
        const error = await response.json();
        throw error;
    }
}

// UI Functions
async function loadUsers() {
    try {
        showLoading();
        const users = await fetchUsers();

        if (users.length === 0) {
            showEmptyState();
        } else {
            renderUsers(users);
        }
    } catch (error) {
        console.error('Error loading users:', error);
        showNotification('Failed to load users', 'error');
        showEmptyState();
    }
}

function showLoading() {
    elements.loadingState.classList.remove('hidden');
    elements.usersTableContainer.classList.add('hidden');
    elements.emptyState.classList.add('hidden');
}

function showEmptyState() {
    elements.loadingState.classList.add('hidden');
    elements.usersTableContainer.classList.add('hidden');
    elements.emptyState.classList.remove('hidden');
}

function renderUsers(users) {
    elements.loadingState.classList.add('hidden');
    elements.emptyState.classList.add('hidden');
    elements.usersTableContainer.classList.remove('hidden');

    elements.usersTableBody.innerHTML = users.map(user => `
        <tr class="group">
            <td class="px-6 py-4 text-sm text-slate-300">${user.id}</td>
            <td class="px-6 py-4">
                <div class="font-medium text-white">${escapeHtml(user.name)}</div>
            </td>
            <td class="px-6 py-4 text-sm text-slate-300">${escapeHtml(user.email)}</td>
            <td class="px-6 py-4 text-sm text-slate-400">
                <div class="max-w-xs truncate" title="${escapeHtml(formatAddress(user.address))}">
                    ${escapeHtml(formatAddress(user.address))}
                </div>
            </td>
            <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                    <button
                        onclick='editUser(${user.id}, ${JSON.stringify(escapeHtml(user.name))}, ${JSON.stringify(escapeHtml(user.email))}, ${JSON.stringify(user.address)})'
                        class="btn-icon action-btn-edit"
                        title="Edit user">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <button
                        onclick="confirmDelete(${user.id})"
                        class="btn-icon action-btn-delete"
                        title="Delete user">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function openUserModal(userId = null, name = '', email = '', address = null) {
    currentUserId = userId;

    // Reset form
    elements.userForm.reset();
    clearErrors();

    // Set modal title and button text
    const isEdit = userId !== null;
    document.getElementById('modalTitle').textContent = isEdit ? 'Edit User' : 'Add User';
    document.getElementById('submitBtnText').textContent = isEdit ? 'Update User' : 'Create User';
    document.getElementById('passwordOptional').classList.toggle('hidden', !isEdit);

    // Pre-fill form for edit
    if (isEdit) {
        document.getElementById('userId').value = userId;
        document.getElementById('userName').value = name;
        document.getElementById('userEmail').value = email;

        // Pre-fill address fields
        if (address) {
            document.getElementById('userStreet').value = address.street || '';
            document.getElementById('userCity').value = address.city || '';
            document.getElementById('userState').value = address.state || '';
            document.getElementById('userPostalCode').value = address.postal_code || '';
            document.getElementById('userCountry').value = address.country || '';
        }

        document.getElementById('userPassword').removeAttribute('required');
    } else {
        document.getElementById('userPassword').setAttribute('required', 'required');
    }

    // Show modal
    elements.userModal.classList.add('active');
}

function closeUserModal() {
    elements.userModal.classList.remove('active');
    currentUserId = null;
}

function closeDeleteModal() {
    elements.deleteModal.classList.remove('active');
    currentUserId = null;
}

async function handleFormSubmit(e) {
    e.preventDefault();

    clearErrors();

    const formData = {
        name: document.getElementById('userName').value.trim(),
        email: document.getElementById('userEmail').value.trim(),
        password: document.getElementById('userPassword').value,
        address: {
            street: document.getElementById('userStreet').value.trim(),
            city: document.getElementById('userCity').value.trim(),
            state: document.getElementById('userState').value.trim(),
            postal_code: document.getElementById('userPostalCode').value.trim(),
            country: document.getElementById('userCountry').value.trim(),
        },
    };

    // Remove password if empty during edit
    if (currentUserId && !formData.password) {
        delete formData.password;
    }

    try {
        setFormLoading(true);

        if (currentUserId) {
            await updateUser(currentUserId, formData);
            showNotification('User updated successfully', 'success');
        } else {
            await createUser(formData);
            showNotification('User created successfully', 'success');
        }

        closeUserModal();
        loadUsers();
    } catch (error) {
        console.error('Error saving user:', error);

        if (error.errors) {
            displayErrors(error.errors);
        } else {
            showNotification(error.message || 'Failed to save user', 'error');
        }
    } finally {
        setFormLoading(false);
    }
}

function confirmDelete(userId) {
    currentUserId = userId;
    elements.deleteModal.classList.add('active');
}

async function handleDelete() {
    if (!currentUserId) return;

    try {
        setDeleteLoading(true);
        await deleteUser(currentUserId);
        showNotification('User deleted successfully', 'success');
        closeDeleteModal();
        loadUsers();
    } catch (error) {
        console.error('Error deleting user:', error);
        showNotification(error.message || 'Failed to delete user', 'error');
    } finally {
        setDeleteLoading(false);
    }
}

function setFormLoading(loading) {
    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    const submitBtnLoader = document.getElementById('submitBtnLoader');

    submitBtn.disabled = loading;
    submitBtnText.classList.toggle('hidden', loading);
    submitBtnLoader.classList.toggle('hidden', !loading);
}

function setDeleteLoading(loading) {
    const deleteBtn = document.getElementById('confirmDeleteBtn');
    const deleteBtnText = document.getElementById('deleteBtnText');
    const deleteBtnLoader = document.getElementById('deleteBtnLoader');

    deleteBtn.disabled = loading;
    deleteBtnText.classList.toggle('hidden', loading);
    deleteBtnLoader.classList.toggle('hidden', !loading);
}

function showNotification(message, type = 'success') {
    elements.notificationMessage.textContent = message;
    elements.notification.classList.remove('hidden', 'border-green-500', 'border-red-500');
    elements.notification.classList.add(type === 'success' ? 'border-green-500' : 'border-red-500');

    setTimeout(() => {
        elements.notification.classList.add('hidden');
    }, 5000);
}

function displayErrors(errors) {
    Object.keys(errors).forEach(field => {
        // Handle nested address errors (e.g., 'address.street' -> 'streetError')
        const fieldName = field.replace('address.', '').replace('_', '');
        const errorElement = document.getElementById(`${fieldName}Error`);
        if (errorElement) {
            errorElement.textContent = errors[field][0];
            errorElement.classList.remove('hidden');
        }
    });
}

function clearErrors() {
    document.querySelectorAll('.error-message').forEach(el => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function escapeHtml(text) {
    if (typeof text !== 'string') return text;
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatAddress(address) {
    if (!address) return 'N/A';
    return `${address.street}, ${address.city}, ${address.state} ${address.postal_code}, ${address.country}`;
}

// Make functions globally available for inline event handlers
window.editUser = openUserModal;
window.confirmDelete = confirmDelete;
