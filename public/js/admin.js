// Wedding Invitation Admin JS (Vanilla JS & jQuery Hybrid Support)

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sidebar Mobile Toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.querySelector('.admin-sidebar');
    if (mobileToggle && sidebar) {
        mobileToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    // 2. Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // 3. Initialize Admin Table Utilities
    initAdminTables();
});

/**
 * Enhanced Table Utilities (Instant Search, Column Sorting, Bulk Selection, CSV Export)
 */
function initAdminTables() {
    // A. Instant Client-Side Search
    const searchInputs = document.querySelectorAll('input[data-table-search], .table-instant-search');
    searchInputs.forEach(input => {
        const tableSelector = input.dataset.tableSearch || '.table';
        const table = document.querySelector(tableSelector);
        if (!table) return;

        input.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr:not(.table-empty-row)');
            let matchCount = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const match = !query || text.includes(query);
                row.style.display = match ? '' : 'none';
                if (match) matchCount++;
            });

            // Handle empty search results row
            let emptyRow = table.querySelector('.table-empty-search-row');
            if (matchCount === 0 && query) {
                if (!emptyRow) {
                    const colCount = table.querySelectorAll('thead th').length || 8;
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'table-empty-search-row';
                    emptyRow.innerHTML = `
                        <td colspan="${colCount}" style="text-align: center; padding: 2rem 1rem; color: #94a3b8;">
                            <div style="font-size: 1.5rem; margin-bottom: 0.35rem;">🔍</div>
                            <div style="font-weight: 600; color: #64748b; font-size: 0.9rem;">Tidak ditemukan baris yang cocok dengan "${e.target.value}"</div>
                        </td>
                    `;
                    table.querySelector('tbody').appendChild(emptyRow);
                }
                emptyRow.style.display = '';
            } else if (emptyRow) {
                emptyRow.style.display = 'none';
            }
        });
    });

    // B. Sortable Table Columns
    const sortableHeaders = document.querySelectorAll('table th.sortable');
    sortableHeaders.forEach(th => {
        th.addEventListener('click', function() {
            const table = this.closest('table');
            const tbody = table.querySelector('tbody');
            if (!tbody) return;
            const rows = Array.from(tbody.querySelectorAll('tr:not(.table-empty-row):not(.table-empty-search-row)'));
            const thIndex = Array.from(this.parentElement.children).indexOf(this);
            const isAsc = !this.classList.contains('sort-asc');

            // Reset all headers
            this.parentElement.querySelectorAll('th.sortable').forEach(h => {
                h.classList.remove('sort-asc', 'sort-desc');
            });

            this.classList.add(isAsc ? 'sort-asc' : 'sort-desc');

            rows.sort((a, b) => {
                const cellA = a.children[thIndex] ? a.children[thIndex].innerText.trim() : '';
                const cellB = b.children[thIndex] ? b.children[thIndex].innerText.trim() : '';

                // Number sorting
                const numA = parseFloat(cellA.replace(/[^\d.-]/g, ''));
                const numB = parseFloat(cellB.replace(/[^\d.-]/g, ''));
                if (!isNaN(numA) && !isNaN(numB) && !cellA.includes('/') && !cellA.includes('-') && cellA.match(/^\d+$/)) {
                    return isAsc ? numA - numB : numB - numA;
                }

                // Text locale sorting
                return isAsc ? cellA.localeCompare(cellB, 'id', { numeric: true }) : cellB.localeCompare(cellA, 'id', { numeric: true });
            });

            rows.forEach(row => tbody.appendChild(row));
        });
    });

    // C. Table Row Checkboxes & Bulk Selection
    initBulkSelection();
}

/**
 * Bulk Selection Handler
 */
function initBulkSelection() {
    const selectAllCheckboxes = document.querySelectorAll('.select-all-rows');
    selectAllCheckboxes.forEach(selectAll => {
        const table = selectAll.closest('table');
        if (!table) return;

        const rowCheckboxes = table.querySelectorAll('.row-checkbox');

        selectAll.addEventListener('change', () => {
            const isChecked = selectAll.checked;
            rowCheckboxes.forEach(cb => {
                if (cb.closest('tr').style.display !== 'none') {
                    cb.checked = isChecked;
                    toggleRowHighlight(cb.closest('tr'), isChecked);
                }
            });
            updateBulkActionBar(table);
        });

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                toggleRowHighlight(cb.closest('tr'), cb.checked);
                const allChecked = Array.from(rowCheckboxes).every(c => c.checked);
                const someChecked = Array.from(rowCheckboxes).some(c => c.checked);
                selectAll.checked = allChecked;
                selectAll.indeterminate = someChecked && !allChecked;
                updateBulkActionBar(table);
            });
        });
    });
}

