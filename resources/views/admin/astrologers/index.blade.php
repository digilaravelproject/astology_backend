@extends('admin.layouts.app')

@section('content')
<div>
    <!-- Page Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-dark mb-1">Astrologer Partners</h1>
            <p class="text-sm text-gray font-medium">Manage and verify astrologer professionals on the platform.</p>
            <div class="text-xs text-gray mt-1">Total astrologers: <span id="totalAstrologers" class="font-bold text-dark">{{ $totalAstrologers }}</span></div>
        </div>
        <div class="flex items-center gap-2">
            <button id="bulkDeleteAstroBtn" disabled
                    class="bg-danger text-white px-5 py-2.5 rounded-xl font-bold shadow-lg hover:bg-danger-dark transition-all flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
            <a href="{{ route('admin.astrologers.create') }}" class="bg-primary text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all flex items-center gap-2">
                <i class="fas fa-user-tie"></i> Add New Astrologer
            </a>
        </div>
    </div>

    <!-- Bulk action toast -->
    <div id="bulkToastAstro" class="fixed top-4 right-4 z-50 hidden px-4 py-3 rounded-xl shadow-lg text-white font-medium border-l-4 border-success bg-success/90">
        <span id="bulkToastMsgAstro"></span>
    </div>

    <!-- Filters -->
    <form id="astrologersFilterForm" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-lighter mb-8" data-url="{{ route('admin.astrologers.data') }}">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Search Professionals</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-light"></i>
                    <input name="search" value="{{ request('search') }}" type="text" placeholder="Search by name, email or phone..." class="w-full pl-11 pr-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Status</label>
                <select name="status" class="w-full px-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm appearance-none">
                    <option value="" {{ request('status') === null ? 'selected' : '' }}>All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" id="applyAstroFilterBtn" class="w-full bg-dark text-white py-3 rounded-xl font-bold hover:bg-black transition-all">Filter Experts</button>
            </div>
        </div>
    </form>

    <!-- Astrologers Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-lighter overflow-hidden">
        <div class="overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
            <table class="w-full text-left border-collapse min-w-[640px]" id="astrologersTable">
                <thead class="bg-light/50 border-b border-gray-lighter">
                    <tr>
                        <th class="px-4 sm:px-6 py-4 text-center">
                            <input type="checkbox" id="selectAllAstro" class="form-checkbox h-4 w-4 text-primary rounded focus:ring-primary">
                        </th>
                        <th class="px-4 sm:px-6 py-4 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider">Astrologer</th>
                        <th class="px-4 sm:px-6 py-4 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider">Expertise & Exp.</th>
                        <th class="px-4 sm:px-6 py-4 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider text-center">Languages</th>
                        <th class="px-4 sm:px-6 py-4 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider text-center">Joined</th>
                        <th class="px-4 sm:px-6 py-4 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider">Status</th>
                        <th class="px-4 sm:px-6 py-4 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-lighter" id="astrologersTableBody">
                    <!-- Rows injected via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Empty state -->
        <div id="astrologersEmptyState" class="hidden px-6 py-10 text-center text-gray text-xs italic">
            No astrologers found matching your criteria.
        </div>

        <!-- Pagination -->
        <div id="astrologersPagination" class="px-6 py-6 border-t border-gray-lighter flex flex-col md:flex-row justify-between items-center gap-4 bg-light/20">
            <div class="text-xs font-bold text-gray uppercase tracking-widest">
                Showing <span id="astroShowingStart">0</span> to <span id="astroShowingEnd">0</span> of <span id="astroTotal">0</span> astrologers
            </div>
            <div id="astroPaginationLinks"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const tableBody = document.getElementById('astrologersTableBody');
    const emptyState = document.getElementById('astrologersEmptyState');
    const paginationContainer = document.getElementById('astrologersPagination');
    const paginationLinks = document.getElementById('astroPaginationLinks');
    const filterForm = document.getElementById('astrologersFilterForm');
    const applyBtn = document.getElementById('applyAstroFilterBtn');
    const selectAllCb = document.getElementById('selectAllAstro');
    const bulkDeleteBtn = document.getElementById('bulkDeleteAstroBtn');
    const toast = document.getElementById('bulkToastAstro');
    const toastMsg = document.getElementById('bulkToastMsgAstro');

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
        data.forEach(function (a) {
            const statusClass = a.status_key === 'approved' ? 'bg-success/10 text-success border-success/30' :
                               a.status_key === 'pending' ? 'bg-accent/10 text-accent border-accent/30' :
                                                            'bg-danger/10 text-danger border-danger/30';
            const photoUrl = a.photo || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(a.name || 'Astrologer') + '&background=E8C461&color=fff&bold=true';
            html += `
            <tr class="hover:bg-light/30 transition-colors group astro-row" data-id="${a.id}">
                <td class="px-4 sm:px-6 py-4 text-center">
                    <input type="checkbox" class="row-checkbox form-checkbox h-4 w-4 text-primary rounded focus:ring-primary" value="${a.id}">
                </td>
                <td class="px-4 sm:px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-linear-to-br from-primary/10 to-primary/30 p-0.5 border border-primary/20 overflow-hidden shrink-0">
                            <img src="${photoUrl}" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(a.name || 'Astrologer')}&background=E8C461&color=fff&bold=true';" class="w-full h-full object-cover rounded-xl" alt="${a.name}">
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-black text-dark group-hover:text-primary transition-colors truncate">${a.name}</div>
                            <div class="text-[10px] sm:text-[11px] font-bold text-gray-light">ID: #USR-${a.id}</div>
                        </div>
                    </div>
                </td>
                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                    <div class="text-xs font-black text-dark">${a.expertise}</div>
                    <div class="text-[10px] font-bold text-gray uppercase">${a.experience} Exp</div>
                </td>
                <td class="px-4 sm:px-6 py-4 text-center">
                    <div class="flex flex-wrap justify-center gap-1">
                        ${(a.languages || '').split(',').filter(Boolean).map(lang => `<span class="px-2 py-0.5 bg-light border border-gray-lighter text-[9px] font-black text-gray rounded uppercase">${lang.trim()}</span>`).join('')}
                    </div>
                </td>
                <td class="px-4 sm:px-6 py-4 text-center text-xs font-semibold text-gray whitespace-nowrap">${a.joined}</td>
                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 ${statusClass} text-[10px] font-black rounded-full uppercase border">${a.status}</span>
                </td>
                <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.astrologers.show', '0') }}/".replace('0', ${a.id}) class="w-8 h-8 rounded-lg bg-light text-gray hover:text-dark hover:bg-gray-200 transition-all flex items-center justify-center text-xs shadow-xs" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.astrologers.edit', '0') }}/".replace('0', ${a.id}) class="w-8 h-8 rounded-lg bg-light text-gray hover:text-primary hover:bg-primary/10 transition-all flex items-center justify-center text-xs shadow-xs" title="Edit Astrologer">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="confirmDeleteSingleAstro(${a.id}, '${a.name.replace(/'/g, "\\'")}')" class="w-8 h-8 rounded-lg bg-light text-gray hover:text-danger hover:bg-danger/10 transition-all flex items-center justify-center text-xs shadow-xs cursor-pointer" title="Delete Astrologer">
                            <i class="fas fa-trash-alt"></i>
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
    function fetchAstrologers(page = 1) {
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
            document.getElementById('totalAstrologers').textContent = result.total || 0;
            document.getElementById('astroShowingStart').textContent = result.data && result.data.length ? ((result.current - 1) * 15 + 1) : 0;
            document.getElementById('astroShowingEnd').textContent = result.data && result.data.length ? Math.min(result.current * 15, result.total) : 0;
            document.getElementById('astroTotal').textContent = result.total || 0;
            renderPagination(result);
        })
        .catch(err => {
            console.error('Astrologers AJAX error:', err);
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
                fetchAstrologers(this.dataset.page);
            });
        });
    }

    // Start/stop polling
    function startPolling() {
        if (pollTimer) clearInterval(pollTimer);
        if (isPolling) {
            pollTimer = setInterval(() => fetchAstrologers(), 5000);
        }
    }

    // Initial load
    fetchAstrologers();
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
        fetchAstrologers(1);
    });

    filterForm.addEventListener('change', function () {
        fetchAstrologers(1);
    });

    // Bulk delete
    bulkDeleteBtn.addEventListener('click', function () {
        const ids = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
        if (ids.length === 0) return;
        if (!confirm(`Are you sure you want to delete ${ids.length} selected astrologer(s) and all associated data? This cannot be undone.`)) return;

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
                showToast(result.message || 'Astrologer(s) deleted successfully.');
                fetchAstrologers(1);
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

function confirmDeleteSingleAstro(id, name) {
    if (!confirm(`Are you sure you want to permanently delete astrologer "${name}" and all associated data?`)) return;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `{{ route('admin.astrologers.destroy', '0') }}`.replace('0', id);
    form.innerHTML = `<input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE">`;
    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush