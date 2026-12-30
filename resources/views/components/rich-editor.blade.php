@props([
    'id' => 'rich-content-' . \Illuminate\Support\Str::random(6),
    'name' => 'content',
    'value' => '',
    'label' => 'Article Content',
    'folder' => 'general',
    'uploadUrl' => null,
    'draftKey' => null,
    'showStats' => true,
    'rows' => 16,
    'maxHeight' => '70vh',
    'defaultSeoName' => '',
    'tip' => 'Click where you want an image or table, then use Image / Table. Select any text for quick formatting, or click an image to resize (S/M/L/XL), align, or move it.',
])

@php
    $resolvedUploadUrl = $uploadUrl ?: route('admin.editor.upload-image');
    $config = [
        'id' => $id,
        'folder' => $folder,
        'uploadUrl' => $resolvedUploadUrl,
        'csrfToken' => csrf_token(),
        'draftKey' => $draftKey,
        'defaultSeoName' => $defaultSeoName,
    ];
@endphp

@once
<style>
    [x-cloak] { display: none !important; }
    .sp-rich-editor-wrap,
    .sp-rich-editor-wrap > div {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    .sp-rich-editor-wrap > div {
        border: none !important;
        background: transparent !important;
        border-radius: 0 0 12px 12px !important;
    }
    .sp-rich-editor-wrap > div:has(.nicEdit-panelContain) {
        border-radius: 12px 12px 0 0 !important;
    }
    .sp-rich-editor-wrap .nicEdit-panelContain {
        position: relative !important;
        z-index: 20 !important;
        width: 100% !important;
        box-sizing: border-box !important;
        border: 1px solid #d1d5db !important;
        border-bottom: 1px solid #e5e7eb !important;
        border-radius: 12px 12px 0 0 !important;
        background: #f9fafb !important;
        padding: 8px 10px !important;
        box-shadow: 0 2px 8px rgba(17, 24, 39, 0.05) !important;
        overflow: visible !important;
    }
    .sp-rich-editor-wrap .nicEdit-panel {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 3px 3px !important;
        width: 100% !important;
        margin: 0 !important;
        overflow: visible !important;
    }
    .sp-rich-editor-wrap .nicEdit-buttonContain {
        margin: 0 !important;
        padding: 0 !important;
        float: none !important;
        width: 26px !important;
        height: 26px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 auto !important;
    }
    .sp-rich-editor-wrap .nicEdit-buttonContain > div {
        width: 26px !important;
        height: 26px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 6px !important;
        border: 1px solid #e5e7eb !important;
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        transition: all 0.15s ease !important;
    }
    .sp-rich-editor-wrap .nicEdit-buttonContain > div:hover {
        border-color: #8B0D31 !important;
        background: #fff5f7 !important;
    }
    .sp-rich-editor-wrap .nicEdit-button { margin: 0 !important; padding: 0 !important; }
    .sp-fmt-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        margin-left: 2px;
        flex: 0 0 auto;
    }
    .sp-fmt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        height: 26px;
        min-width: 96px;
        padding: 0 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #1f2937;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sp-fmt-btn:hover { border-color: #8B0D31; color: #8B0D31; }
    .sp-fmt-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        min-width: 150px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 12px 28px -8px rgba(17, 24, 39, 0.22);
        padding: 4px;
        z-index: 60;
        display: none;
    }
    .sp-fmt-menu.open { display: block; }
    .sp-fmt-menu button {
        width: 100%;
        text-align: left;
        padding: 6px 10px;
        border-radius: 7px;
        border: none;
        background: transparent;
        color: #1f2937;
        cursor: pointer;
        display: block;
    }
    .sp-fmt-menu button:hover { background: #fff5f7; color: #8B0D31; }
    .sp-tb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 26px;
        padding: 0 9px;
        margin-left: 2px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
        flex: 0 0 auto;
    }
    .sp-tb-btn-img { background: #fff5f7; color: #8B0D31; border-color: #fecdd3; }
    .sp-tb-btn-img:hover { background: #8B0D31; color: #ffffff; border-color: #8B0D31; }
    .sp-tb-btn-tbl { background: #fffbeb; color: #92400e; border-color: #fde68a; }
    .sp-tb-btn-tbl:hover { background: #d97706; color: #ffffff; border-color: #d97706; }
    .sp-rich-editor-wrap .nicEdit-main {
        width: 100% !important;
        box-sizing: border-box !important;
        border: 1px solid #d1d5db !important;
        border-top: none !important;
        border-radius: 0 0 12px 12px !important;
        background: #ffffff !important;
        padding: 16px !important;
        min-height: 360px !important;
        overflow-y: auto !important;
        scrollbar-width: thin;
        scrollbar-color: #d1d5db transparent;
        margin: 0 !important;
        font-family: inherit !important;
        font-size: 14px !important;
        line-height: 1.7 !important;
        color: #1f2937 !important;
        outline: none !important;
        overflow-wrap: anywhere !important;
    }
    .sp-rich-editor-wrap .nicEdit-main::-webkit-scrollbar { width: 6px; }
    .sp-rich-editor-wrap .nicEdit-main::-webkit-scrollbar-track { background: transparent; }
    .sp-rich-editor-wrap .nicEdit-main::-webkit-scrollbar-thumb { background-color: #d1d5db; border-radius: 999px; }
    .sp-rich-editor-wrap .nicEdit-main::-webkit-scrollbar-thumb:hover { background-color: #9ca3af; }
    .sp-rich-editor-wrap .nicEdit-main:focus {
        border-color: #8B0D31 !important;
        box-shadow: 0 0 0 3px rgba(139, 13, 49, 0.12) !important;
    }
    .sp-rich-editor-wrap .nicEdit-main h1 { font-size: 1.75rem; font-weight: 700; margin: 1.25rem 0 0.6rem; color: #111827; line-height: 1.25; }
    .sp-rich-editor-wrap .nicEdit-main h2 { font-size: 1.35rem; font-weight: 700; margin: 1.1rem 0 0.5rem; color: #111827; line-height: 1.3; }
    .sp-rich-editor-wrap .nicEdit-main h3 { font-size: 1.125rem; font-weight: 600; margin: 0.9rem 0 0.4rem; color: #1f2937; line-height: 1.35; }
    .sp-rich-editor-wrap .nicEdit-main h4 { font-size: 1rem; font-weight: 600; margin: 0.8rem 0 0.35rem; color: #1f2937; line-height: 1.4; }
    .sp-rich-editor-wrap .nicEdit-main h5 { font-size: 0.92rem; font-weight: 600; margin: 0.7rem 0 0.3rem; color: #374151; line-height: 1.4; }
    .sp-rich-editor-wrap .nicEdit-main h6 { font-size: 0.85rem; font-weight: 600; margin: 0.65rem 0 0.25rem; color: #4b5563; line-height: 1.4; text-transform: uppercase; letter-spacing: 0.03em; }
    .sp-rich-editor-wrap .nicEdit-main blockquote { margin: 0.9rem 0; padding: 0.6rem 0.9rem; border-left: 3px solid #D1A167; background: rgba(209, 161, 103, 0.08); border-radius: 0 8px 8px 0; font-style: italic; color: #374151; }
    .sp-rich-editor-wrap .nicEdit-main p { margin-bottom: 0.75rem; }
    .sp-rich-editor-wrap .nicEdit-main ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 0.75rem; }
    .sp-rich-editor-wrap .nicEdit-main ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 0.75rem; }
    .sp-rich-editor-wrap .nicEdit-main a { color: #8B0D31; text-decoration: underline; }
    .sp-rich-editor-wrap .nicEdit-main figure { margin: 1rem auto; position: relative; transition: box-shadow 0.15s ease; border-radius: 10px; }
    .sp-rich-editor-wrap .nicEdit-main figure.sp-img-selected,
    .sp-rich-editor-wrap .nicEdit-main img.sp-img-selected { outline: 2.5px solid #8B0D31; outline-offset: 2px; box-shadow: 0 0 0 5px rgba(139, 13, 49, 0.12); }
    .sp-rich-editor-wrap .nicEdit-main figure img { width: 100%; height: auto; border-radius: 10px; cursor: pointer; display: block; }
    .sp-rich-editor-wrap .nicEdit-main img { max-width: 100%; height: auto; border-radius: 10px; cursor: pointer; }
    .sp-rich-editor-wrap .nicEdit-main figcaption { font-size: 12px; color: #6b7280; text-align: center; margin-top: 6px; font-style: italic; }
    .sp-rich-editor-wrap .nicEdit-main .sp-img-sm { width: 35%; max-width: 100%; }
    .sp-rich-editor-wrap .nicEdit-main .sp-img-md { width: 55%; max-width: 100%; }
    .sp-rich-editor-wrap .nicEdit-main .sp-img-lg { width: 80%; max-width: 100%; }
    .sp-rich-editor-wrap .nicEdit-main .sp-img-full { width: 100%; }
    .sp-rich-editor-wrap .nicEdit-main .sp-align-left { margin: 1rem auto 1rem 0; }
    .sp-rich-editor-wrap .nicEdit-main .sp-align-center { margin: 1rem auto; }
    .sp-rich-editor-wrap .nicEdit-main .sp-align-right { margin: 1rem 0 1rem auto; }
    .sp-rich-editor-wrap .nicEdit-main table { width: 100%; border-collapse: collapse; margin: 1rem 0; font-size: 13.5px; border: 1px solid #d1d5db; }
    .sp-rich-editor-wrap .nicEdit-main th,
    .sp-rich-editor-wrap .nicEdit-main td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; }
    .sp-rich-editor-wrap .nicEdit-main th { background: #fdf6ec; font-weight: 600; color: #1f2937; }
    @media (max-width: 640px) {
        .sp-rich-editor-wrap .nicEdit-panelContain { padding: 6px !important; }
        .sp-rich-editor-wrap .nicEdit-panel { gap: 4px !important; }
        .sp-tb-btn { padding: 0 8px; }
    }
    @keyframes spRichSkeleton { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
    .sp-skeleton {
        background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
        background-size: 200% 100%;
        animation: spRichSkeleton 1.3s ease-in-out infinite;
    }
</style>
<script src="https://js.nicedit.com/nicEdit-latest.js"></script>
<script>
window.spRichEditor = function(cfg) {
    let editorInstance = null;

    return {
        editorReady: false,
        content: '',
        stats: { words: 0, readMins: 0, h2: 0 },
        lastEditorRange: null,

        // Selection formatting toolbar
        textBarVisible: false,
        textBarPos: { top: 80, left: 320 },

        // Selected image floating bar
        selectedImgNode: null,
        selectedImgSize: 'lg',
        selectedImgAlign: 'center',
        imgBarPos: { top: 80, left: 320 },

        // Modals
        showImgModal: false,
        inlineSeoName: cfg.defaultSeoName || '',
        inlineAlt: '',
        inlineCaption: '',
        inlineSize: 'lg',
        inlineAlign: 'center',
        inlineUploading: false,
        inlineError: '',

        showTableModal: false,
        tableRows: 3,
        tableCols: 3,
        tableHasHeader: true,
        tablePasteRaw: '',

        // Local draft autosave
        pendingDraft: null,
        draftSaveTimer: null,
        draftSavedLabel: '',

        getWrap() {
            return document.getElementById('sp-editor-wrap-' + cfg.id);
        },

        getMain() {
            const wrap = this.getWrap();
            return wrap ? wrap.querySelector('.nicEdit-main') : null;
        },

        recalcStats(html) {
            const plain = String(html || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
            const words = plain ? plain.split(' ').length : 0;
            const h2 = (String(html || '').match(/<h2[\s>]/gi) || []).length;
            this.stats = { words, readMins: words ? Math.max(1, Math.ceil(words / 200)) : 0, h2 };
        },

        emitChange() {
            this.recalcStats(this.content);
            this.$dispatch('rich-editor:change', {
                id: cfg.id,
                html: this.content,
                words: this.stats.words,
                readMins: this.stats.readMins,
                h2: this.stats.h2,
            });
            if (cfg.draftKey) this.scheduleDraftSave();
        },

        scheduleDraftSave() {
            clearTimeout(this.draftSaveTimer);
            this.draftSaveTimer = setTimeout(() => {
                try {
                    localStorage.setItem(cfg.draftKey, JSON.stringify({
                        content: this.content,
                        savedAt: Date.now(),
                    }));
                    this.draftSavedLabel = 'Draft saved';
                } catch (e) {}
            }, 2000);
        },

        checkSavedDraft() {
            if (!cfg.draftKey) return;
            try {
                const raw = localStorage.getItem(cfg.draftKey);
                if (!raw) return;
                const d = JSON.parse(raw);
                if (d && d.content && d.content !== this.content) {
                    this.pendingDraft = d;
                }
            } catch (e) {}
        },

        restoreDraft() {
            if (!this.pendingDraft) return;
            const html = String(this.pendingDraft.content || '');
            this.content = html;
            if (editorInstance) {
                editorInstance.setContent(html);
            } else {
                const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor(cfg.id) : null;
                if (ed) ed.setContent(html);
            }
            this.pendingDraft = null;
            this.emitChange();
        },

        discardDraft() {
            if (cfg.draftKey) {
                try { localStorage.removeItem(cfg.draftKey); } catch (e) {}
            }
            this.pendingDraft = null;
            this.draftSavedLabel = '';
        },

        clearDraft() {
            clearTimeout(this.draftSaveTimer);
            if (cfg.draftKey) {
                try { localStorage.removeItem(cfg.draftKey); } catch (e) {}
            }
        },

        saveEditorRange() {
            const main = this.getMain();
            const sel = window.getSelection();
            if (!main || !sel || !sel.rangeCount) return;
            const range = sel.getRangeAt(0);
            if (main.contains(range.commonAncestorContainer)) {
                this.lastEditorRange = range.cloneRange();
            }
        },

        syncEditorNow() {
            const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor(cfg.id) : null;
            if (ed) {
                ed.saveContent();
                this.content = ed.getContent();
                this.emitChange();
            }
        },

        insertHtmlAtCursor(html) {
            const main = this.getMain();
            const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor(cfg.id) : null;
            if (!main || !ed) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            const range = (sel && sel.rangeCount && main.contains(sel.getRangeAt(0).commonAncestorContainer))
                ? sel.getRangeAt(0) : null;
            if (range) {
                range.deleteContents();
                const temp = document.createElement('div');
                temp.innerHTML = html;
                const frag = document.createDocumentFragment();
                let lastNode = null;
                while (temp.firstChild) lastNode = frag.appendChild(temp.firstChild);
                range.insertNode(frag);
                if (lastNode) {
                    range.setStartAfter(lastNode);
                    range.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(range);
                    this.lastEditorRange = range.cloneRange();
                }
            } else {
                ed.setContent(ed.getContent() + html);
            }
            this.syncEditorNow();
        },

        updateTextBar() {
            const main = this.getMain();
            const sel = window.getSelection();
            if (!main || !sel || !sel.rangeCount || sel.isCollapsed || this.selectedImgNode) {
                this.textBarVisible = false;
                return;
            }
            const range = sel.getRangeAt(0);
            if (!main.contains(range.commonAncestorContainer)) {
                this.textBarVisible = false;
                return;
            }
            const rect = range.getBoundingClientRect();
            if (!rect || (rect.width === 0 && rect.height === 0)) {
                this.textBarVisible = false;
                return;
            }
            this.lastEditorRange = range.cloneRange();
            this.textBarVisible = true;
            this.$nextTick(() => {
                const bar = this.$refs.textFloatingBar;
                const barW = bar ? bar.offsetWidth : 520;
                const barH = bar ? bar.offsetHeight : 44;
                const gap = 10;
                const halfW = Math.min(barW / 2, window.innerWidth / 2 - 12);
                const left = Math.min(Math.max(rect.left + rect.width / 2, halfW + 12), window.innerWidth - halfW - 12);
                const top = rect.top > barH + gap + 12 ? rect.top - barH - gap : rect.bottom + gap;
                this.textBarPos = { top: Math.max(12, Math.round(top)), left: Math.round(left) };
            });
        },

        applyInlineCmd(cmd) {
            const main = this.getMain();
            if (!main) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            document.execCommand(cmd, false, null);
            this.syncEditorNow();
            this.$nextTick(() => this.updateTextBar());
        },

        applyQuickFormat(tag) {
            const main = this.getMain();
            if (!main) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            document.execCommand('formatBlock', false, '<' + tag + '>');
            if (tag === 'p') {
                const activeSel = window.getSelection();
                const anchorEl = activeSel && activeSel.anchorNode
                    ? (activeSel.anchorNode.nodeType === 1 ? activeSel.anchorNode : activeSel.anchorNode.parentElement)
                    : null;
                const h1Parent = anchorEl ? anchorEl.closest('h1') : null;
                if (h1Parent && main.contains(h1Parent)) {
                    if (h1Parent.querySelector('p, div, h2, h3, h4, ul, ol, blockquote')) {
                        while (h1Parent.firstChild) h1Parent.parentNode.insertBefore(h1Parent.firstChild, h1Parent);
                        h1Parent.parentNode.removeChild(h1Parent);
                    } else {
                        const pEl = document.createElement('p');
                        while (h1Parent.firstChild) pEl.appendChild(h1Parent.firstChild);
                        h1Parent.parentNode.replaceChild(pEl, h1Parent);
                    }
                }
            }
            this.syncEditorNow();
            this.textBarVisible = false;
        },

        applyQuickLink() {
            const url = prompt('Enter URL (https://...):', 'https://');
            if (!url || !url.trim() || url.trim() === 'https://') return;
            const main = this.getMain();
            if (!main) return;
            main.focus();
            const sel = window.getSelection();
            if (this.lastEditorRange && main.contains(this.lastEditorRange.commonAncestorContainer)) {
                sel.removeAllRanges();
                sel.addRange(this.lastEditorRange);
            }
            document.execCommand('createLink', false, url.trim());
            this.syncEditorNow();
            this.textBarVisible = false;
        },

        positionImgBar() {
            const node = this.selectedImgNode;
            if (!node) return;
            const rect = node.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const clampedX = Math.max(200, Math.min(window.innerWidth - 200, centerX));
            let topY = rect.top - 52;
            if (topY < 76) topY = Math.min(window.innerHeight - 60, Math.max(76, rect.top + 12));
            this.imgBarPos = { top: Math.round(topY), left: Math.round(clampedX) };
        },

        clearSelectedImg() {
            const main = this.getMain();
            if (main) main.querySelectorAll('.sp-img-selected').forEach(el => el.classList.remove('sp-img-selected'));
            this.selectedImgNode = null;
        },

        setSelectedImgSize(size) {
            if (!this.selectedImgNode) return;
            this.selectedImgNode.classList.remove('sp-img-sm', 'sp-img-md', 'sp-img-lg', 'sp-img-full');
            this.selectedImgNode.classList.add('sp-img-' + size);
            this.selectedImgSize = size;
            this.syncEditorNow();
            this.$nextTick(() => this.positionImgBar());
        },

        setSelectedImgAlign(align) {
            if (!this.selectedImgNode) return;
            this.selectedImgNode.classList.remove('sp-align-left', 'sp-align-center', 'sp-align-right');
            this.selectedImgNode.classList.add('sp-align-' + align);
            this.selectedImgAlign = align;
            this.syncEditorNow();
            this.$nextTick(() => this.positionImgBar());
        },

        moveSelectedImg(dir) {
            const node = this.selectedImgNode;
            const main = this.getMain();
            if (!node || !main) return;
            if (dir < 0 && node.previousElementSibling) {
                main.insertBefore(node, node.previousElementSibling);
                node.scrollIntoView({ behavior: 'smooth', block: 'center' });
                this.syncEditorNow();
                setTimeout(() => this.positionImgBar(), 250);
            } else if (dir > 0 && node.nextElementSibling) {
                main.insertBefore(node.nextElementSibling, node);
                node.scrollIntoView({ behavior: 'smooth', block: 'center' });
                this.syncEditorNow();
                setTimeout(() => this.positionImgBar(), 250);
            }
        },

        removeSelectedImg() {
            if (!this.selectedImgNode) return;
            this.selectedImgNode.remove();
            this.selectedImgNode = null;
            this.syncEditorNow();
        },

        openTableModal() {
            this.tablePasteRaw = '';
            this.showTableModal = true;
        },

        insertTable() {
            const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            let rows = [];
            const raw = (this.tablePasteRaw || '').trim();
            if (raw) {
                rows = raw.split(/\r?\n/).filter(l => l.trim() !== '').map(line =>
                    line.includes('\t') ? line.split('\t') : line.split('|').map(c => c.trim()).filter((c, i, arr) => !(i === 0 && c === '') && !(i === arr.length - 1 && c === ''))
                );
            } else {
                const rCount = Math.min(20, Math.max(2, Number(this.tableRows) || 3));
                const cCount = Math.min(8, Math.max(2, Number(this.tableCols) || 3));
                for (let r = 0; r < rCount; r++) {
                    const row = [];
                    for (let c = 0; c < cCount; c++) {
                        row.push(this.tableHasHeader && r === 0 ? `Header ${c + 1}` : `Cell ${r + 1}.${c + 1}`);
                    }
                    rows.push(row);
                }
            }
            if (!rows.length) return;
            let html = '<div class="sp-table-scroll"><table>';
            rows.forEach((cells, rIdx) => {
                if (this.tableHasHeader && rIdx === 0) {
                    html += '<thead><tr>' + cells.map(c => `<th>${esc(c.trim())}</th>`).join('') + '</tr></thead><tbody>';
                } else {
                    if (rIdx === 0) html += '<tbody>';
                    html += '<tr>' + cells.map(c => `<td>${esc(c.trim())}</td>`).join('') + '</tr>';
                }
            });
            html += '</tbody></table></div><p><br></p>';
            this.insertHtmlAtCursor(html);
            this.showTableModal = false;
        },

        openImageModal() {
            this.inlineError = '';
            this.inlineCaption = '';
            this.inlineSize = 'lg';
            this.inlineAlign = 'center';
            this.showImgModal = true;
        },

        async uploadInlineImage() {
            const fileInput = this.$refs.inlineImgFile;
            const file = fileInput && fileInput.files && fileInput.files[0];
            if (!file) {
                this.inlineError = 'Please select an image file first.';
                return;
            }
            this.inlineUploading = true;
            this.inlineError = '';
            try {
                const fd = new FormData();
                fd.append('image', file);
                fd.append('folder', cfg.folder || 'general');
                fd.append('seo_name', this.inlineSeoName);
                fd.append('alt', this.inlineAlt);
                const res = await fetch(cfg.uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': cfg.csrfToken, 'Accept': 'application/json' },
                    body: fd
                });
                const json = await res.json();
                if (!res.ok || json.status !== 'success') {
                    this.inlineError = json.message || 'Upload failed. Please check image type/size.';
                    return;
                }
                const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                const cap = this.inlineCaption.trim();
                const fig = `<figure class="sp-img-${this.inlineSize} sp-align-${this.inlineAlign}"><img src="${esc(json.url)}" alt="${esc(json.alt || this.inlineAlt)}" loading="lazy" />${cap ? `<figcaption>${esc(cap)}</figcaption>` : ''}</figure><p><br></p>`;
                this.insertHtmlAtCursor(fig);
                fileInput.value = '';
                this.showImgModal = false;
            } catch (err) {
                this.inlineError = 'Network error while uploading image.';
            } finally {
                this.inlineUploading = false;
            }
        },

        init() {
            const ta = document.getElementById(cfg.id);
            this.content = ta ? ta.value : '';
            this.recalcStats(this.content);
            this.checkSavedDraft();

            // Auto-sync & clear draft when parent form submits (native OR programmatic)
            const cleanupForSubmit = () => {
                const main = this.getMain();
                if (main) main.querySelectorAll('.sp-img-selected').forEach(el => el.classList.remove('sp-img-selected'));
                const ed = typeof nicEditors !== 'undefined' ? nicEditors.findEditor(cfg.id) : null;
                if (ed) ed.saveContent();
                this.clearDraft();
            };
            const form = ta ? ta.closest('form') : null;
            if (form) form.addEventListener('submit', cleanupForSubmit);
            window.addEventListener('rich-editor:before-submit', (e) => {
                if (!e.detail || !e.detail.id || e.detail.id === cfg.id) cleanupForSubmit();
            });

            // Allow parent forms to pass updated SEO name/alt default
            window.addEventListener('rich-editor:set-meta', (e) => {
                if (e.detail && e.detail.id === cfg.id) {
                    if (typeof e.detail.seoName === 'string' && !this.inlineSeoName) this.inlineSeoName = e.detail.seoName;
                    if (typeof e.detail.alt === 'string' && !this.inlineAlt) this.inlineAlt = e.detail.alt;
                }
            });

            if (typeof bkLib === 'undefined' || !ta) return;

            const self = this;
            bkLib.onDomLoaded(() => {
                editorInstance = new nicEditor({
                    buttonList: [
                        'bold', 'italic', 'underline', 'strikethrough',
                        'left', 'center', 'right', 'justify',
                        'ol', 'ul', 'indent', 'outdent',
                        'link', 'unlink', 'removeformat', 'xhtml'
                    ]
                }).panelInstance(cfg.id);
                self.editorReady = true;

                const injectToolbarButtons = () => {
                    const wrap = self.getWrap();
                    const panel = wrap ? wrap.querySelector('.nicEdit-panel') : null;
                    if (!panel || panel.querySelector('.sp-tb-btn-img')) return;

                    const fmtWrap = document.createElement('div');
                    fmtWrap.className = 'sp-fmt-wrap';
                    const fmtBtn = document.createElement('button');
                    fmtBtn.type = 'button';
                    fmtBtn.className = 'sp-fmt-btn';
                    fmtBtn.setAttribute('aria-haspopup', 'menu');
                    fmtBtn.setAttribute('aria-expanded', 'false');
                    fmtBtn.innerHTML = '<span>Format</span><i class="fas fa-chevron-down" style="font-size:9px;opacity:0.7;"></i>';
                    fmtBtn.title = 'Text Format (Paragraph / Heading / Quote)';
                    const fmtMenu = document.createElement('div');
                    fmtMenu.className = 'sp-fmt-menu';
                    fmtMenu.setAttribute('role', 'menu');
                    const closeFmtMenu = (restoreFocus = false) => {
                        fmtMenu.classList.remove('open');
                        fmtBtn.setAttribute('aria-expanded', 'false');
                        if (restoreFocus) fmtBtn.focus();
                    };
                    const formats = [
                        { tag: 'p', label: 'Paragraph', style: 'font-size:13px;font-weight:400;' },
                        { tag: 'h1', label: 'Heading 1', style: 'font-size:17px;font-weight:700;' },
                        { tag: 'h2', label: 'Heading 2', style: 'font-size:15.5px;font-weight:700;' },
                        { tag: 'h3', label: 'Heading 3', style: 'font-size:14.5px;font-weight:600;' },
                        { tag: 'h4', label: 'Heading 4', style: 'font-size:13.5px;font-weight:600;' },
                        { tag: 'h5', label: 'Heading 5', style: 'font-size:12.5px;font-weight:600;' },
                        { tag: 'h6', label: 'Heading 6', style: 'font-size:11.5px;font-weight:600;text-transform:uppercase;letter-spacing:0.03em;' },
                        { tag: 'blockquote', label: 'Quote', style: 'font-size:13px;font-style:italic;border-left:2px solid #D1A167;padding-left:8px;border-radius:0 7px 7px 0;' },
                    ];
                    formats.forEach(f => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.setAttribute('role', 'menuitem');
                        item.textContent = f.label;
                        item.setAttribute('style', f.style);
                        item.addEventListener('mousedown', (e) => {
                            e.preventDefault();
                            self.applyQuickFormat(f.tag);
                            closeFmtMenu(false);
                        });
                        fmtMenu.appendChild(item);
                    });
                    fmtBtn.addEventListener('mousedown', (e) => { e.preventDefault(); self.saveEditorRange(); });
                    fmtBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const open = fmtMenu.classList.toggle('open');
                        fmtBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                    });
                    document.addEventListener('click', (e) => {
                        if (!fmtWrap.contains(e.target)) closeFmtMenu(false);
                    });
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape' && fmtMenu.classList.contains('open')) closeFmtMenu(true);
                    });
                    fmtWrap.appendChild(fmtBtn);
                    fmtWrap.appendChild(fmtMenu);

                    const imgBtn = document.createElement('button');
                    imgBtn.type = 'button';
                    imgBtn.className = 'sp-tb-btn sp-tb-btn-img';
                    imgBtn.innerHTML = '<i class="fas fa-image"></i><span>Image</span>';
                    imgBtn.title = 'Insert Image at cursor';
                    imgBtn.addEventListener('mousedown', (e) => { e.preventDefault(); self.saveEditorRange(); });
                    imgBtn.addEventListener('click', () => self.openImageModal());

                    const tblBtn = document.createElement('button');
                    tblBtn.type = 'button';
                    tblBtn.className = 'sp-tb-btn sp-tb-btn-tbl';
                    tblBtn.innerHTML = '<i class="fas fa-table"></i><span>Table</span>';
                    tblBtn.title = 'Insert Table at cursor';
                    tblBtn.addEventListener('mousedown', (e) => { e.preventDefault(); self.saveEditorRange(); });
                    tblBtn.addEventListener('click', () => self.openTableModal());

                    panel.appendChild(fmtWrap);
                    panel.appendChild(imgBtn);
                    panel.appendChild(tblBtn);
                };

                const autoLinkTextNode = (textNode) => {
                    const val = textNode.nodeValue;
                    if (!val || !/https?:\/\//i.test(val)) return false;
                    const parent = textNode.parentNode;
                    if (!parent || parent.closest('a, code, pre, script, style')) return false;
                    const urlRe = /(https?:\/\/[^\s<>"'\)]+)/gi;
                    const parts = val.split(urlRe);
                    if (parts.length <= 1) return false;
                    const frag = document.createDocumentFragment();
                    parts.forEach((part, idx) => {
                        if (idx % 2 === 1) {
                            const a = document.createElement('a');
                            a.href = part;
                            a.target = '_blank';
                            a.rel = 'noopener noreferrer';
                            a.textContent = part;
                            frag.appendChild(a);
                        } else if (part) {
                            frag.appendChild(document.createTextNode(part));
                        }
                    });
                    parent.replaceChild(frag, textNode);
                    return true;
                };

                const autoLinkUrlsInEditor = (root) => {
                    if (!root) return false;
                    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
                    const nodes = [];
                    let n;
                    while ((n = walker.nextNode())) {
                        if (n.nodeValue && /https?:\/\//i.test(n.nodeValue) && n.parentNode && !n.parentNode.closest('a, code, pre, script, style')) {
                            nodes.push(n);
                        }
                    }
                    let changed = false;
                    nodes.forEach(tn => { if (autoLinkTextNode(tn)) changed = true; });
                    if (changed) self.syncEditorNow();
                    return changed;
                };

                const attachEditorEvents = () => {
                    const main = self.getMain();
                    if (!main) return;
                    injectToolbarButtons();
                    autoLinkUrlsInEditor(main);
                    main.addEventListener('paste', () => setTimeout(() => autoLinkUrlsInEditor(main), 40));
                    main.addEventListener('input', () => self.syncEditorNow());
                    main.addEventListener('keyup', (e) => {
                        if (e.key === ' ' || e.key === 'Enter') {
                            const sel = window.getSelection();
                            if (sel && sel.rangeCount) {
                                const node = sel.getRangeAt(0).startContainer;
                                if (node && node.nodeType === 3 && /https?:\/\//i.test(node.nodeValue || '')) {
                                    autoLinkTextNode(node);
                                    self.syncEditorNow();
                                }
                            }
                        }
                    });
                    ['mouseup', 'keyup', 'focus'].forEach(ev => {
                        main.addEventListener(ev, () => {
                            self.saveEditorRange();
                            self.updateTextBar();
                        });
                    });
                    main.addEventListener('scroll', () => {
                        if (self.textBarVisible) self.textBarVisible = false;
                        if (self.selectedImgNode) self.positionImgBar();
                    }, { passive: true });
                    main.addEventListener('blur', () => {
                        setTimeout(() => { self.textBarVisible = false; }, 160);
                    });
                    main.addEventListener('click', (e) => {
                        const fig = e.target.closest('figure');
                        const img = e.target.closest('img');
                        main.querySelectorAll('.sp-img-selected').forEach(el => el.classList.remove('sp-img-selected'));
                        if (fig || img) {
                            const target = fig || img;
                            target.classList.add('sp-img-selected');
                            self.selectedImgNode = target;
                            self.selectedImgSize = target.classList.contains('sp-img-sm') ? 'sm'
                                : (target.classList.contains('sp-img-md') ? 'md'
                                : (target.classList.contains('sp-img-full') ? 'full' : 'lg'));
                            self.selectedImgAlign = target.classList.contains('sp-align-left') ? 'left'
                                : (target.classList.contains('sp-align-right') ? 'right' : 'center');
                            self.$nextTick(() => self.positionImgBar());
                        } else {
                            self.selectedImgNode = null;
                        }
                    });
                    window.addEventListener('scroll', () => { if (self.selectedImgNode) self.positionImgBar(); }, { passive: true });
                    window.addEventListener('resize', () => { if (self.selectedImgNode) self.positionImgBar(); }, { passive: true });
                    document.addEventListener('click', (e) => {
                        if (!self.selectedImgNode) return;
                        const bar = self.$refs.imgFloatingBar;
                        if (bar && bar.contains(e.target)) return;
                        if (e.target.closest && (e.target.closest('figure') || e.target.closest('img'))) return;
                        self.clearSelectedImg();
                    });
                };

                setTimeout(attachEditorEvents, 100);
                setTimeout(injectToolbarButtons, 400);
            });
        }
    };
};
</script>
@endonce

<div x-data="spRichEditor(@js($config))" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
        <h2 class="text-sm font-bold text-gray-800">
            <i class="fas fa-align-left text-primary mr-2"></i> {{ $label }}
        </h2>
        @if($showStats)
            <div class="flex items-center gap-2 text-xs text-gray-500">
                <span x-show="draftSavedLabel" x-cloak class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600" x-text="draftSavedLabel"></span>
                <span><strong class="text-gray-800" x-text="stats.words">0</strong> words</span>
                <span>•</span>
                <span><strong class="text-gray-800" x-text="stats.readMins">0</strong> min read</span>
                <span>•</span>
                <span><strong class="text-gray-800" x-text="stats.h2">0</strong> headings</span>
            </div>
        @endif
    </div>

    <!-- Local Draft Restore Banner -->
    <div x-show="pendingDraft" x-cloak x-transition
         class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900">
        <span class="inline-flex items-center gap-2">
            <i class="fas fa-history text-amber-600"></i>
            <span>Unsaved local draft found<span x-show="pendingDraft && pendingDraft.savedAt" x-text="' (' + new Date(pendingDraft.savedAt).toLocaleString() + ')'"></span>.</span>
        </span>
        <div class="flex items-center gap-2">
            <button type="button" @click="restoreDraft()"
                    class="px-2.5 py-1 rounded-lg bg-amber-600 text-white font-semibold hover:bg-amber-700 cursor-pointer">Restore</button>
            <button type="button" @click="discardDraft()"
                    class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-amber-800 font-semibold hover:bg-amber-100 cursor-pointer">Discard</button>
        </div>
    </div>

    <!-- Floating Text Selection Format Bar -->
    <div x-show="textBarVisible" x-cloak x-transition.opacity.duration.120ms
         x-ref="textFloatingBar"
         :style="'position:fixed; z-index:46; top:' + textBarPos.top + 'px; left:' + textBarPos.left + 'px; transform:translateX(-50%);'"
         @mousedown.prevent
         @keydown.escape.window="textBarVisible = false"
         role="toolbar" aria-label="Quick text formatting"
         class="flex flex-wrap sm:flex-nowrap items-center justify-center gap-1 rounded-xl border border-gray-200 bg-white/95 backdrop-blur-md shadow-2xl px-2 py-1.5 text-xs whitespace-nowrap max-w-[96vw]">
        <button type="button" @click="applyInlineCmd('bold')" title="Bold" aria-label="Bold"
                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-800 font-bold hover:border-primary hover:text-primary cursor-pointer shrink-0">B</button>
        <button type="button" @click="applyInlineCmd('italic')" title="Italic" aria-label="Italic"
                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-800 italic hover:border-primary hover:text-primary cursor-pointer shrink-0">I</button>
        <button type="button" @click="applyInlineCmd('underline')" title="Underline" aria-label="Underline"
                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-800 underline hover:border-primary hover:text-primary cursor-pointer shrink-0">U</button>
        <span class="mx-0.5 text-gray-300">|</span>
        <template x-for="qf in [{tag:'p',label:'P'},{tag:'h1',label:'H1'},{tag:'h2',label:'H2'},{tag:'h3',label:'H3'},{tag:'h4',label:'H4'},{tag:'h5',label:'H5'},{tag:'h6',label:'H6'},{tag:'blockquote',label:'Quote'}]" :key="qf.tag">
            <button type="button" @click="applyQuickFormat(qf.tag)" :title="'Format as ' + qf.label"
                    class="h-7 px-1.5 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-700 font-semibold hover:border-primary hover:text-primary cursor-pointer shrink-0"
                    x-text="qf.label"></button>
        </template>
        <span class="mx-0.5 text-gray-300">|</span>
        <button type="button" @click="applyQuickLink()" title="Add Link" aria-label="Add link"
                class="h-7 w-7 inline-flex items-center justify-center rounded-lg bg-gray-50 border border-gray-200 text-gray-700 hover:border-primary hover:text-primary cursor-pointer shrink-0">
            <i class="fas fa-link text-[11px]"></i>
        </button>
        <button type="button" @click="textBarVisible = false" title="Close" aria-label="Close formatting bar"
                class="h-7 w-7 inline-flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 cursor-pointer shrink-0">
            <i class="fas fa-times text-[11px]"></i>
        </button>
    </div>

    <!-- Floating Selected Image Control Bar -->
    <div x-show="selectedImgNode" x-cloak x-transition.opacity.duration.120ms
         x-ref="imgFloatingBar"
         :style="'position:fixed; z-index:45; top:' + imgBarPos.top + 'px; left:' + imgBarPos.left + 'px; transform:translateX(-50%);'"
         @keydown.escape.window="clearSelectedImg()"
         class="flex flex-wrap items-center justify-center gap-1.5 rounded-xl border border-gray-200 bg-white/95 backdrop-blur-md shadow-2xl px-2.5 py-2 text-xs max-w-[94vw]">
        <span class="font-semibold text-primary px-1 hidden sm:inline"><i class="fas fa-image"></i></span>
        <template x-for="sz in [{k:'sm',l:'S'},{k:'md',l:'M'},{k:'lg',l:'L'},{k:'full',l:'XL'}]" :key="sz.k">
            <button type="button" @click="setSelectedImgSize(sz.k)" :title="'Resize: ' + sz.l"
                    class="h-7 min-w-[28px] px-2 rounded-lg font-semibold border transition cursor-pointer"
                    :class="selectedImgSize === sz.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'"
                    x-text="sz.l"></button>
        </template>
        <span class="mx-0.5 text-gray-300">|</span>
        <template x-for="al in [{k:'left',i:'fa-align-left',t:'Align Left'},{k:'center',i:'fa-align-center',t:'Align Center'},{k:'right',i:'fa-align-right',t:'Align Right'}]" :key="al.k">
            <button type="button" @click="setSelectedImgAlign(al.k)" :title="al.t"
                    class="h-7 w-7 inline-flex items-center justify-center rounded-lg border transition cursor-pointer"
                    :class="selectedImgAlign === al.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'">
                <i class="fas text-[11px]" :class="al.i"></i>
            </button>
        </template>
        <span class="mx-0.5 text-gray-300">|</span>
        <button type="button" @click="moveSelectedImg(-1)" title="Move image up"
                class="h-7 px-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 font-semibold hover:border-primary cursor-pointer">
            <i class="fas fa-arrow-up text-[10px]"></i>
        </button>
        <button type="button" @click="moveSelectedImg(1)" title="Move image down"
                class="h-7 px-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 font-semibold hover:border-primary cursor-pointer">
            <i class="fas fa-arrow-down text-[10px]"></i>
        </button>
        <button type="button" @click="removeSelectedImg()" title="Remove image"
                class="h-7 px-2 rounded-lg bg-red-50 border border-red-200 text-red-700 font-semibold hover:bg-red-100 cursor-pointer">
            <i class="fas fa-trash-alt text-[10px]"></i>
        </button>
        <button type="button" @click="clearSelectedImg()" title="Close"
                class="h-7 w-7 inline-flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 cursor-pointer">
            <i class="fas fa-times text-[11px]"></i>
        </button>
    </div>

    <!-- Editor Canvas -->
    <div class="relative min-h-[380px]">
        <div x-show="!editorReady" aria-busy="true" aria-label="Loading editor" class="absolute inset-0 z-10 rounded-xl border border-gray-200 p-4 space-y-3 bg-white">
            <div class="h-8 w-full rounded-lg sp-skeleton"></div>
            <div class="h-4 w-5/6 rounded sp-skeleton"></div>
            <div class="h-4 w-2/3 rounded sp-skeleton"></div>
            <div class="h-4 w-4/5 rounded sp-skeleton"></div>
            <div class="h-48 w-full rounded-lg sp-skeleton"></div>
        </div>
        <div id="sp-editor-wrap-{{ $id }}" class="sp-rich-editor-wrap w-full" style="--sp-editor-max-h: {{ $maxHeight }};">
            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" class="w-full rounded-xl border border-gray-300 p-4 text-sm">{{ $value }}</textarea>
        </div>
        <style>
            #sp-editor-wrap-{{ $id }} .nicEdit-main { max-height: {{ $maxHeight }} !important; }
        </style>
    </div>

    @if($tip)
        <p class="text-[11px] text-gray-400">{{ $tip }}</p>
    @endif

    <!-- Insert Image Modal -->
    <div x-show="showImgModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="showImgModal = false">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 w-full max-w-md p-6 space-y-4" @click.outside="showImgModal = false">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-bold text-gray-900"><i class="fas fa-image text-primary mr-2"></i> Insert Image</h3>
                <button type="button" @click="showImgModal = false" class="text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fas fa-times"></i></button>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Choose Image (JPG, PNG or WebP)</label>
                <input x-ref="inlineImgFile" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs border border-gray-300 rounded-lg p-2 bg-gray-50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Image Name</label>
                <input type="text" x-model="inlineSeoName" placeholder="e.g. mangal-dosha-chart" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Image Description (Alt Text)</label>
                <input type="text" x-model="inlineAlt" placeholder="Describe the image honestly..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Caption (optional)</label>
                <input type="text" x-model="inlineCaption" placeholder="Short caption under image..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Image Size</label>
                    <div class="grid grid-cols-2 gap-1.5">
                        <template x-for="sz in [{k:'sm',l:'Small'},{k:'md',l:'Medium'},{k:'lg',l:'Large'},{k:'full',l:'Full'}]" :key="sz.k">
                            <button type="button" @click="inlineSize = sz.k"
                                    class="py-1.5 rounded-lg border text-[11px] font-semibold transition cursor-pointer"
                                    :class="inlineSize === sz.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'"
                                    x-text="sz.l"></button>
                        </template>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Alignment</label>
                    <div class="grid grid-cols-3 gap-1.5">
                        <template x-for="al in [{k:'left',i:'fa-align-left'},{k:'center',i:'fa-align-center'},{k:'right',i:'fa-align-right'}]" :key="al.k">
                            <button type="button" @click="inlineAlign = al.k"
                                    class="py-1.5 rounded-lg border text-xs transition cursor-pointer"
                                    :class="inlineAlign === al.k ? 'bg-primary text-white border-primary' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary'">
                                <i class="fas" :class="al.i"></i>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
            <div x-show="inlineError" class="flex items-center justify-between gap-2 rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700">
                <span x-text="inlineError"></span>
                <button type="button" @click="uploadInlineImage()" class="font-semibold underline shrink-0 cursor-pointer">Retry</button>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showImgModal = false" class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-semibold text-gray-700 cursor-pointer">Cancel</button>
                <button type="button" @click="uploadInlineImage()" :disabled="inlineUploading"
                        class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 disabled:opacity-50 cursor-pointer">
                    <span x-text="inlineUploading ? 'Uploading...' : 'Upload & Insert'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Insert Table Modal -->
    <div x-show="showTableModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="showTableModal = false">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 w-full max-w-md p-6 space-y-4" @click.outside="showTableModal = false">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-bold text-gray-900"><i class="fas fa-table text-amber-700 mr-2"></i> Insert Table</h3>
                <button type="button" @click="showTableModal = false" class="text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fas fa-times"></i></button>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Rows</label>
                    <input type="number" min="2" max="20" x-model.number="tableRows" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Columns</label>
                    <input type="number" min="2" max="8" x-model.number="tableCols" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs outline-none focus:border-primary">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-gray-700 cursor-pointer">
                <input type="checkbox" x-model="tableHasHeader" class="rounded border-gray-300 text-primary focus:ring-primary">
                <span>Use first row as header</span>
            </label>
            <div class="pt-1 border-t border-gray-100">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Or paste table text <span class="font-normal text-gray-400">(optional, copied from Word / Excel / Docs)</span></label>
                <textarea x-model="tablePasteRaw" rows="4" placeholder="Festival&#9;Date&#10;Makar Sankranti&#9;15 Jan 2027"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs font-mono outline-none focus:border-primary resize-y"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showTableModal = false" class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-semibold text-gray-700 cursor-pointer">Cancel</button>
                <button type="button" @click="insertTable()" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 cursor-pointer">
                    Insert Table
                </button>
            </div>
        </div>
    </div>
</div>