function toggleRowHighlight(tr, isSelected) {
    if (!tr) return;
    if (isSelected) {
        tr.classList.add('table-row-selected');
    } else {
        tr.classList.remove('table-row-selected');
    }
}

function updateBulkActionBar(table) {
    const checked = table.querySelectorAll('.row-checkbox:checked');
    let bar = document.getElementById('bulkActionBar');

    if (checked.length > 0) {
        if (!bar) {
            bar = document.createElement('div');
            bar.id = 'bulkActionBar';
            bar.className = 'bulk-action-bar';
            document.body.appendChild(bar);
        }

        bar.innerHTML = `
            <div class="bulk-action-content">
                <span class="bulk-count"><strong>${checked.length}</strong> item terpilih</span>
                <div class="bulk-buttons">
                    <button type="button" onclick="copySelectedLinks()" class="btn btn-sm btn-secondary" style="background: #1e293b; color: #fff; border: 1px solid rgba(255,255,255,0.2);">
                        📋 Salin Link Terpilih
                    </button>
                    <button type="button" onclick="deselectAllRows()" class="btn btn-sm btn-secondary" style="background: rgba(255,255,255,0.1); color: #cbd5e1; border: none;">
                        ✕ Batal
                    </button>
                </div>
            </div>
        `;
        bar.classList.add('show');
    } else if (bar) {
        bar.classList.remove('show');
    }
}

function deselectAllRows() {
    document.querySelectorAll('.row-checkbox, .select-all-rows').forEach(cb => {
        cb.checked = false;
        if (cb.indeterminate) cb.indeterminate = false;
        const tr = cb.closest('tr');
        if (tr) tr.classList.remove('table-row-selected');
    });
    const bar = document.getElementById('bulkActionBar');
    if (bar) bar.classList.remove('show');
}

function copySelectedLinks() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const links = [];
    checked.forEach(cb => {
        const link = cb.dataset.link || cb.dataset.url || cb.value;
        if (link) links.push(link);
    });

    if (links.length > 0) {
        copyToClipboard(links.join('\n'), `${links.length} link berhasil disalin ke clipboard!`);
    } else {
        showToast('Tidak ada link pada item yang dipilih.');
    }
}

/**
 * Export HTML Table to CSV Download
 */
function exportTableToCSV(tableSelector, filename = 'export-data.csv') {
    const table = document.querySelector(tableSelector);
    if (!table) {
        alert('Tabel tidak ditemukan.');
        return;
    }

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        if (row.style.display === 'none' || row.classList.contains('table-empty-search-row')) return;
        let rowData = [];
        const cols = row.querySelectorAll('th, td');
        
        cols.forEach((col, index) => {
            // Skip action columns or checkbox columns if needed
            if (col.querySelector('input[type="checkbox"]') && index === 0) return;
            if (col.innerText.trim() === 'Aksi' || col.querySelector('.btn-danger')) return;

            let text = col.innerText.replace(/"/g, '""').trim();
            // remove multiple whitespace/newlines
            text = text.replace(/(\r\n|\n|\r)/gm, ' ');
            rowData.push(`"${text}"`);
        });

        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    });

    const csvFile = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const downloadLink = document.createElement('a');
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
    showToast(`File ${filename} berhasil diunduh!`);
}

/**
 * Copy text to clipboard and show toast
 */
function copyToClipboard(text, message = 'Link undangan berhasil disalin!') {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => {
            showToast(message);
        }).catch(() => {
            fallbackCopyText(text, message);
        });
    } else {
        fallbackCopyText(text, message);
    }
}

function fallbackCopyText(text, message) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        document.execCommand('copy');
        showToast(message);
    } catch (err) {
        alert('Gagal menyalin link.');
    }
    document.body.removeChild(textArea);
}

/**
 * Show toast notification
 */
function showToast(message) {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `<span>✓</span> <span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('show');
    }, 10);

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/**
 * Open WhatsApp with pre-filled message
 */
function shareToWhatsApp(phone, text) {
    let cleanPhone = phone ? phone.replace(/\D/g, '') : '';
    if (cleanPhone.startsWith('0')) {
        cleanPhone = '62' + cleanPhone.slice(1);
    }
    
    const encodedText = encodeURIComponent(text);
    let url = `https://wa.me/${cleanPhone}?text=${encodedText}`;
    window.open(url, '_blank');
}
