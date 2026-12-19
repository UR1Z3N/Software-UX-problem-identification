(() => {
    const files = window.prototypeFiles || [];
    const list = document.getElementById('file-list');
    const search = document.getElementById('file-search');
    const clearSearch = document.getElementById('clear-search');
    const emptyState = document.getElementById('empty-state');
    const dialog = document.getElementById('file-dialog');
    const previewScreen = document.getElementById('preview-screen');
    const documentScreen = document.getElementById('document-screen');
    let activeFilter = 'all';
    let activeFileIndex = null;

    function renderFiles() {
        const query = search.value.trim().toLocaleLowerCase('id');
        let visibleCount = 0;

        [...list.children].forEach((row) => {
            const matchesQuery = row.dataset.name.includes(query);
            const matchesFilter = activeFilter === 'all' || row.dataset.type === activeFilter;
            const visible = matchesQuery && matchesFilter;
            row.hidden = !visible;
            if (visible) visibleCount += 1;
        });

        emptyState.hidden = visibleCount > 0;
        list.hidden = visibleCount === 0;
        clearSearch.hidden = search.value.length === 0;
    }

    function showFile(index) {
        const file = files[index];
        if (!file) return;

        activeFileIndex = index;
        const name = file.name;
        const extension = name.split('.').pop().toUpperCase();
        const version = name.match(/(?:Revisi[- ]?\d+|Final|Draft)/i);

        document.getElementById('preview-title').textContent = name;
        document.getElementById('preview-type').textContent = extension;
        document.getElementById('preview-type').className = `file-type preview-file-type ${file.color}`;
        document.getElementById('version-hint').textContent = version
            ? `Penanda versi terdeteksi: ${version[0]}. Cocokkan bagian ini dengan versi yang dicari.`
            : 'Nama lengkap file ditampilkan agar dapat diperiksa sebelum dibuka.';
        document.getElementById('preview-summary').textContent = file.summary;
        document.getElementById('preview-owner').textContent = file.owner;
        document.getElementById('preview-modified').textContent = file.modified;
        document.getElementById('preview-size').textContent = file.size;
        document.getElementById('dialog-location').textContent = 'Detail file';
        previewScreen.hidden = false;
        documentScreen.hidden = true;
        dialog.showModal();
    }

    document.getElementById('search-form').addEventListener('submit', (event) => {
        event.preventDefault();
        renderFiles();
    });

    search.addEventListener('input', renderFiles);

    clearSearch.addEventListener('click', () => {
        search.value = '';
        renderFiles();
        search.focus();
    });

    document.querySelectorAll('[data-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;
            document.querySelectorAll('[data-filter]').forEach((chip) => {
                const selected = chip === button;
                chip.classList.toggle('active', selected);
                chip.setAttribute('aria-pressed', String(selected));
            });
            renderFiles();
        });
    });

    document.querySelectorAll('[data-view]').forEach((button) => {
        button.addEventListener('click', () => {
            const isGrid = button.dataset.view === 'grid';
            list.classList.toggle('grid-view', isGrid);
            list.classList.toggle('list-view', !isGrid);
            document.querySelectorAll('[data-view]').forEach((control) => {
                const selected = control === button;
                control.classList.toggle('selected', selected);
                control.setAttribute('aria-pressed', String(selected));
            });
        });
    });

    document.getElementById('sort-files').addEventListener('change', (event) => {
        const rows = [...list.children];
        const mode = event.target.value;
        rows.sort((a, b) => {
            if (mode === 'modified') return b.dataset.modified.localeCompare(a.dataset.modified);
            return a.dataset.name.localeCompare(b.dataset.name, 'id');
        });
        rows.forEach((row) => list.appendChild(row));
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-open-file]');
        if (button) showFile(Number(button.dataset.openFile));
    });

    document.getElementById('close-dialog').addEventListener('click', () => dialog.close());
    document.getElementById('close-preview').addEventListener('click', () => dialog.close());
    document.getElementById('open-document').addEventListener('click', () => {
        const file = files[activeFileIndex];
        if (!file) return;
        document.getElementById('document-title').textContent = file.name;
        document.getElementById('document-type').textContent = file.type;
        document.getElementById('dialog-location').textContent = 'Pratinjau dokumen';
        previewScreen.hidden = true;
        documentScreen.hidden = false;
        document.getElementById('back-to-preview').focus();
    });
    document.getElementById('back-to-preview').addEventListener('click', () => {
        documentScreen.hidden = true;
        previewScreen.hidden = false;
        document.getElementById('dialog-location').textContent = 'Detail file';
    });
    document.getElementById('return-to-list').addEventListener('click', () => dialog.close());
    document.getElementById('reset-search').addEventListener('click', () => {
        search.value = '';
        activeFilter = 'all';
        document.querySelectorAll('[data-filter]').forEach((chip) => {
            const selected = chip.dataset.filter === 'all';
            chip.classList.toggle('active', selected);
            chip.setAttribute('aria-pressed', String(selected));
        });
        renderFiles();
        search.focus();
    });
    document.getElementById('dismiss-task').addEventListener('click', () => {
        document.querySelector('.task-card').hidden = true;
    });

    renderFiles();
})();
