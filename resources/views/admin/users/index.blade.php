@extends('admin.layouts.app')

@section('content')
<div>
    <!-- Page Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl md:text-3xl font-bold text-dark">User Management</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-success/10 text-success text-[10px] font-black uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-success animate-pulse"></span>
                    Live Refresh
                </span>
            </div>
            <p class="text-sm text-gray font-medium mt-1">Manage all registered users on the platform.</p>
            <div class="text-xs text-gray mt-1">Total users (type = {{ $type }}): <span id="totalUsers" class="font-bold text-dark">{{ $users->total() }}</span></div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" id="bulkDeleteUsersBtn" disabled
                    class="bg-danger text-white px-4 py-2.5 rounded-xl font-bold shadow-sm hover:bg-danger-dark transition-all flex items-center gap-2 text-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                <i class="fas fa-trash"></i>
                <span id="bulkDeleteUsersLabel">Delete Selected</span>
            </button>
            <a href="{{ route('admin.users.create') }}" class="bg-primary text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all flex items-center gap-2 text-sm">
                <i class="fas fa-user-plus"></i> Add New User
            </a>
        </div>
    </div>

    <!-- Filters -->
    <form id="usersFilterForm" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-lighter mb-8" data-url="{{ route('admin.users.data') }}" data-bulk-delete-url="{{ route('admin.users.bulk-delete') }}">
        <div class="flex flex-col md:flex-row md:items-end gap-4">
            <div class="flex-1 min-w-0">
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Search User</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-light"></i>
                    <input name="search" type="text" placeholder="Search by name, email or phone..." value="{{ request('search') }}" class="w-full pl-11 pr-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm">
                </div>
            </div>
            <div class="w-full md:w-44 shrink-0">
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">User Type</label>
                <select name="type" class="w-full px-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm">
                    <option value="user" {{ request('type', 'user') === 'user' ? 'selected' : '' }}>Regular User</option>
                    <option value="astrologer" {{ request('type') === 'astrologer' ? 'selected' : '' }}>Astrologer</option>
                </select>
            </div>
            <div class="w-full md:w-40 shrink-0">
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Status</label>
                <select name="status" class="w-full px-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm">
                    <option value="" {{ request('status') === null ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="submit" id="applyUsersFilterBtn" class="bg-dark text-white py-3 px-6 rounded-xl font-bold text-sm hover:bg-black transition-all cursor-pointer whitespace-nowrap">
                    Filter Results
                </button>
                <button type="button" id="refreshUsersBtn" style="width:46px;height:46px;" class="bg-light border border-gray-lighter text-gray hover:text-primary rounded-xl flex items-center justify-center transition-all cursor-pointer shrink-0" title="Refresh now">
                    <i class="fas fa-sync-alt text-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-lighter overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[760px]" id="usersTable">
                <thead class="bg-light/50 border-b border-gray-lighter">
                    <tr>
                        <th class="px-3 py-3.5 w-10 text-center">
                            <input type="checkbox" id="selectAllUsers" class="h-4 w-4 accent-primary rounded cursor-pointer" title="Select all on this page">
                        </th>
                        <th class="px-3 py-3.5 text-[11px] font-black text-gray uppercase tracking-wider">User Info</th>
                        <th class="px-3 py-3.5 text-[11px] font-black text-gray uppercase tracking-wider">Contact</th>
                        <th class="px-3 py-3.5 text-[11px] font-black text-gray uppercase tracking-wider text-center">Wallet</th>
                        <th class="px-3 py-3.5 text-[11px] font-black text-gray uppercase tracking-wider text-center">Type</th>
                        <th class="px-3 py-3.5 text-[11px] font-black text-gray uppercase tracking-wider text-center">Joined</th>
                        <th class="px-3 py-3.5 text-[11px] font-black text-gray uppercase tracking-wider text-center">Status</th>
                        <th class="px-3 py-3.5 text-[11px] font-black text-gray uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-lighter" id="usersTableBody">
                    @forelse($users as $user)
                        @php
                            $walletBalance = optional($user->wallet)->balance ?? 0;
                            $statusLabel = $user->profile_completed ? 'Active' : 'Inactive';
                            $joinedIst = $user->created_at?->copy()->setTimezone('Asia/Kolkata');
                        @endphp
                        <tr class="hover:bg-light/30 transition-colors group" data-id="{{ $user->id }}">
                            <td class="px-3 py-3.5 text-center">
                                <input type="checkbox" class="row-checkbox h-4 w-4 accent-primary rounded cursor-pointer" value="{{ $user->id }}">
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-full bg-linear-to-br from-primary/20 to-primary/40 text-primary flex items-center justify-center font-black text-sm shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-dark break-words">{{ $user->name }}</div>
                                        <div class="text-[10px] font-bold text-gray uppercase tracking-tighter">ID: #USR-{{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="text-xs font-semibold text-dark break-all">{{ $user->email ?? '-' }}</div>
                                <div class="text-[10px] text-gray">{{ $user->phone ?? '-' }}</div>
                            </td>
                            <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                <div class="text-xs font-black text-dark">₹{{ number_format($walletBalance, 2) }}</div>
                            </td>
                            <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $user->user_type === 'astrologer' ? 'bg-primary/10 text-primary' : 'bg-info/10 text-info' }}">
                                    {{ ucfirst($user->user_type) }}
                                </span>
                            </td>
                            <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                <div class="text-xs font-semibold text-gray">{{ $joinedIst?->format('d M Y') ?? '-' }}</div>
                                @if($joinedIst)
                                    <div class="text-[10px] font-medium text-gray-light">{{ $joinedIst->format('h:i A') }} IST</div>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 {{ $statusLabel === 'Active' ? 'bg-success/10 text-success' : 'bg-gray-lighter text-gray' }} text-[10px] font-black rounded-full uppercase">{{ $statusLabel }}</span>
                            </td>
                            <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.users.show', $user->id) }}" class="w-8 h-8 rounded-lg bg-info/10 text-info hover:bg-info hover:text-white transition-all flex items-center justify-center" title="View Details">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary hover:bg-secondary hover:text-white transition-all flex items-center justify-center" title="Edit User">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <button type="button" data-delete-id="{{ $user->id }}" data-delete-name="{{ $user->name }}" class="single-delete-btn w-8 h-8 rounded-lg bg-danger/10 text-danger hover:bg-danger hover:text-white transition-all flex items-center justify-center cursor-pointer" title="Delete User">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-gray">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="usersPagination" class="px-6 py-5 border-t border-gray-lighter flex flex-col md:flex-row justify-between items-center gap-4 bg-light/20">
            <div class="text-xs font-bold text-gray uppercase tracking-widest">
                Showing <span id="usersShowingStart">{{ $users->firstItem() ?? 0 }}</span> to <span id="usersShowingEnd">{{ $users->lastItem() ?? 0 }}</span> of <span id="usersTotal">{{ $users->total() }}</span> entries
            </div>
            <div id="usersPaginationLinks" class="flex items-center gap-1 flex-wrap"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const filterForm = document.getElementById('usersFilterForm');
    const dataUrl = filterForm.dataset.url;
    const bulkDeleteUrl = filterForm.dataset.bulkDeleteUrl;
    const showUrlTemplate = @json(route('admin.users.show', '__ID__'));
    const editUrlTemplate = @json(route('admin.users.edit', '__ID__'));
    const destroyUrlTemplate = @json(route('admin.users.destroy', '__ID__'));

    const tableBody = document.getElementById('usersTableBody');
    const selectAllCb = document.getElementById('selectAllUsers');
    const bulkDeleteBtn = document.getElementById('bulkDeleteUsersBtn');
    const bulkDeleteLabel = document.getElementById('bulkDeleteUsersLabel');
    const refreshBtn = document.getElementById('refreshUsersBtn');
    const paginationLinks = document.getElementById('usersPaginationLinks');
    const searchInput = filterForm.querySelector('input[name="search"]');

    let currentPage = {{ $users->currentPage() }};
    let selectedIds = new Set();
    let isFetching = false;
    let searchTimer = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (ch) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
        });
    }

    function showToast(msg, type = 'success') {
        if (typeof window.adminToast === 'function') {
            window.adminToast(msg, type);
        }
    }

    function syncBulkUI() {
        const pageCheckboxes = Array.from(tableBody.querySelectorAll('.row-checkbox'));
        const checkedOnPage = pageCheckboxes.filter(cb => cb.checked).length;
        selectAllCb.checked = pageCheckboxes.length > 0 && checkedOnPage === pageCheckboxes.length;
        selectAllCb.indeterminate = checkedOnPage > 0 && checkedOnPage < pageCheckboxes.length;

        const count = selectedIds.size;
        bulkDeleteBtn.disabled = count === 0;
        bulkDeleteLabel.textContent = count > 0 ? `Delete Selected (${count})` : 'Delete Selected';
    }

    function renderRows(rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="8" class="px-6 py-10 text-center text-gray">No users found.</td></tr>';
            syncBulkUI();
            return;
        }

        const html = rows.map(u => {
            const idStr = String(u.id);
            const checkedAttr = selectedIds.has(idStr) ? 'checked' : '';
            const initial = escapeHtml((u.name || 'U').charAt(0).toUpperCase());
            const typeBadge = u.user_type === 'astrologer'
                ? 'bg-primary/10 text-primary'
                : 'bg-info/10 text-info';
            const statusBadge = u.status_key === 'active'
                ? 'bg-success/10 text-success'
                : 'bg-gray-lighter text-gray';
            const typeLabel = u.user_type ? (u.user_type.charAt(0).toUpperCase() + u.user_type.slice(1)) : 'User';

            return `
            <tr class="hover:bg-light/30 transition-colors group" data-id="${escapeHtml(u.id)}">
                <td class="px-3 py-3.5 text-center">
                    <input type="checkbox" class="row-checkbox h-4 w-4 accent-primary rounded cursor-pointer" value="${escapeHtml(u.id)}" ${checkedAttr}>
                </td>
                <td class="px-3 py-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-linear-to-br from-primary/20 to-primary/40 text-primary flex items-center justify-center font-black text-sm shrink-0">
                            ${initial}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-dark break-words">${escapeHtml(u.name)}</div>
                            <div class="text-[10px] font-bold text-gray uppercase tracking-tighter">ID: #USR-${escapeHtml(u.id)}</div>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-3.5">
                    <div class="text-xs font-semibold text-dark break-all">${escapeHtml(u.email)}</div>
                    <div class="text-[10px] text-gray">${escapeHtml(u.phone)}</div>
                </td>
                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                    <div class="text-xs font-black text-dark">₹${escapeHtml(u.wallet)}</div>
                </td>
                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase ${typeBadge}">
                        ${escapeHtml(typeLabel)}
                    </span>
                </td>
                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                    <div class="text-xs font-semibold text-gray">${escapeHtml(u.joined)}</div>
                    ${u.joined_time ? `<div class="text-[10px] font-medium text-gray-light">${escapeHtml(u.joined_time)}</div>` : ''}
                </td>
                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                    <span class="px-2.5 py-1 ${statusBadge} text-[10px] font-black rounded-full uppercase">${escapeHtml(u.status)}</span>
                </td>
                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                    <div class="flex justify-end gap-2">
                        <a href="${showUrlTemplate.replace('__ID__', encodeURIComponent(u.id))}" class="w-8 h-8 rounded-lg bg-info/10 text-info hover:bg-info hover:text-white transition-all flex items-center justify-center" title="View Details">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        <a href="${editUrlTemplate.replace('__ID__', encodeURIComponent(u.id))}" class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary hover:bg-secondary hover:text-white transition-all flex items-center justify-center" title="Edit User">
                            <i class="fas fa-edit text-xs"></i>
                        </a>
                        <button type="button" data-delete-id="${escapeHtml(u.id)}" data-delete-name="${escapeHtml(u.name)}" class="single-delete-btn w-8 h-8 rounded-lg bg-danger/10 text-danger hover:bg-danger hover:text-white transition-all flex items-center justify-center cursor-pointer" title="Delete User">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </td>
            </tr>`;
        }).join('');

        tableBody.innerHTML = html;
        syncBulkUI();
    }

    function renderPagination(current, last) {
        current = parseInt(current, 10) || 1;
        last = parseInt(last, 10) || 1;
        if (last <= 1) {
            paginationLinks.innerHTML = '';
            return;
        }

        const start = Math.max(1, current - 2);
        const end = Math.min(last, current + 2);
        let html = '';

        if (current > 1) {
            html += `<button type="button" data-page="${current - 1}" class="px-3 py-1.5 text-xs font-bold border border-gray-lighter rounded-lg bg-white text-dark hover:bg-light cursor-pointer">Prev</button>`;
        }
        if (start > 1) {
            html += `<button type="button" data-page="1" class="px-3 py-1.5 text-xs font-bold border border-gray-lighter rounded-lg bg-white text-dark hover:bg-light cursor-pointer">1</button>`;
            if (start > 2) html += `<span class="px-2 text-xs text-gray">...</span>`;
        }
        for (let i = start; i <= end; i++) {
            const active = i === current ? 'bg-primary text-white border-primary' : 'bg-white text-dark border-gray-lighter hover:bg-light';
            html += `<button type="button" data-page="${i}" class="px-3 py-1.5 text-xs font-bold border rounded-lg cursor-pointer ${active}">${i}</button>`;
        }
        if (end < last) {
            if (end < last - 1) html += `<span class="px-2 text-xs text-gray">...</span>`;
            html += `<button type="button" data-page="${last}" class="px-3 py-1.5 text-xs font-bold border border-gray-lighter rounded-lg bg-white text-dark hover:bg-light cursor-pointer">${last}</button>`;
        }
        if (current < last) {
            html += `<button type="button" data-page="${current + 1}" class="px-3 py-1.5 text-xs font-bold border border-gray-lighter rounded-lg bg-white text-dark hover:bg-light cursor-pointer">Next</button>`;
        }

        paginationLinks.innerHTML = html;
    }

    function fetchUsers(page = currentPage, showSpin = false) {
        if (isFetching) return;
        isFetching = true;
        currentPage = parseInt(page, 10) || 1;

        const spinIcon = refreshBtn.querySelector('i');
        if (showSpin && spinIcon) spinIcon.classList.add('fa-spin');

        const params = new URLSearchParams(new FormData(filterForm));
        params.set('page', currentPage);

        fetch(`${dataUrl}?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
        })
        .then(result => {
            const rows = result.data || [];
            renderRows(rows);
            document.getElementById('totalUsers').textContent = result.total ?? 0;
            document.getElementById('usersShowingStart').textContent = result.from ?? 0;
            document.getElementById('usersShowingEnd').textContent = result.to ?? 0;
            document.getElementById('usersTotal').textContent = result.total ?? 0;
            renderPagination(result.current, result.last);
        })
        .catch(err => console.error('Users AJAX error:', err))
        .finally(() => {
            isFetching = false;
            if (spinIcon) spinIcon.classList.remove('fa-spin');
        });
    }

    paginationLinks.addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-page]');
        if (!btn) return;
        fetchUsers(btn.dataset.page, true);
    });

    selectAllCb.addEventListener('change', function () {
        tableBody.querySelectorAll('.row-checkbox').forEach(cb => {
            cb.checked = this.checked;
            if (this.checked) {
                selectedIds.add(String(cb.value));
            } else {
                selectedIds.delete(String(cb.value));
            }
        });
        syncBulkUI();
    });

    tableBody.addEventListener('change', function (e) {
        if (!e.target.classList.contains('row-checkbox')) return;
        const id = String(e.target.value);
        if (e.target.checked) {
            selectedIds.add(id);
        } else {
            selectedIds.delete(id);
        }
        syncBulkUI();
    });

    tableBody.addEventListener('click', async function (e) {
        const btn = e.target.closest('.single-delete-btn');
        if (!btn) return;
        const id = btn.dataset.deleteId;
        const name = btn.dataset.deleteName || 'this user';

        const ok = await window.adminConfirm({
            title: 'Confirm Delete',
            message: `Are you sure you want to delete user "${name}"?`,
            confirmText: 'Yes, Delete',
            danger: true,
        });
        if (!ok) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = destroyUrlTemplate.replace('__ID__', encodeURIComponent(id));
        form.innerHTML = `<input type="hidden" name="_token" value="${escapeHtml(csrfToken)}"><input type="hidden" name="_method" value="DELETE">`;
        document.body.appendChild(form);
        form.submit();
    });

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        fetchUsers(1, true);
    });

    filterForm.querySelectorAll('select').forEach(sel => {
        sel.addEventListener('change', () => fetchUsers(1, true));
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => fetchUsers(1, true), 600);
    });

    refreshBtn.addEventListener('click', () => fetchUsers(currentPage, true));

    bulkDeleteBtn.addEventListener('click', async function () {
        const ids = Array.from(selectedIds);
        if (ids.length === 0) return;

        const ok = await window.adminConfirm({
            title: 'Confirm Bulk Delete',
            message: `Are you sure you want to delete ${ids.length} selected user(s)? This cannot be undone.`,
            confirmText: 'Yes, Delete All',
            danger: true,
        });
        if (!ok) return;

        bulkDeleteBtn.disabled = true;
        fetch(bulkDeleteUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ ids }),
        })
        .then(res => res.json().then(body => ({ ok: res.ok, body })))
        .then(({ ok, body }) => {
            if (ok && body.status === 'success') {
                selectedIds.clear();
                selectAllCb.checked = false;
                selectAllCb.indeterminate = false;
                showToast(body.message || 'User(s) deleted successfully.');
                fetchUsers(1, true);
            } else {
                showToast(body.message || 'Failed to delete selected user(s).', 'error');
                syncBulkUI();
            }
        })
        .catch(() => {
            showToast('Delete failed. Please try again.', 'error');
            syncBulkUI();
        });
    });

    // Initial pagination render + 5-second real-time auto-refresh
    renderPagination({{ $users->currentPage() }}, {{ $users->lastPage() }});
    setInterval(() => {
        if (!document.hidden) fetchUsers(currentPage, false);
    }, 5000);
});
</script>
@endsection
