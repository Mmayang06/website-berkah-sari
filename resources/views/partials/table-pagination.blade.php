<script>
window.initSparkPagination = function (opts) {
    var table = document.getElementById(opts.tableId);
    var paginationEl = document.getElementById(opts.paginationId);
    var infoEl = document.getElementById(opts.infoId);
    var searchInput = opts.searchInputId ? document.getElementById(opts.searchInputId) : null;
    var perPage = opts.perPage || 10;
    var itemLabel = opts.itemLabel || 'data';
    var renumber = opts.renumber !== false;
    var currentPage = 1;

    if (!table) return { refresh: function () {} };
    var tbody = table.querySelector('tbody');
    if (!tbody) return { refresh: function () {} };

    function isStaticPlaceholderRow(tr) {
        if (tr.id === 'row-empty' || tr.id === 'rowNoSearchMatch' || tr.classList.contains('spark-no-search-row')) {
            return true;
        }
        var tds = tr.children;
        return tds.length === 1 && tds[0].hasAttribute('colspan');
    }

    function getDataRows() {
        return Array.prototype.slice.call(tbody.querySelectorAll('tr')).filter(function (tr) {
            return !isStaticPlaceholderRow(tr);
        });
    }

    function getColCount() {
        var ths = table.querySelectorAll('thead th');
        return ths.length || 1;
    }

    function ensureNoMatchRow() {
        var row = tbody.querySelector('#rowNoSearchMatch, tr.spark-no-search-row');
        if (!row) {
            row = document.createElement('tr');
            row.className = 'spark-no-search-row spark-search-hidden';
            var td = document.createElement('td');
            td.setAttribute('colspan', String(getColCount()));
            td.className = 'text-center py-4 text-muted';
            td.textContent = opts.noMatchText || 'Data tidak ditemukan.';
            row.appendChild(td);
            tbody.appendChild(row);
        }
        return row;
    }

    function buildPageList(totalPages, current) {
        if (totalPages <= 7) {
            var arr = [];
            for (var i = 1; i <= totalPages; i++) arr.push(i);
            return arr;
        }
        var pages = [1];
        var left = Math.max(2, current - 1);
        var right = Math.min(totalPages - 1, current + 1);
        if (left > 2) pages.push('...');
        for (var j = left; j <= right; j++) pages.push(j);
        if (right < totalPages - 1) pages.push('...');
        pages.push(totalPages);
        return pages;
    }

    function render() {
        var allRows = getDataRows();
        var q = (searchInput ? searchInput.value : '').trim().toLowerCase();

        var filtered = [];
        allRows.forEach(function (row) {
            var matchSearch = q === '' || (row.textContent || '').toLowerCase().indexOf(q) !== -1;
            var matchCustom = typeof opts.filterFn === 'function' ? opts.filterFn(row) : true;
            if (matchSearch && matchCustom) {
                row.classList.remove('spark-search-hidden');
                filtered.push(row);
            } else {
                row.classList.add('spark-search-hidden');
                row.classList.remove('spark-page-hidden');
            }
        });

        var total = filtered.length;
        var totalPages = Math.max(1, Math.ceil(total / perPage));
        if (currentPage > totalPages) currentPage = totalPages;

        var start = (currentPage - 1) * perPage;
        var end = start + perPage;

        filtered.forEach(function (row, idx) {
            if (idx >= start && idx < end) {
                row.classList.remove('spark-page-hidden');
                if (renumber) {
                    var numCell = row.querySelector('.row-num') || row.querySelector('td:first-child');
                    if (numCell) numCell.textContent = idx + 1;
                }
            } else {
                row.classList.add('spark-page-hidden');
            }
        });

        var noMatchRow = ensureNoMatchRow();
        if (allRows.length > 0 && total === 0) {
            noMatchRow.classList.remove('spark-search-hidden');
        } else {
            noMatchRow.classList.add('spark-search-hidden');
        }

        if (infoEl) {
            if (total === 0) {
                infoEl.textContent = 'Menampilkan 0 ' + itemLabel;
            } else {
                infoEl.textContent = 'Menampilkan ' + (start + 1) + ' - ' + Math.min(end, total) + ' dari ' + total + ' ' + itemLabel;
            }
        }

        if (paginationEl) {
            paginationEl.innerHTML = '';
            if (total > 0) {
                var prevLi = document.createElement('li');
                prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
                prevLi.innerHTML = '<a class="page-link border-0" href="#"><i class="bi bi-chevron-left"></i></a>';
                prevLi.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (currentPage > 1) {
                        currentPage--;
                        render();
                    }
                });
                paginationEl.appendChild(prevLi);

                buildPageList(totalPages, currentPage).forEach(function (item) {
                    var li = document.createElement('li');
                    if (item === '...') {
                        li.className = 'page-item disabled';
                        li.innerHTML = '<span class="page-link border-0">...</span>';
                    } else {
                        li.className = 'page-item' + (item === currentPage ? ' active' : '');
                        li.innerHTML = '<a class="page-link border-0" href="#">' + item + '</a>';
                        li.addEventListener('click', function (e) {
                            e.preventDefault();
                            currentPage = item;
                            render();
                        });
                    }
                    paginationEl.appendChild(li);
                });

                var nextLi = document.createElement('li');
                nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
                nextLi.innerHTML = '<a class="page-link border-0" href="#"><i class="bi bi-chevron-right"></i></a>';
                nextLi.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (currentPage < totalPages) {
                        currentPage++;
                        render();
                    }
                });
                paginationEl.appendChild(nextLi);
            }
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            currentPage = 1;
            render();
        });
    }

    var focusId = (opts.focusId !== undefined && opts.focusId !== null && opts.focusId !== '')
        ? String(opts.focusId)
        : null;
    if (focusId) {
        var initialRows = getDataRows();
        for (var fIdx = 0; fIdx < initialRows.length; fIdx++) {
            if (initialRows[fIdx].getAttribute('data-item-id') === focusId) {
                currentPage = Math.floor(fIdx / perPage) + 1;
                (function (targetRow) {
                    targetRow.classList.add('spark-row-highlight');
                    setTimeout(function () {
                        targetRow.classList.remove('spark-row-highlight');
                    }, 3500);
                })(initialRows[fIdx]);
                break;
            }
        }
    }

    render();

    return {
        refresh: function (resetPage) {
            if (resetPage) currentPage = 1;
            render();
        }
    };
};
</script>
