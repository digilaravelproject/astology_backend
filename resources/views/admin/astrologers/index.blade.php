@extends('admin.layouts.app')

@section('content')
<div>
    <!-- Page Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl md:text-3xl font-bold text-dark">Astrologer Partners</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-success/10 text-success text-[10px] font-black uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-success animate-pulse"></span>
                    Live Refresh
                </span>
            </div>
            <p class="text-sm text-gray font-medium mt-1">Manage and verify astrologer professionals on the platform.</p>
            <div class="text-xs text-gray mt-1">Total astrologers: <span id="totalAstrologers" class="font-bold text-dark">{{ $totalAstrologers }}</span></div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" id="bulkDeleteAstroBtn" disabled
                    class="bg-danger text-white px-4 py-2.5 rounded-xl font-bold shadow-sm hover:bg-danger-dark transition-all flex items-center gap-2 text-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                <i class="fas fa-trash"></i>
                <span id="bulkDeleteAstroLabel">Delete Selected</span>
            </button>
            <a href="{{ route('admin.astrologers.create') }}" class="bg-primary text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all flex items-center gap-2 text-sm">
                <i class="fas fa-user-tie"></i> Add New Astrologer
            </a>
        </div>
    </div>

    <!-- Filters -->
    <form id="astrologersFilterForm" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-lighter mb-8" data-url="{{ route('admin.astrologers.data') }}" data-bulk-delete-url="{{ route('admin.astrologers.bulk-delete') }}">
        <div class="flex flex-col md:flex-row md:items-end gap-4">
            <div class="flex-1 min-w-0">
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Search Professionals</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-light"></i>
                    <input name="search" value="{{ request('search') }}" type="text" placeholder="Search by name, email or phone..." class="w-full pl-11 pr-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm">
                </div>
            </div>
            <div class="w-full md:w-44 shrink-0">
                <label class="block text-[10px] font-black text-gray uppercase mb-1 ml-1">Status</label>
                <select name="status" class="w-full px-4 py-3 bg-light/50 border border-gray-lighter rounded-xl focus:outline-none focus:border-primary/50 text-sm">
                    <option value="" {{ request('status') === null ? 'selected' : '' }}>All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="submit" id="applyAstroFilterBtn" class="bg-dark text-white py-3 px-6 rounded-xl font-bold text-sm hover:bg-black transition-all cursor-pointer whitespace-nowrap">
                    Filter Experts
                </button>
                <button type="button" id="refreshAstroBtn" style="width:46px;height:46px;" class="bg-light border border-gray-lighter text-gray hover:text-primary rounded-xl flex items-center justify-center transition-all cursor-pointer shrink-0" title="Refresh now">
                    <i class="fas fa-sync-alt text-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Astrologers Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-lighter overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="astrologersTable">
                <thead class="bg-light/50 border-b border-gray-lighter">
                    <tr>
                        <th class="px-3 py-3.5 w-10 text-center">
                            <input type="checkbox" id="selectAllAstro" class="h-4 w-4 accent-primary rounded cursor-pointer" title="Select all on this page">
                        </th>
                        <th class="px-3 py-3.5 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider">Astrologer</th>
                        <th class="px-3 py-3.5 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider">Expertise & Exp.</th>
                        <th class="px-3 py-3.5 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider text-center">Languages</th>
                        <th class="px-3 py-3.5 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider text-center">Joined</th>
                        <th class="px-3 py-3.5 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider text-center">Status</th>
                        <th class="px-3 py-3.5 text-[10px] sm:text-[11px] font-black text-gray uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-lighter" id="astrologersTableBody">
                    @forelse($astrologers as $astro)
                        @php
                            $profile = $astro->astrologer;
                            $expertise = $profile?->areas_of_expertise ? implode(', ', $profile->areas_of_expertise) : '-';
                            $languages = $profile?->languages ?? [];
                            $status = $profile?->status ?? 'pending';
                            $rawAstroPhoto = $astro->profile_photo ?: $profile?->profile_photo;
                            $astroPhotoUrl = \App\Helpers\MediaHelper::getFullUrl($rawAstroPhoto);
                            $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($astro->name) . '&background=E8C461&color=fff&bold=true';
                            $joinedIst = $astro->created_at?->copy()->setTimezone('Asia/Kolkata');
                        @endphp
                        <tr class="hover:bg-light/30 transition-colors group" data-id="{{ $astro->id }}">
                            <td class="px-3 py-3.5 text-center">
                                <input type="checkbox" class="row-checkbox h-4 w-4 accent-primary rounded cursor-pointer" value="{{ $astro->id }}">
                            </td>
                            <td class="px-3 py-3.5" style="max-width:210px;">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-linear-to-br from-primary/10 to-primary/30 p-0.5 border border-primary/20 overflow-hidden shrink-0">
                                        <img src="{{ $astroPhotoUrl ?: $fallbackAvatar }}" onerror="this.onerror=null; this.src='{{ $fallbackAvatar }}';" class="w-full h-full object-cover rounded-lg" alt="{{ $astro->name }}">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs sm:text-sm font-black text-dark leading-tight break-words">{{ $astro->name }}</div>
                                        <div class="text-[10px] font-bold text-gray-light">ID: #USR-{{ $astro->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3.5" style="max-width:230px;">
                                <div class="text-xs font-bold text-dark leading-snug break-words">{{ $expertise }}</div>
                                <div class="text-[10px] font-bold text-gray uppercase mt-0.5">{{ $profile?->years_of_experience ? $profile->years_of_experience . ' Years' : '-' }} Exp</div>
                            </td>
                            <td class="px-3 py-3.5 text-center" style="max-width:140px;">
                                <div class="flex flex-wrap justify-center gap-1">
                                    @foreach($languages as $lang)
                                        @if($lang)
                                            <span class="px-1.5 py-0.5 bg-light border border-gray-lighter text-[9px] font-black text-gray rounded uppercase">{{ $lang }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                <div class="text-xs font-semibold text-gray">{{ $joinedIst?->format('d M Y') ?? '-' }}</div>
                                @if($joinedIst)
                                    <div class="text-[10px] font-medium text-gray-light">{{ $joinedIst->format('h:i A') }} IST</div>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                <select data-status-id="{{ $astro->id }}" data-prev-value="{{ $status }}" data-name="{{ $astro->name }}"
                                        class="astro-status-select text-[11px] font-black px-2.5 py-1 rounded-lg border cursor-pointer focus:outline-none transition-all shadow-2xs
                                        {{ $status === 'approved' ? 'bg-success/10 text-success border-success/30 hover:bg-success/20' : '' }}
                                        {{ $status === 'pending' ? 'bg-accent/10 text-accent border-accent/30 hover:bg-accent/20' : '' }}
                                        {{ $status === 'rejected' ? 'bg-danger/10 text-danger border-danger/30 hover:bg-danger/20' : '' }}">
                                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </td>
                            <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.astrologers.show', $astro->id) }}" class="w-8 h-8 rounded-lg bg-light text-gray hover:text-dark hover:bg-gray-200 transition-all flex items-center justify-center text-xs shadow-xs" title="View Profile">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.astrologers.edit', $astro->id) }}" class="w-8 h-8 rounded-lg bg-light text-gray hover:text-primary hover:bg-primary/10 transition-all flex items-center justify-center text-xs shadow-xs" title="Edit Astrologer">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" data-delete-id="{{ $astro->id }}" data-delete-name="{{ $astro->name }}" class="single-delete-btn w-8 h-8 rounded-lg bg-light text-gray hover:text-danger hover:bg-danger/10 transition-all flex items-center justify-center text-xs shadow-xs cursor-pointer" title="Delete Astrologer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray text-xs italic">No astrologers found matching your criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="astrologersPagination" class="px-6 py-5 border-t border-gray-lighter flex flex-col md:flex-row justify-between items-center gap-4 bg-light/20">
            <div class="text-xs font-bold text-gray uppercase tracking-widest">
                Showing <span id="astroShowingStart">{{ $astrologers->firstItem() ?? 0 }}</span> to <span id="astroShowingEnd">{{ $astrologers->lastItem() ?? 0 }}</span> of <span id="astroTotal">{{ $astrologers->total() }}</span> astrologers
            </div>
            <div id="astroPaginationLinks" class="flex items-center gap-1 flex-wrap"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const filterForm = document.getElementById('astrologersFilterForm');
    const dataUrl = filterForm.dataset.url;
    const bulkDeleteUrl = filterForm.dataset.bulkDeleteUrl;
    const showUrlTemplate = @json(route('admin.astrologers.show', '__ID__'));
    const editUrlTemplate = @json(route('admin.astrologers.edit', '__ID__'));
    const destroyUrlTemplate = @json(route('admin.astrologers.destroy', '__ID__'));
    const statusUrlTemplate = @json(route('admin.astrologers.status', '__ID__'));

    const tableBody = document.getElementById('astrologersTableBody');
    const selectAllCb = document.getElementById('selectAllAstro');
    const bulkDeleteBtn = document.getElementById('bulkDeleteAstroBtn');
    const bulkDeleteLabel = document.getElementById('bulkDeleteAstroLabel');
    const refreshBtn = document.getElementById('refreshAstroBtn');
    const paginationLinks = document.getElementById('astroPaginationLinks');
    const searchInput = filterForm.querySelector('input[name="search"]');

    let currentPage = {{ $astrologers->currentPage() }};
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

    function statusSelectClasses(status) {
        if (status === 'approved') return 'bg-success/10 text-success border-success/30 hover:bg-success/20';
        if (status === 'rejected') return 'bg-danger/10 text-danger border-danger/30 hover:bg-danger/20';
        return 'bg-accent/10 text-accent border-accent/30 hover:bg-accent/20';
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
            tableBody.innerHTML = '<tr><td colspan="7" class="px-6 py-10 text-center text-gray text-xs italic">No astrologers found matching your criteria.</td></tr>';
            syncBulkUI();
            return;
        }

        const html = rows.map(a => {
            const idStr = String(a.id);
            const checkedAttr = selectedIds.has(idStr) ? 'checked' : '';
            const fallbackAvatar = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(a.name || 'Astrologer') + '&background=E8C461&color=fff&bold=true';
            const photoUrl = a.photo || fallbackAvatar;
            const langs = Array.isArray(a.languages) ? a.languages : String(a.languages || '').split(',').map(s => s.trim()).filter(Boolean);
            const langHtml = langs.map(lang => `<span class="px-2 py-0.5 bg-light border border-gray-lighter text-[9px] font-black text-gray rounded uppercase">${escapeHtml(lang)}</span>`).join('');
            const statusKey = a.status_key || 'pending';

            return `
            <tr class="hover:bg-light/30 transition-colors group" data-id="${escapeHtml(a.id)}">
                <td class="px-3 py-3.5 text-center">
                    <input type="checkbox" class="row-checkbox h-4 w-4 accent-primary rounded cursor-pointer" value="${escapeHtml(a.id)}" ${checkedAttr}>
                </td>
                <td class="px-3 py-3.5" style="max-width:210px;">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-linear-to-br from-primary/10 to-primary/30 p-0.5 border border-primary/20 overflow-hidden shrink-0">
                            <img src="${escapeHtml(photoUrl)}" onerror="this.onerror=null; this.src='${escapeHtml(fallbackAvatar)}';" class="w-full h-full object-cover rounded-lg" alt="${escapeHtml(a.name)}">
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-black text-dark leading-tight break-words">${escapeHtml(a.name)}</div>
                            <div class="text-[10px] font-bold text-gray-light">ID: #USR-${escapeHtml(a.id)}</div>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-3.5" style="max-width:230px;">
                    <div class="text-xs font-bold text-dark leading-snug break-words">${escapeHtml(a.expertise)}</div>
                    <div class="text-[10px] font-bold text-gray uppercase mt-0.5">${escapeHtml(a.experience)} Exp</div>
                </td>
                <td class="px-3 py-3.5 text-center" style="max-width:140px;">
                    <div class="flex flex-wrap justify-center gap-1">${langHtml}</div>
                </td>
                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                    <div class="text-xs font-semibold text-gray">${escapeHtml(a.joined)}</div>
                    ${a.joined_time ? `<div class="text-[10px] font-medium text-gray-light">${escapeHtml(a.joined_time)}</div>` : ''}
                </td>
                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                    <select data-status-id="${escapeHtml(a.id)}" data-prev-value="${escapeHtml(statusKey)}" data-name="${escapeHtml(a.name)}"
                            class="astro-status-select text-[11px] font-black px-2.5 py-1 rounded-lg border cursor-pointer focus:outline-none transition-all shadow-2xs ${statusSelectClasses(statusKey)}">
                        <option value="approved" ${statusKey === 'approved' ? 'selected' : ''}>Approved</option>
                        <option value="pending" ${statusKey === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="rejected" ${statusKey === 'rejected' ? 'selected' : ''}>Rejected</option>
                    </select>
                </td>
                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-1.5">
                        <a href="${showUrlTemplate.replace('__ID__', encodeURIComponent(a.id))}" class="w-8 h-8 rounded-lg bg-light text-gray hover:text-dark hover:bg-gray-200 transition-all flex items-center justify-center text-xs shadow-xs" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="${editUrlTemplate.replace('__ID__', encodeURIComponent(a.id))}" class="w-8 h-8 rounded-lg bg-light text-gray hover:text-primary hover:bg-primary/10 transition-all flex items-center justify-center text-xs shadow-xs" title="Edit Astrologer">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" data-delete-id="${escapeHtml(a.id)}" data-delete-name="${escapeHtml(a.name)}" class="single-delete-btn w-8 h-8 rounded-lg bg-light text-gray hover:text-danger hover:bg-danger/10 transition-all flex items-center justify-center text-xs shadow-xs cursor-pointer" title="Delete Astrologer">
                            <i class="fas fa-trash-alt"></i>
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

    function fetchAstrologers(page = currentPage, showSpin = false) {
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
            document.getElementById('totalAstrologers').textContent = result.total ?? 0;
            document.getElementById('astroShowingStart').textContent = result.from ?? 0;
            document.getElementById('astroShowingEnd').textContent = result.to ?? 0;
            document.getElementById('astroTotal').textContent = result.total ?? 0;
            renderPagination(result.current, result.last);
        })
        .catch(err => console.error('Astrologers AJAX error:', err))
        .finally(() => {
            isFetching = false;
            if (spinIcon) spinIcon.classList.remove('fa-spin');
        });
    }

    paginationLinks.addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-page]');
        if (!btn) return;
        fetchAstrologers(btn.dataset.page, true);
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

    tableBody.addEventListener('change', async function (e) {
        if (e.target.classList.contains('row-checkbox')) {
            const id = String(e.target.value);
            if (e.target.checked) {
                selectedIds.add(id);
            } else {
                selectedIds.delete(id);
            }
            syncBulkUI();
            return;
        }

        if (e.target.classList.contains('astro-status-select')) {
            const sel = e.target;
            const id = sel.dataset.statusId;
            const prev = sel.dataset.prevValue || 'pending';
            const next = sel.value;
            const name = sel.dataset.name || 'astrologer';
            const nextLabel = sel.options[sel.selectedIndex]?.text || next;

            const ok = await window.adminConfirm({
                title: 'Confirm Status Change',
                message: `Change status of ${name} to ${nextLabel}?`,
                confirmText: 'Yes, Change',
                danger: false,
            });
            if (!ok) {
                sel.value = prev;
                return;
            }

            fetch(statusUrlTemplate.replace('__ID__', encodeURIComponent(id)), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ status: next }),
            })
            .then(res => res.json().then(body => ({ ok: res.ok, body })))
            .then(({ ok, body }) => {
                if (ok && body.status === 'success') {
                    sel.dataset.prevValue = next;
                    sel.className = 'astro-status-select text-[11px] font-black px-2.5 py-1 rounded-lg border cursor-pointer focus:outline-none transition-all shadow-2xs ' + statusSelectClasses(next);
                    showToast(body.message || 'Status updated successfully.');
                } else {
                    sel.value = prev;
                    showToast(body.message || 'Failed to update status.', 'error');
                }
            })
            .catch(() => {
                sel.value = prev;
                showToast('Failed to update status.', 'error');
            });
        }
    });

    tableBody.addEventListener('click', async function (e) {
        const btn = e.target.closest('.single-delete-btn');
        if (!btn) return;
        const id = btn.dataset.deleteId;
        const name = btn.dataset.deleteName || 'this astrologer';

        const ok = await window.adminConfirm({
            title: 'Confirm Delete',
            message: `Are you sure you want to permanently delete astrologer "${name}" and all associated data?`,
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
        fetchAstrologers(1, true);
    });

    filterForm.querySelectorAll('select').forEach(sel => {
        sel.addEventListener('change', () => fetchAstrologers(1, true));
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => fetchAstrologers(1, true), 600);
    });

    refreshBtn.addEventListener('click', () => fetchAstrologers(currentPage, true));

    bulkDeleteBtn.addEventListener('click', async function () {
        const ids = Array.from(selectedIds);
        if (ids.length === 0) return;

        const ok = await window.adminConfirm({
            title: 'Confirm Bulk Delete',
            message: `Are you sure you want to delete ${ids.length} selected astrologer(s) and all associated data? This cannot be undone.`,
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
                showToast(body.message || 'Astrologer(s) deleted successfully.');
                fetchAstrologers(1, true);
            } else {
                showToast(body.message || 'Failed to delete selected astrologer(s).', 'error');
                syncBulkUI();
            }
        })
        .catch(() => {
            showToast('Delete failed. Please try again.', 'error');
            syncBulkUI();
        });
    });

    // Initial pagination render + 5-second real-time auto-refresh (skip while interacting with a status dropdown)
    renderPagination({{ $astrologers->currentPage() }}, {{ $astrologers->lastPage() }});
    setInterval(() => {
        if (document.hidden) return;
        if (document.activeElement && document.activeElement.classList.contains('astro-status-select')) return;
        fetchAstrologers(currentPage, false);
    }, 5000);
});
</script>
@endsection
