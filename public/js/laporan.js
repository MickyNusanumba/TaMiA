/**
 * Debounce function to limit the rate at which a function gets called.
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Loads table content via AJAX.
 * @param {string} url - The URL to fetch the table content from.
 */
function loadTableContent(url) {
    const tableContainer = document.getElementById('table-container');
    if (!tableContainer) return;

    // Show loading spinner
    tableContainer.innerHTML = `<div class="flex justify-center items-center py-10"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div></div>`;

    fetch(url, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.text();
    })
    .then(html => {
        tableContainer.innerHTML = html;
        if (typeof feather !== 'undefined') {
            feather.replace(); // Re-initialize icons if any in the new content
        }
        window.history.replaceState({}, '', url.replace('&ajax=1', '').replace('?ajax=1', '')); // Clean URL

        // Re-attach class for pagination links for future AJAX calls
        document.querySelectorAll('#table-container .pagination a').forEach(link => {
            link.classList.add('pagination-link');
        });
    })
    .catch(error => {
        console.error('AJAX request failed:', error);
        tableContainer.innerHTML = `<div class="text-center py-8 text-red-500">Gagal memuat data. Silakan coba lagi.</div>`;
    });
}

/**
 * Initializes the filters and pagination functionality.
 */
function initializeLaporanFiltersAndPagination() {
    const fromDateInput = document.getElementById('fromDate');
    const toDateInput = document.getElementById('toDate');
    const membershipSelect = document.getElementById('membershipId');
    const metodePembayaranSelect = document.getElementById('metodePembayaranId');
    const resetBtn = document.getElementById('resetFilterBtn');
    
    if (!fromDateInput || !toDateInput || !membershipSelect || !metodePembayaranSelect || !resetBtn) return;

    const performFilter = debounce(() => {
        const url = new URL(window.location.origin + window.location.pathname);
        url.searchParams.set('from_date', fromDateInput.value);
        url.searchParams.set('to_date', toDateInput.value);
        url.searchParams.set('membership_id', membershipSelect.value);
        url.searchParams.set('metode_pembayaran', metodePembayaranSelect.value);
        url.searchParams.set('page', '1'); // Reset to page 1 on filter change
        url.searchParams.set('ajax', '1');
        loadTableContent(url.toString());
    }, 300);

    fromDateInput.addEventListener('change', performFilter);
    toDateInput.addEventListener('change', performFilter);
    membershipSelect.addEventListener('change', performFilter);
    metodePembayaranSelect.addEventListener('change', performFilter);

    resetBtn.addEventListener('click', () => {
        fromDateInput.value = '';
        toDateInput.value = '';
        membershipSelect.value = '';
        metodePembayaranSelect.value = '';
        performFilter(); // Apply the reset filters
    });

    // Event delegation for pagination links
    document.addEventListener('click', (event) => {
        const pageLink = event.target.closest('.pagination a, .pagination-link');
        if (pageLink) {
            event.preventDefault();
            const url = new URL(pageLink.href);
            url.searchParams.set('ajax', '1');
            loadTableContent(url.toString());
        }
    });
}

/**
 * Initializes the mobile filter toggle button.
 */
function initializeMobileFilterToggle() {
    const toggleFilterBtn = document.getElementById('toggleFilterBtn');
    const filterContainer = document.getElementById('filterContainer');
    const filterChevron = document.getElementById('filterChevron');

    if (!toggleFilterBtn || !filterContainer || !filterChevron) return;

    toggleFilterBtn.addEventListener('click', function() {
        const isHidden = filterContainer.classList.contains('hidden');
        if (isHidden) {
            filterContainer.classList.remove('hidden');
            filterChevron.style.transform = 'rotate(180deg)';
        } else {
            filterContainer.classList.add('hidden');
            filterChevron.style.transform = 'rotate(0deg)';
        }
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
}

/**
 * Initializes the PDF print/download button.
 */
function initializePdfPrintButton() {
    const cetakPdfBtn = document.getElementById('cetakPdfBtn');
    if (!cetakPdfBtn) return;

    cetakPdfBtn.addEventListener('click', function() {
        // Get current filter values
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;
        const membershipId = document.getElementById('membershipId').value;
        const metodePembayaran = document.getElementById('metodePembayaranId').value;
        
        // Get base URL from data attribute
        const baseUrl = cetakPdfBtn.dataset.url;
        if (!baseUrl) {
            console.error('PDF URL not found. Make sure data-url attribute is set.');
            return;
        }

        // Build URL with parameters
        const url = new URL(baseUrl);
        if (fromDate) url.searchParams.append('from_date', fromDate);
        if (toDate) url.searchParams.append('to_date', toDate);
        if (membershipId) url.searchParams.append('membership_id', membershipId);
        if (metodePembayaran) url.searchParams.append('metode_pembayaran', metodePembayaran);
        
        // Change button state to provide feedback
        const originalHTML = cetakPdfBtn.innerHTML;
        cetakPdfBtn.innerHTML = '<i data-feather="loader" class="w-5 h-5 animate-spin"></i> <span>Mengunduh...</span>';
        cetakPdfBtn.disabled = true;
        feather.replace();
        
        // Create a temporary link to trigger the download
        const link = document.createElement('a');
        link.href = url.toString();
        link.download = `laporan-transaksi-${new Date().toISOString().slice(0,10)}.pdf`;
        link.target = '_blank'; // Optional: open in new tab if direct download fails
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Revert button state after a delay
        setTimeout(() => {
            cetakPdfBtn.innerHTML = originalHTML;
            cetakPdfBtn.disabled = false;
            feather.replace();
        }, 2000);
    });
}

/**
 * Main entry point: runs when the DOM is fully loaded.
 */
document.addEventListener('DOMContentLoaded', () => {
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
    initializeLaporanFiltersAndPagination();
    initializeMobileFilterToggle();
    initializePdfPrintButton();
});