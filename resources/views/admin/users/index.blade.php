@extends('admin.layouts.app')

@section('content')
<div>
    <!-- Page Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-dark mb-1">User Management</h1>
            <p class="text-sm text-gray font-medium">Manage all registered users on the platform.</p>
            <div class="text-xs text-gray mt-1">Total users (type = user): <span id="totalUsers" class="font-bold text-dark">{{ $totalUsers }}</span></div>
        </div>
        <div class="flex items-center gap-2">
            <button id="bulkDeleteUsersBtn" disabled
                    class="bg-danger text-white px-5 py-2.5 rounded-xl font-bold shadow-lg hover:bg-danger-dark transition-all flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
            <a href="{{ route('admin.users.create') }}" class="bg-primary text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all flex items-center gap-2">
                <i class="fas fa-user-plus"></i> Add New User
            </a>
        </div>
    </div>

    <!-- Bulk action toast -->
    <div id="bulkToastUsers" class="fixed top-4 right-4 z-50 hidden px-4 py-3 rounded-xl shadow-lg text-white font-medium border-l-4 border-success bg-success/90">
        <span id="bulkToastMsgUsers"></span>
    </div>

    <!-- Filters -->
    <form id="usersFilterForm" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-lighter mb-8" data-url="{{ route('admin.users.data') }}">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Search User</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-light"></i>
                    <input name="search" type="text" placeholder="Search by name, email or phone..." value="{{ request('search') }}" class="w-full pl-11 pr-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">User Type</label>
                <select name="type" class="w-full px-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm appearance-none">
                    <option value="user" {{ request('type', 'user') === 'user' ? 'selected' : '' }}>Regular User</option>
                    <option value="astrologer" {{ request('type') === 'astrologer' ? 'selected' : '' }}>Astrologer</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Status</label>
                <select name="status" class="w-full px-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm appearance-none">
                    <option value="" {{ request('status') === null ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" id="applyUsersFilterBtn" class="w-full bg-dark text-white py-3 rounded-xl font-bold hover:bg-black transition-all">Filter Results</button>
            </div>
        </div>
    </form>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-lighter overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="usersTable">
                <thead class="bg-light/50 border-b border-gray-lighter">
                    <tr>
                        <th class="px-6 py-4 text-center">
                            <input type="checkbox" id="selectAllUsers" class="form-checkbox h-4 w-4 text-primary rounded focus:ring-primary">
                        </th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray uppercase tracking-wider">User Info</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray uppercase tracking-wider text-center">Wallet</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray uppercase tracking-wider text-center">Type</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-lighter" id="usersTableBody">
                    <!-- Rows injected via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Empty state -->
        <div id="usersEmptyState" class="hidden px-6 py-10 text-center text-gray">
            No users found.
        </div>

        <!-- Pagination -->
        <div id="usersPagination" class="px-6 py-5 border-t border-gray-lighter flex flex-col md:flex-row justify-between items-center gap-4 bg-light/20">
            <div class="text-xs font-bold text-gray uppercase tracking-widest">
                Showing <span id="usersShowingStart">0</span> to <span id="usersShowingEnd">0</span> of <span id="usersTotal">0</span> entries
            </div>
            <div id="usersPaginationLinks"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const tableBody = document.getElementById('usersTableBody');
    const emptyState = document.getElementById('usersEmptyState');
    const paginationContainer = document.getElementById('usersPagination');
    const paginationLinks = document.getElementById('usersPaginationLinks');
    const filterForm = document.getElementById('usersFilterForm');
    const applyBtn = document.getElementById('applyUsersFilterBtn');
    const selectAllCb = document.getElementById('selectAllUsers');
    const bulkDeleteBtn = document.getElementById('bulkDeleteUsersBtn');
    const toast = document.getElementById('bulkToastUsers');
    const toastMsg = document.getElementById('bulkToastMsgUsers');

    let pollTimer = null;
    let currentUrl = filterForm.dataset.url;
    let isPolling = true;

    // Show toast notification
    function showToast(msg, type = 'success') {
        toastMsg.textContent = msg;
        toast.className = 'fixed top-4 right-4 z-50 px-4 py-3 rounded-xl shadow-lg text-white font-medium border-l-4 transition-all duration-300';
        if (type === 'success') {
            toast.classList.add('border-success', 'bg-success/90');
        } else {
            toast.classList.add('border-danger', 'bg-danger/90');
        }
        toast.classList.remove('hidden');
        setTimeout(() => { toast.classList.add('hidden'); }, 4000);
    }

    // Build table rows from JSON data
    function buildRows(data) {
        if (!data || data.length === 0) {
            tableBody.innerHTML = '';
            emptyState.classList.remove('hidden');
            paginationContainer.classList.add('hidden');
            bulkDeleteBtn.disabled = true;
            return;
        }
        emptyState.classList.add('hidden');
        paginationContainer.classList.remove('hidden');

        let html = '';
        data.forEach(function (u) {
            const statusClass = u.status_key === 'active' ? 'bg-success/10 text-success' : 'bg-gray-lighter text-gray';
            html += `
            <tr class="hover:bg-light/30 transition-colors group user-row" data-id="${u.id}">
                <td class="px-6 py-4 text-center">
                    <input type="checkbox" class="row-checkbox form-checkbox h-4 w-4 text-primary rounded focus:ring-primary" value="${u.id}">
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-linear-to-br from-primary/20 to-primary/40 text-primary flex items-center justify-center font-black text-sm group-hover:scale-110 transition-transform">
                            ${(u.name || 'U').charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-dark group-hover:text-primary transition-colors">${u.name}</div>
                            <div class="text-[10px] font-bold text-gray uppercase tracking-tighter">ID: #USR-${u.id}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-xs font-semibold text-dark">${u.email}</div>
                    <div class="text-[10px] text-gray">${u.phone}</div>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="text-xs font-black text-dark">₹${u.wallet}</div>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase ${u.user_type === 'astrologer' ? 'bg-primary/10 text-primary' : 'bg-info/10 text-info'}">
                        ${u.user_type.charAt(0).toUpperCase() + u.user_type.slice(1)}
                    </span>
                </td>
                <td class="px-6 py-4 text-xs font-semibold text-gray">${u.joined}</td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 ${statusClass} text-[10px] font-black rounded-full uppercase">${u.status}</span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end gap-2 translate-x-2 group-hover:translate-x-0 transition-transform">
                        <a href="{{ route('admin.users.show', '0') }}/".replace('0', ${u.id}) class="w-8 h-8 rounded-lg bg-info/10 text-info hover:bg-info hover:text-white transition-all flex items-center justify-center" title="View Details">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        <a href="{{ route('admin.users.edit', '0') }}/".replace('0', ${u.id}) class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary hover:bg-secondary hover:text-white transition-all flex items-center justify-center" title="Edit User">
                            <i class="fas fa-edit text-xs"></i>
                        </a>
                        <button onclick="confirmDeleteSingle(${u.id}, '${u.name.replace(/'/g, "\\'")}')" class="w-8 h-8 rounded-lg bg-danger/10 text-danger hover:bg-danger hover:text-white transition-all flex items-center justify-center" title="Delete User">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </td>
            </tr>`;
        });
        tableBody.innerHTML = html;
        updateBulkButton();
    }

    // Update bulk delete button state based on selected checkboxes
    function updateBulkButton() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        bulkDeleteBtn.disabled = checked.length === 0;
    }

    // Fetch table data via AJAX
    function fetchUsers(page = 1) {
        const formData = new FormData(filterForm);
        formData.set('page', page);

        fetch(currentUrl + '?' + new URLSearchParams(formData), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        })
        .then(res => res.json())
        .then(result => {
            buildRows(result.data || []);
            document.getElementById('totalUsers').textContent = result.total || 0;
            document.getElementById('usersShowingStart').textContent = result.data && result.data.length ? ((result.current - 1) * 15 + 1) : 0;
            document.getElementById('usersShowingEnd').textContent = result.data && result.data.length ? Math.min(result.current * 15, result.total) : 0;
            document.getElementById('usersTotal').textContent = result.total || 0;
            renderPagination(result);
        })
        .catch(err => {
            console.error('Users AJAX error:', err);
        });
    }

    // Render pagination links
    function renderPagination(result) {
        let links = '';
        const current = parseInt(result.current) || 1;
        const last = parseInt(result.last) || 1;
        const total = parseInt(result.total) || 0;

        if (last <= 1) {
            paginationLinks.innerHTML = '';
            return;
        }

        const range = 2;
        let start = Math.max(1, current - range);
        let end = Math.min(last, current + range);

        if (current > 1) {
            links += `<a href="#" data-page="${current - 1}" class="px-3 py-2 text-sm text-dark hover:bg-light rounded">Prev</a>`;
        }
        if (start > 1) {
            links += `<a href="#" data-page="1" class="px-3 py-2 text-sm text-dark hover:bg-light rounded">1</a>`;
            if (start > 2) links += `<span class="px-3 py-2 text-sm text-gray">...</span>`;
        }
        for (let i = start; i <= end; i++) {
            links += `<a href="#" data-page="${i}" class="px-3 py-2 text-sm font-bold rounded ${i === current ? 'bg-primary text-white' : 'text-dark hover:bg-light'}">${i}</a>`;
        }
        if (end < last) {
            if (end < last - 1) links += `<span class="px-3 py-2 text-sm text-gray">...</span>`;
            links += `<a href="#" data-page="${last}" class="px-3 py-2 text-sm text-dark hover:bg-light rounded">${last}</a>`;
        }
        if (current < last) {
            links += `<a href="#" data-page="${current + 1}" class="px-3 py-2 text-sm text-dark hover:bg-light rounded">Next</a>`;
        }
        paginationLinks.innerHTML = links;

        paginationLinks.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                fetchUsers(this.dataset.page);
            });
        });
    }

    // Start/stop polling
    function startPolling() {
        if (pollTimer) clearInterval(pollTimer);
        if (isPolling) {
            pollTimer = setInterval(() => fetchUsers(), 5000);
        }
    }

    // Initial load
    fetchUsers();
    startPolling();

    // Select all / deselect all
    selectAllCb.addEventListener('change', function () {
        document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
        updateBulkButton();
    });

    // Row checkbox change (delegated)
    tableBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('row-checkbox')) {
            updateBulkButton();
            const all = document.querySelectorAll('.row-checkbox').length;
            const checked = document.querySelectorAll('.row-checkbox:checked').length;
            selectAllCb.checked = all > 0 && all === checked;
            selectAllCb.indeterminate = checked > 0 && checked < all;
        }
    });

    // Filter form submit via AJAX
    applyBtn.addEventListener('click', function () {
        fetchUsers(1);
    });

    filterForm.addEventListener('change', function () {
        fetchUsers(1);
    });

    // Bulk delete
    bulkDeleteBtn.addEventListener('click', function () {
        const ids = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
        if (ids.length === 0) return;
        if (!confirm(`Are you sure you want to delete ${ids.length} selected user(s)? This cannot be undone.`)) return;

        fetch(currentUrl.replace('/data', '/bulk-delete'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ ids: ids }),
        })
        .then(res => res.json())
        .then(result => {
            if (result.status === 'success') {
                showToast(result.message || 'User(s) deleted successfully.');
                fetchUsers(1);
                startPolling();
            } else {
                showToast(result.message || 'Delete failed.', 'error');
            }
        })
        .catch(err => {
            console.error('Bulk delete error:', err);
            showToast('Delete failed. See console for details.', 'error');
        });
    });
});

function confirmDeleteSingle(id, name) {
    if (!confirm(`Are you sure you want to delete user "${name}"?`)) return;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `{{ route('admin.users.destroy', '0') }}`.replace('0', id);
    form.innerHTML = `<input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE">`;
    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush