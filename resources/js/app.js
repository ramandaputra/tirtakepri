document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('mobile-menu-toggle');
    const toggleIcon = document.getElementById('mobile-menu-toggle-icon');
    const mobileMenu = document.getElementById('mobile-menu');

    if (toggle && mobileMenu) {
        const setPublicMobileMenu = (open) => {
            if (open) {
                mobileMenu.removeAttribute('hidden');
            } else {
                mobileMenu.setAttribute('hidden', '');
            }
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            if (toggleIcon) {
                toggleIcon.textContent = open ? 'close' : 'menu';
            }
        };

        toggle.addEventListener('click', () => {
            setPublicMobileMenu(mobileMenu.hasAttribute('hidden'));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setPublicMobileMenu(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !mobileMenu.hasAttribute('hidden')) {
                setPublicMobileMenu(false);
                toggle.focus();
            }
        });
    }

    const navTabs = document.querySelectorAll('.nav-tab');
    navTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            navTabs.forEach((item) => {
                item.classList.remove('text-light-primary', 'bg-light-surface-container-low');
                item.classList.add('text-light-on-surface-variant');
            });
            tab.classList.add('text-light-primary', 'bg-light-surface-container-low');
            tab.classList.remove('text-light-on-surface-variant');
        });
    });

    const billForm = document.getElementById('bill-check-form');
    const idInput = document.getElementById('customer-id-input');
    const billSubmit = document.getElementById('bill-check-submit');
    const billFeedback = document.getElementById('bill-feedback');
    const billMatchesPanel = document.getElementById('bill-matches-panel');
    const billMatchesMessage = document.getElementById('bill-matches-message');
    const billMatchesList = document.getElementById('bill-matches-list');
    const billCustomerName = document.getElementById('bill-customer-name');
    const billStatusBadge = document.getElementById('bill-status-badge');
    const usageOut = document.getElementById('bill-pemakaian');
    const periodeOut = document.getElementById('bill-periode-label');
    const totalOut = document.getElementById('bill-total');

    if (billForm && idInput) {
        const setBillError = (msg) => {
            if (!billFeedback) return;
            if (msg) {
                billFeedback.textContent = msg;
                billFeedback.removeAttribute('hidden');
            } else {
                billFeedback.textContent = '';
                billFeedback.setAttribute('hidden', '');
            }
        };

        const renderMatches = (data) => {
            if (!billMatchesPanel || !billMatchesList || !billMatchesMessage) return;
            billMatchesList.innerHTML = '';
            billMatchesMessage.textContent = data.message || 'Pilih nama yang sesuai:';

            (data.matches || []).forEach((match) => {
                const row = document.createElement('div');
                row.className = 'py-2.5 first:pt-0 last:pb-0 flex flex-wrap items-center justify-between gap-3';

                const info = document.createElement('div');
                info.className = 'min-w-0 flex-1';

                const title = document.createElement('p');
                title.className = 'font-body text-label-lg text-light-on-surface truncate';
                title.textContent = match.nama || '-';

                const sub = document.createElement('p');
                sub.className = 'font-body text-label-sm text-light-on-surface-variant truncate';
                sub.textContent = match.wilayah || 'Wilayah Tirta Kepri';

                info.appendChild(title);
                info.appendChild(sub);

                const chooseBtn = document.createElement('button');
                chooseBtn.type = 'button';
                chooseBtn.className = 'px-3 py-1.5 rounded bg-light-primary text-light-on-primary font-body text-label-sm hover:bg-light-primary-container transition-colors shrink-0';
                chooseBtn.textContent = 'Pilih';
                chooseBtn.addEventListener('click', () => {
                    lookupBill({ token: match.token });
                });

                row.appendChild(info);
                row.appendChild(chooseBtn);
                billMatchesList.appendChild(row);
            });

            billMatchesPanel.removeAttribute('hidden');
        };

        const renderBillDetail = (data) => {
            if (billMatchesPanel) billMatchesPanel.setAttribute('hidden', '');

            const cust = data.customer || {};
            if (billCustomerName) billCustomerName.textContent = cust.nama || '-';
            if (usageOut) usageOut.textContent = data.pemakaian || '-';
            if (periodeOut) periodeOut.textContent = data.periode_label || 'Pemakaian 1 bulan sebelumnya';
            if (totalOut) totalOut.textContent = data.total_formatted || 'Rp 0';

            if (billStatusBadge) {
                billStatusBadge.className = data.is_paid
                    ? 'inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container shrink-0'
                    : 'inline-flex items-center px-3 py-1 rounded-full bg-light-tertiary-container text-light-on-tertiary-container shrink-0';
                const badgeText = billStatusBadge.querySelector('span') || billStatusBadge;
                badgeText.textContent = data.status_label || (data.is_paid ? 'Sudah Lunas' : 'Belum Lunas');
            }
        };

        const lookupBill = async ({ nosamb = '', token = '' }) => {
            if (!token && !nosamb.trim()) {
                setBillError('Silakan masukkan 9 digit Nomor Sambungan atau 5 digit terakhir.');
                return;
            }

            setBillError(null);
            if (billSubmit) {
                billSubmit.disabled = true;
                const labelSpan = billSubmit.querySelector('span:last-child');
                if (labelSpan) labelSpan.textContent = 'Memeriksa...';
            }

            try {
                const formData = new window.FormData(billForm);
                if (token) {
                    formData.delete('nosamb');
                    formData.set('token', token);
                } else {
                    formData.delete('token');
                    formData.set('nosamb', nosamb.trim());
                }

                const response = await window.fetch(billForm.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const payload = await response.json().catch(() => ({}));
                if (!response.ok) {
                    if (billMatchesPanel) billMatchesPanel.setAttribute('hidden', '');
                    setBillError(payload.message || 'Gagal memeriksa data tagihan.');
                    return;
                }

                if (payload.status === 'multiple') {
                    renderMatches(payload);
                } else if (payload.status === 'found') {
                    renderBillDetail(payload);
                }
            } catch {
                setBillError('Terjadi kendala jaringan saat mengambil data dari Pusimpel.');
            } finally {
                if (billSubmit) {
                    billSubmit.disabled = false;
                    const labelSpan = billSubmit.querySelector('span:last-child');
                    if (labelSpan) labelSpan.textContent = 'Periksa Tagihan';
                }
            }
        };

        billForm.addEventListener('submit', (e) => {
            e.preventDefault();
            lookupBill({ nosamb: idInput.value });
        });
    }

    const simForm = document.getElementById('tariff-simulator-form');
    const simSelect = document.getElementById('sim-golongan');
    const simVolumeInput = document.getElementById('sim-pemakaian');

    if (simForm && simSelect && simVolumeInput) {
        const formatRp = (amount) => 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        const toWordsId = (value) => {
            const absVal = Math.floor(Math.abs(value));
            const huruf = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
            if (absVal < 12) return huruf[absVal];
            if (absVal < 20) return `${toWordsId(absVal - 10)} belas`;
            if (absVal < 100) return `${toWordsId(Math.floor(absVal / 10))} puluh ${toWordsId(absVal % 10)}`.trim();
            if (absVal < 200) return `seratus ${toWordsId(absVal - 100)}`.trim();
            if (absVal < 1000) return `${toWordsId(Math.floor(absVal / 100))} ratus ${toWordsId(absVal % 100)}`.trim();
            if (absVal < 2000) return `seribu ${toWordsId(absVal - 1000)}`.trim();
            if (absVal < 1000000) return `${toWordsId(Math.floor(absVal / 1000))} ribu ${toWordsId(absVal % 1000)}`.trim();
            if (absVal < 1000000000) return `${toWordsId(Math.floor(absVal / 1000000))} juta ${toWordsId(absVal % 1000000)}`.trim();
            return String(absVal);
        };

        let tarifs = [];
        try {
            tarifs = JSON.parse(simForm.dataset.simTarifs || '[]');
        } catch {
            tarifs = [];
        }

        const outGolongan = document.getElementById('sim-out-golongan');
        const outTotal = document.getElementById('sim-out-total');
        const outTerbilang = document.getElementById('sim-out-terbilang');
        const outBeban = document.getElementById('sim-out-beban');
        const blockOutputs = [1, 2, 3, 4].map((idx) => ({
            detail: document.getElementById(`sim-out-b${idx}-detail`),
            total: document.getElementById(`sim-out-b${idx}-total`),
        }));

        const calculateSimulation = () => {
            const selected = tarifs.find((item) => item.kode === simSelect.value) || tarifs[0];
            if (!selected) return;

            const parsedVol = parseInt(simVolumeInput.value, 10);
            const volume = Number.isNaN(parsedVol) || parsedVol < 0 ? 0 : parsedVol;

            let blockVolumes = [0, 0, 0, 0];
            let beban = 0;

            if (volume > 0) {
                let remaining = Math.max(0, volume - 10);
                const v2 = Math.min(10, remaining);
                remaining -= v2;
                const v3 = Math.min(10, remaining);
                remaining -= v3;
                const v4 = Math.max(0, remaining);
                blockVolumes = [10, v2, v3, v4];
                beban = selected.beban || 0;
            }

            let usageSubtotal = 0;
            blockVolumes.forEach((vol, index) => {
                const rate = selected.tarif[index] || 0;
                const subtotal = vol * rate;
                usageSubtotal += subtotal;

                const el = blockOutputs[index];
                if (el.detail) {
                    const suffix = index === 0 && volume > 0 && volume < 10 ? ' m³ (min.)' : ' m³';
                    el.detail.textContent = `${vol}${suffix} × ${formatRp(rate)}`;
                }
                if (el.total) {
                    el.total.textContent = formatRp(subtotal);
                }
            });

            const total = usageSubtotal + beban;

            if (outGolongan) outGolongan.textContent = selected.label;
            if (outBeban) outBeban.textContent = formatRp(beban);
            if (outTotal) outTotal.textContent = formatRp(total);
            if (outTerbilang) {
                const words = total === 0 ? 'Nol rupiah' : `${toWordsId(total).replace(/\s+/g, ' ').trim()} rupiah`;
                outTerbilang.textContent = words.charAt(0).toUpperCase() + words.slice(1);
            }
        };

        simForm.addEventListener('submit', (e) => {
            e.preventDefault();
            calculateSimulation();
        });
        simSelect.addEventListener('change', calculateSimulation);
        simVolumeInput.addEventListener('input', calculateSimulation);

        calculateSimulation();
    }

    const bindContactSubmissionForm = (formId, feedbackId) => {
        const form = document.getElementById(formId);
        const feedback = document.getElementById(feedbackId);
        if (!form || !feedback) {
            return;
        }

        form.addEventListener('submit', async (e) => {
            if (!form.action) {
                return;
            }

            e.preventDefault();
            feedback.classList.remove('text-light-error');
            feedback.classList.add('text-light-secondary');

            try {
                const response = await window.fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new window.FormData(form),
                });

                const payload = await response.json().catch(() => ({}));
                if (response.ok) {
                    feedback.textContent = payload.message || 'Terima kasih, pesan Anda telah diterima oleh tim layanan Tirta Kepri.';
                    feedback.removeAttribute('hidden');
                    form.reset();
                } else {
                    const firstError = payload.errors
                        ? Object.values(payload.errors)[0]?.[0]
                        : null;
                    feedback.textContent = firstError || payload.message || 'Periksa kembali isian formulir Anda.';
                    feedback.classList.remove('text-light-secondary');
                    feedback.classList.add('text-light-error');
                    feedback.removeAttribute('hidden');
                }
            } catch {
                feedback.textContent = 'Gagal mengirim pesan. Silakan coba lagi.';
                feedback.classList.remove('text-light-secondary');
                feedback.classList.add('text-light-error');
                feedback.removeAttribute('hidden');
            }
        });
    };

    bindContactSubmissionForm('contact-form', 'contact-feedback');
    bindContactSubmissionForm('contact-page-form', 'contact-page-feedback');

    const filterBtns = Array.from(document.querySelectorAll('.news-filter-btn')).filter((btn) => btn.tagName === 'BUTTON');
    const newsCards = document.querySelectorAll('.news-card');
    const searchInput = document.getElementById('news-search-input');
    const searchForm = document.getElementById('news-search-form');

    if (searchForm && searchInput) {
        searchInput.addEventListener('search', () => {
            searchForm.submit();
        });
    } else if (filterBtns.length > 0 && newsCards.length > 0) {
        let activeFilter = 'semua';

        const applyNewsFilter = () => {
            const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
            newsCards.forEach((card) => {
                const cat = card.getAttribute('data-category');
                const text = card.textContent.toLowerCase();
                const matchesCat = activeFilter === 'semua' || cat === activeFilter;
                const matchesSearch = !query || text.includes(query);
                if (matchesCat && matchesSearch) {
                    card.removeAttribute('hidden');
                    card.classList.add('is-revealed');
                } else {
                    card.setAttribute('hidden', '');
                }
            });
        };

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeFilter = btn.getAttribute('data-filter') || 'semua';
                filterBtns.forEach((item) => {
                    item.classList.remove('bg-light-primary', 'text-light-on-primary');
                    item.classList.add('bg-light-surface-container-low', 'text-light-on-surface-variant');
                });
                btn.classList.add('bg-light-primary', 'text-light-on-primary');
                btn.classList.remove('bg-light-surface-container-low', 'text-light-on-surface-variant');
                applyNewsFilter();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyNewsFilter);
        }
    }

    const copyBtn = document.getElementById('copy-link-btn');
    const copyLabel = document.getElementById('copy-link-label');

    if (copyBtn && copyLabel) {
        copyBtn.addEventListener('click', () => {
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(window.location.href).catch(() => {});
            }
            copyLabel.textContent = 'Tautan Disalin';
            window.setTimeout(() => {
                copyLabel.textContent = 'Salin Tautan';
            }, 2000);
        });
    }

    const sidebarToggle = document.getElementById('sidebar-mobile-toggle');
    const sidebarMobileIcon = document.getElementById('sidebar-mobile-toggle-icon');
    const adminNav = document.getElementById('admin-nav');

    if (sidebarToggle && adminNav) {
        const setMobileAdminNav = (open) => {
            adminNav.classList.toggle('hidden', !open);
            adminNav.classList.toggle('flex', open);
            sidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            sidebarToggle.setAttribute('aria-label', open ? 'Tutup menu admin' : 'Tampilkan menu admin');
            if (sidebarMobileIcon) {
                sidebarMobileIcon.textContent = open ? 'close' : 'menu';
            }
        };

        sidebarToggle.addEventListener('click', () => {
            const isOpen = adminNav.classList.contains('flex') && !adminNav.classList.contains('hidden');
            setMobileAdminNav(!isOpen);
        });

        adminNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    setMobileAdminNav(false);
                }
            });
        });

        document.addEventListener('click', (event) => {
            if (
                window.innerWidth < 1024
                && adminNav.classList.contains('flex')
                && !adminNav.classList.contains('hidden')
                && adminSidebar
                && !adminSidebar.contains(event.target)
            ) {
                setMobileAdminNav(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && adminNav.classList.contains('flex') && !adminNav.classList.contains('hidden')) {
                setMobileAdminNav(false);
            }
        });
    }

    const adminSidebar = document.getElementById('admin-sidebar');
    const desktopToggleBtn = document.getElementById('sidebar-toggle-btn');
    const desktopToggleIcon = document.getElementById('sidebar-toggle-icon');
    const sidebarResizeHandle = document.getElementById('sidebar-resize-handle');
    const sidebarStorageKey = 'tirta-admin-sidebar-collapsed';
    const sidebarWidthStorageKey = 'tirta-admin-sidebar-width';
    const minSidebarWidth = 200;
    const maxSidebarWidth = 360;
    const defaultSidebarWidth = 256;

    if (adminSidebar && desktopToggleBtn) {
        const setSidebarWidth = (widthPx) => {
            const clamped = Math.max(minSidebarWidth, Math.min(maxSidebarWidth, Math.round(widthPx)));
            document.documentElement.style.setProperty('--admin-sidebar-width', `${clamped}px`);
            try {
                window.localStorage.setItem(sidebarWidthStorageKey, String(clamped));
            } catch {
                // Ignore storage errors.
            }
        };

        const applyDesktopSidebarState = (collapsed) => {
            document.documentElement.classList.toggle('sidebar-is-collapsed', collapsed);
            adminSidebar.setAttribute('data-collapsed', collapsed ? 'true' : 'false');
            desktopToggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            desktopToggleBtn.setAttribute('aria-label', collapsed ? 'Buka penuh menu navigasi admin' : 'Kecilkan menu navigasi admin');
            if (desktopToggleIcon) {
                desktopToggleIcon.textContent = collapsed ? 'menu' : 'menu_open';
            }
        };

        try {
            const savedCollapsed = window.localStorage.getItem(sidebarStorageKey) === '1';
            applyDesktopSidebarState(savedCollapsed);
        } catch {
            applyDesktopSidebarState(false);
        }

        const toggleDesktopSidebar = () => {
            const nextCollapsed = adminSidebar.getAttribute('data-collapsed') !== 'true';
            applyDesktopSidebarState(nextCollapsed);
            try {
                window.localStorage.setItem(sidebarStorageKey, nextCollapsed ? '1' : '0');
            } catch {
                // Ignore storage errors.
            }
        };

        desktopToggleBtn.addEventListener('click', toggleDesktopSidebar);

        if (sidebarResizeHandle) {
            let dragging = false;

            const stopDragging = () => {
                if (!dragging) return;
                dragging = false;
                adminSidebar.classList.remove('is-resizing');
                document.body.style.cursor = '';
                document.body.style.userSelect = '';
            };

            sidebarResizeHandle.addEventListener('pointerdown', (event) => {
                if (window.innerWidth < 1024) return;
                dragging = true;
                adminSidebar.classList.add('is-resizing');
                document.body.style.cursor = 'col-resize';
                document.body.style.userSelect = 'none';
                event.preventDefault();
            });

            window.addEventListener('pointermove', (event) => {
                if (!dragging) return;
                if (adminSidebar.getAttribute('data-collapsed') === 'true' && event.clientX > 120) {
                    applyDesktopSidebarState(false);
                    try {
                        window.localStorage.setItem(sidebarStorageKey, '0');
                    } catch {
                        // Ignore storage errors.
                    }
                }
                setSidebarWidth(event.clientX);
            });

            window.addEventListener('pointerup', stopDragging);
            window.addEventListener('pointercancel', stopDragging);

            sidebarResizeHandle.addEventListener('dblclick', () => {
                setSidebarWidth(defaultSidebarWidth);
                applyDesktopSidebarState(false);
                try {
                    window.localStorage.setItem(sidebarStorageKey, '0');
                } catch {
                    // Ignore storage errors.
                }
            });

            sidebarResizeHandle.addEventListener('keydown', (event) => {
                if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
                event.preventDefault();
                const current = parseInt(
                    getComputedStyle(document.documentElement).getPropertyValue('--admin-sidebar-width') || String(defaultSidebarWidth),
                    10,
                ) || defaultSidebarWidth;
                setSidebarWidth(current + (event.key === 'ArrowRight' ? 16 : -16));
            });
        }
    }

    const adminSearchInput = document.getElementById('admin-search-input');
    const editorSections = document.querySelectorAll('[data-editor-section]');

    if (adminSearchInput && editorSections.length > 0) {
        adminSearchInput.addEventListener('input', () => {
            const query = adminSearchInput.value.trim().toLowerCase();
            editorSections.forEach((sec) => {
                const keywords = (sec.getAttribute('data-editor-section') || '').toLowerCase();
                const text = sec.textContent.toLowerCase();
                sec.hidden = Boolean(query && !keywords.includes(query) && !text.includes(query));
            });
        });
    }

    const featuredImageUrlInput = document.getElementById('featured-image-url-input');

    document.querySelectorAll('img[data-image-preview]').forEach((previewImg) => {
        const inputId = previewImg.getAttribute('data-image-preview');
        const fileInput = inputId ? document.getElementById(inputId) : null;
        if (fileInput) {
            fileInput.addEventListener('change', () => {
                const file = fileInput.files && fileInput.files[0];
                if (file) {
                    previewImg.src = URL.createObjectURL(file);
                    if (inputId === 'featured-image-input' && featuredImageUrlInput) {
                        featuredImageUrlInput.value = '';
                    }
                }
            });
        }
    });

    const statusSelect = document.getElementById('article-status-select');
    const statusPill = document.getElementById('post-status-pill');
    const editorToast = document.getElementById('editor-toast');
    const closeToastBtn = document.getElementById('close-toast-btn');

    if (statusSelect && statusPill) {
        statusSelect.addEventListener('change', () => {
            const status = statusSelect.value;
            statusPill.textContent = status;
            if (status === 'Terbit') {
                statusPill.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm shrink-0';
            } else {
                statusPill.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-body text-label-sm shrink-0';
            }
        });
    }

    if (closeToastBtn && editorToast) {
        closeToastBtn.addEventListener('click', () => {
            editorToast.setAttribute('hidden', '');
        });
    }

    const previewImg = document.getElementById('featured-image-preview');
    const featuredFileInput = document.getElementById('featured-image-input');
    const mediaPickBtns = document.querySelectorAll('.media-pick-btn');
    mediaPickBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const src = btn.getAttribute('data-img');
            if (previewImg && src) {
                previewImg.setAttribute('src', src);
            }
            if (featuredImageUrlInput && src) {
                featuredImageUrlInput.value = src;
            }
            if (featuredFileInput) {
                featuredFileInput.value = '';
            }
            mediaPickBtns.forEach((other) => {
                other.classList.remove('border-2', 'border-light-primary');
                other.classList.add('border', 'border-light-outline-variant');
            });
            btn.classList.add('border-2', 'border-light-primary');
            btn.classList.remove('border', 'border-light-outline-variant');
        });
    });

    const newsEditorForm = document.getElementById('news-editor-form');
    const bodyInput = document.getElementById('article-body-input');
    const visualBody = document.getElementById('article-body-visual');
    const bodyError = document.getElementById('article-body-error');
    const formatButtons = document.querySelectorAll('[data-format-action]');

    if (bodyInput && visualBody) {
        const sanitizeEditorUrl = (rawUrl) => {
            const trimmed = String(rawUrl || '').trim();
            if (!trimmed) return null;
            if (trimmed.startsWith('/') || /^(https?:\/\/|mailto:|tel:)/i.test(trimmed)) {
                return trimmed;
            }
            return null;
        };

        const hasMeaningfulContent = (element) => {
            if (element.textContent.replace(/\u00a0/g, ' ').trim() !== '') {
                return true;
            }
            return Array.from(element.querySelectorAll('*')).some((node) => node.tagName.toLowerCase() !== 'br');
        };

        const sanitizeEditorHtml = (rawHtml) => {
            const parsed = new window.DOMParser().parseFromString(String(rawHtml || ''), 'text/html');
            const outDoc = document.implementation.createHTMLDocument('');
            const outRoot = outDoc.createElement('div');
            const blockedTags = new Set([
                'script', 'style', 'iframe', 'object', 'embed', 'svg',
                'math', 'form', 'input', 'textarea', 'select', 'button', 'noscript',
            ]);
            const unwrapTags = new Set([
                'html', 'body', 'span', 'font', 'section', 'article',
                'header', 'footer', 'main', 'aside', 'figure', 'figcaption',
            ]);
            const blockTags = new Set(['p', 'div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'blockquote']);

            const walk = (source, target) => {
                Array.from(source.childNodes).forEach((node) => {
                    if (node.nodeType === window.Node.TEXT_NODE) {
                        target.appendChild(outDoc.createTextNode(node.textContent || ''));
                        return;
                    }
                    if (node.nodeType !== window.Node.ELEMENT_NODE) {
                        return;
                    }

                    const tag = node.tagName.toLowerCase();
                    if (blockedTags.has(tag)) {
                        return;
                    }

                    if (unwrapTags.has(tag)) {
                        walk(node, target);
                        return;
                    }

                    if (tag === 'div') {
                        const hasBlockChild = Array.from(node.children).some((child) => blockTags.has(child.tagName.toLowerCase()));
                        if (hasBlockChild) {
                            walk(node, target);
                        } else {
                            const p = outDoc.createElement('p');
                            walk(node, p);
                            if (hasMeaningfulContent(p)) {
                                target.appendChild(p);
                            }
                        }
                        return;
                    }

                    if (tag === 'br') {
                        target.appendChild(outDoc.createElement('br'));
                        return;
                    }

                    if (tag === 'a') {
                        const safeHref = sanitizeEditorUrl(node.getAttribute('href'));
                        if (!safeHref) {
                            walk(node, target);
                            return;
                        }
                        const link = outDoc.createElement('a');
                        link.setAttribute('href', safeHref);
                        if (/^https?:\/\//i.test(safeHref)) {
                            link.setAttribute('target', '_blank');
                            link.setAttribute('rel', 'noopener noreferrer');
                        }
                        walk(node, link);
                        if (hasMeaningfulContent(link)) {
                            target.appendChild(link);
                        }
                        return;
                    }

                    let mappedTag = null;
                    if (tag === 'b' || tag === 'strong') mappedTag = 'strong';
                    else if (tag === 'i' || tag === 'em') mappedTag = 'em';
                    else if (tag === 'h1' || tag === 'h2') mappedTag = 'h2';
                    else if (tag === 'h3' || tag === 'h4' || tag === 'h5' || tag === 'h6') mappedTag = 'h3';
                    else if (['p', 'u', 'ul', 'ol', 'li', 'blockquote'].includes(tag)) mappedTag = tag;

                    if (!mappedTag) {
                        walk(node, target);
                        return;
                    }

                    const el = outDoc.createElement(mappedTag);
                    walk(node, el);
                    if (hasMeaningfulContent(el)) {
                        target.appendChild(el);
                    }
                });
            };

            walk(parsed.body, outRoot);
            return outRoot.innerHTML.trim();
        };

        const syncBodyInput = () => {
            const plain = visualBody.textContent.replace(/\u00a0/g, ' ').trim();
            if (plain === '') {
                bodyInput.value = '';
                if (!visualBody.querySelector('ul, ol, blockquote, h2, h3')) {
                    visualBody.innerHTML = '';
                }
                return;
            }
            bodyInput.value = sanitizeEditorHtml(visualBody.innerHTML);
            if (bodyError) {
                bodyError.hidden = true;
            }
        };

        const findAncestorLink = () => {
            const selection = window.getSelection();
            if (!selection || selection.rangeCount === 0) return null;
            let node = selection.anchorNode;
            while (node && node !== visualBody) {
                if (node.nodeType === window.Node.ELEMENT_NODE && node.tagName.toLowerCase() === 'a') {
                    return node;
                }
                node = node.parentNode;
            }
            return null;
        };

        const syncToolbarState = () => {
            const selection = window.getSelection();
            const insideEditor = selection && selection.rangeCount > 0 && visualBody.contains(selection.anchorNode);
            if (!insideEditor) return;

            let currentBlock = '';
            try {
                currentBlock = String(document.queryCommandValue('formatBlock') || '').replace(/[<>]/g, '').toLowerCase();
            } catch {
                currentBlock = '';
            }

            const activeStates = {
                bold: (() => {
                    try { return document.queryCommandState('bold'); } catch { return false; }
                })(),
                italic: (() => {
                    try { return document.queryCommandState('italic'); } catch { return false; }
                })(),
                list: (() => {
                    try { return document.queryCommandState('insertUnorderedList'); } catch { return false; }
                })(),
                heading: currentBlock === 'h2',
                quote: currentBlock === 'blockquote',
                link: findAncestorLink() !== null,
            };

            formatButtons.forEach((btn) => {
                const action = btn.getAttribute('data-format-action') || '';
                const active = Boolean(activeStates[action]);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                btn.classList.toggle('bg-light-primary/15', active);
                btn.classList.toggle('text-light-primary', active);
                btn.classList.toggle('text-light-on-surface', !active);
            });
        };

        visualBody.hidden = false;
        bodyInput.classList.add('hidden');
        bodyInput.required = false;

        try {
            document.execCommand('defaultParagraphSeparator', false, 'p');
        } catch {
            // Fallback gracefully on browsers without defaultParagraphSeparator support.
        }

        syncBodyInput();

        visualBody.addEventListener('input', () => {
            syncBodyInput();
            syncToolbarState();
        });
        visualBody.addEventListener('keyup', syncToolbarState);
        visualBody.addEventListener('mouseup', syncToolbarState);
        visualBody.addEventListener('blur', syncBodyInput);

        document.addEventListener('selectionchange', () => {
            if (document.activeElement === visualBody) {
                syncToolbarState();
            }
        });

        visualBody.addEventListener('paste', (event) => {
            const clipboard = event.clipboardData;
            if (!clipboard) return;
            const pastedHtml = clipboard.getData('text/html');
            const pastedText = clipboard.getData('text/plain');
            if (pastedHtml) {
                event.preventDefault();
                const cleanHtml = sanitizeEditorHtml(pastedHtml);
                document.execCommand('insertHTML', false, cleanHtml);
                syncBodyInput();
            } else if (pastedText) {
                event.preventDefault();
                document.execCommand('insertText', false, pastedText);
                syncBodyInput();
            }
        });

        formatButtons.forEach((btn) => {
            btn.addEventListener('mousedown', (event) => {
                event.preventDefault();
            });

            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-format-action');
                visualBody.focus();

                let currentBlock = '';
                try {
                    currentBlock = String(document.queryCommandValue('formatBlock') || '').replace(/[<>]/g, '').toLowerCase();
                } catch {
                    currentBlock = '';
                }

                if (action === 'bold') {
                    document.execCommand('bold', false);
                } else if (action === 'italic') {
                    document.execCommand('italic', false);
                } else if (action === 'heading') {
                    document.execCommand('formatBlock', false, currentBlock === 'h2' ? 'p' : 'h2');
                } else if (action === 'list') {
                    document.execCommand('insertUnorderedList', false);
                } else if (action === 'quote') {
                    document.execCommand('formatBlock', false, currentBlock === 'blockquote' ? 'p' : 'blockquote');
                } else if (action === 'link') {
                    const existingLink = findAncestorLink();
                    const initialUrl = existingLink ? existingLink.getAttribute('href') : 'https://';
                    const rawUrl = window.prompt('Masukkan alamat tautan (URL):', initialUrl || 'https://');
                    if (rawUrl !== null) {
                        const safeUrl = sanitizeEditorUrl(rawUrl);
                        if (!safeUrl) {
                            if (existingLink) {
                                document.execCommand('unlink', false);
                            }
                        } else {
                            const selection = window.getSelection();
                            if (selection && selection.isCollapsed && !existingLink) {
                                const anchor = document.createElement('a');
                                anchor.href = safeUrl;
                                anchor.textContent = 'Tautan';
                                const range = selection.getRangeAt(0);
                                range.insertNode(anchor);
                                range.setStartAfter(anchor);
                                range.collapse(true);
                                selection.removeAllRanges();
                                selection.addRange(range);
                            } else {
                                document.execCommand('createLink', false, safeUrl);
                            }
                        }
                    }
                } else if (action === 'clear') {
                    document.execCommand('removeFormat', false);
                    if (currentBlock === 'h2' || currentBlock === 'h3' || currentBlock === 'blockquote') {
                        document.execCommand('formatBlock', false, 'p');
                    }
                }

                syncBodyInput();
                syncToolbarState();
            });
        });

        if (newsEditorForm) {
            newsEditorForm.addEventListener('submit', (event) => {
                syncBodyInput();
                if (bodyInput.value.trim() === '') {
                    event.preventDefault();
                    if (bodyError) {
                        bodyError.hidden = false;
                    }
                    visualBody.focus();
                }
            });
        }
    }

    const passwordInput = document.getElementById('login-password');
    const togglePasswordBtn = document.getElementById('toggle-password-btn');
    const togglePasswordIcon = document.getElementById('toggle-password-icon');

    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            togglePasswordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
            togglePasswordBtn.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password',
            );
        });
    }

    const adminArticlesList = document.getElementById('admin-articles-list');
    const beritaStatusTabs = document.getElementById('berita-status-tabs');

    if (adminArticlesList && beritaStatusTabs) {
        const rows = Array.from(adminArticlesList.querySelectorAll('.admin-article-row'));
        const tabButtons = Array.from(beritaStatusTabs.querySelectorAll('[data-article-status]'));
        const emptyBanner = document.getElementById('admin-berita-empty');
        let activeStatus = 'all';

        const applyArticleFilters = () => {
            const query = (adminSearchInput ? adminSearchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach((row) => {
                const status = row.getAttribute('data-article-row-status') || '';
                const text = [
                    row.getAttribute('data-editor-section') || '',
                    row.textContent || '',
                ].join(' ').toLowerCase();
                const matches = (activeStatus === 'all' || status === activeStatus)
                    && (!query || text.includes(query));
                row.hidden = !matches;
                if (matches) {
                    visibleCount += 1;
                }
            });

            if (emptyBanner && rows.length > 0) {
                emptyBanner.hidden = visibleCount > 0;
            }
        };

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeStatus = btn.getAttribute('data-article-status') || 'all';
                tabButtons.forEach((other) => {
                    other.classList.remove('bg-light-primary', 'text-light-on-primary');
                    other.classList.add('bg-light-surface-container-low', 'text-light-on-surface-variant');
                });
                btn.classList.remove('bg-light-surface-container-low', 'text-light-on-surface-variant');
                btn.classList.add('bg-light-primary', 'text-light-on-primary');
                applyArticleFilters();
            });
        });

        if (adminSearchInput) {
            adminSearchInput.addEventListener('input', applyArticleFilters);
        }
    }

    document.querySelectorAll('form[data-confirm-delete]').forEach((deleteForm) => {
        deleteForm.addEventListener('submit', (e) => {
            const promptMessage = deleteForm.getAttribute('data-confirm-delete') || 'Hapus data ini?';
            if (!window.confirm(promptMessage)) {
                e.preventDefault();
            }
        });
    });

    const loginForm = document.getElementById('admin-login-form');
    const loginUsername = document.getElementById('login-username');
    const loginFeedback = document.getElementById('login-feedback');
    const loginFeedbackText = document.getElementById('login-feedback-text');

    if (loginForm && loginUsername && passwordInput && loginFeedback && loginFeedbackText) {
        loginForm.addEventListener('submit', (e) => {
            if (!loginUsername.value.trim() || !passwordInput.value.trim()) {
                e.preventDefault();
                loginFeedback.hidden = false;
                loginFeedbackText.textContent = 'Username dan password wajib diisi.';
            }
        });
    }

    const messageList = document.getElementById('message-list');
    const processForm = document.getElementById('process-message-form');

    if (messageList && processForm) {
        const items = Array.from(messageList.querySelectorAll('.msg-item'));
        const inboxSearch = document.getElementById('inbox-search-input');
        const categoryFilter = document.getElementById('category-filter');
        const filterButtons = Array.from(document.querySelectorAll('[data-status-filter]'));
        const emptyState = document.getElementById('inbox-empty-state');

        const detailId = document.getElementById('detail-msg-id');
        const detailBadge = document.getElementById('detail-status-badge');
        const detailSender = document.getElementById('detail-sender');
        const detailTime = document.getElementById('detail-time');
        const detailCustomerNo = document.getElementById('detail-customer-no');
        const detailPhone = document.getElementById('detail-phone');
        const detailCategory = document.getElementById('detail-category');
        const detailBody = document.getElementById('detail-body');
        const detailWaLink = document.getElementById('detail-wa-link');
        const deleteMessageForm = document.getElementById('delete-message-form');
        const processStatus = document.getElementById('process-status');
        const processUnit = document.getElementById('process-unit');
        const processNotes = document.getElementById('process-notes');
        const processFeedback = document.getElementById('process-feedback');

        let activeStatusFilter = 'all';
        let activeItem = items.find((it) => it.classList.contains('border-2')) || items[0] || null;

        const applyBadgeStyle = (el, status) => {
            if (!el) {
                return;
            }
            el.classList.remove(
                'bg-light-primary-container',
                'text-light-on-primary-container',
                'bg-light-secondary-container',
                'text-light-on-secondary-container',
                'bg-light-surface-container-high',
                'text-light-on-surface',
            );
            if (status === 'Baru') {
                el.classList.add('bg-light-primary-container', 'text-light-on-primary-container');
            } else if (status === 'Diproses') {
                el.classList.add('bg-light-secondary-container', 'text-light-on-secondary-container');
            } else {
                el.classList.add('bg-light-surface-container-high', 'text-light-on-surface');
            }
            el.textContent = status;
        };

        const updateCounts = (serverCounts = null) => {
            const counts = serverCounts || items.reduce((acc, it) => {
                const st = it.getAttribute('data-status');
                acc.all += 1;
                if (acc[st] !== undefined) {
                    acc[st] += 1;
                }
                return acc;
            }, { all: 0, Baru: 0, Diproses: 0, Selesai: 0 });

            filterButtons.forEach((btn) => {
                const key = btn.getAttribute('data-status-filter');
                const label = key === 'all' ? 'Semua' : key;
                if (counts[key] !== undefined) {
                    btn.textContent = `${label} (${counts[key]})`;
                }
            });

            const unreadBadge = document.getElementById('sidebar-unread-badge');
            const headerUnread = document.getElementById('header-unread-text');
            if (unreadBadge) {
                unreadBadge.textContent = String(counts.Baru);
            }
            if (headerUnread) {
                headerUnread.textContent = `${counts.Baru} Pesan Baru`;
            }
        };

        const filterMessages = () => {
            const query = (inboxSearch ? inboxSearch.value : '').trim().toLowerCase();
            const cat = categoryFilter ? categoryFilter.value : 'all';
            let visibleCount = 0;

            items.forEach((item) => {
                const st = item.getAttribute('data-status') || '';
                const itemCat = item.getAttribute('data-category') || '';
                const searchable = [
                    item.getAttribute('data-sender') || '',
                    item.getAttribute('data-customer-no') || '',
                    item.getAttribute('data-body') || '',
                    item.getAttribute('data-msg-id') || '',
                ].join(' ').toLowerCase();

                const matches = (activeStatusFilter === 'all' || st === activeStatusFilter)
                    && (cat === 'all' || itemCat === cat)
                    && (!query || searchable.includes(query));

                item.hidden = !matches;
                if (matches) {
                    visibleCount += 1;
                }
            });

            if (emptyState && items.length > 0) {
                emptyState.hidden = visibleCount > 0;
            }
        };

        const selectMessage = (item) => {
            activeItem = item;
            items.forEach((it) => {
                it.classList.remove('border-2', 'border-light-primary');
                it.classList.add('border', 'border-light-outline-variant');
            });
            item.classList.remove('border', 'border-light-outline-variant');
            item.classList.add('border-2', 'border-light-primary');

            const status = item.getAttribute('data-status') || 'Baru';
            const phone = item.getAttribute('data-phone') || '-';
            const sanitizedPhone = phone.replace(/[^0-9+]/g, '');

            if (detailId) detailId.textContent = item.getAttribute('data-msg-id') || '';
            if (detailSender) detailSender.textContent = item.getAttribute('data-sender') || '';
            if (detailTime) detailTime.textContent = `Dikirim pada ${item.getAttribute('data-time') || ''}`;
            if (detailCustomerNo) detailCustomerNo.textContent = item.getAttribute('data-customer-no') || '-';
            if (detailPhone) detailPhone.textContent = phone;
            if (detailCategory) detailCategory.textContent = item.getAttribute('data-category') || '';
            if (detailBody) detailBody.textContent = item.getAttribute('data-body') || '';
            if (detailWaLink) {
                detailWaLink.setAttribute('href', sanitizedPhone ? `tel:${sanitizedPhone}` : '#process-message-form');
            }

            const updateUrl = item.getAttribute('data-update-url');
            if (updateUrl) {
                processForm.setAttribute('action', updateUrl);
            }
            const deleteUrl = item.getAttribute('data-delete-url');
            if (deleteUrl && deleteMessageForm) {
                deleteMessageForm.setAttribute('action', deleteUrl);
            }

            applyBadgeStyle(detailBadge, status);
            if (processStatus) processStatus.value = status;
            if (processUnit) processUnit.value = item.getAttribute('data-unit') || 'Tim Reaksi Cepat Distribusi';
            if (processNotes) processNotes.value = item.getAttribute('data-notes') || '';
            if (processFeedback) processFeedback.textContent = '';
        };

        items.forEach((item) => {
            item.addEventListener('click', () => selectMessage(item));
        });

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeStatusFilter = btn.getAttribute('data-status-filter') || 'all';
                filterButtons.forEach((b) => {
                    b.classList.remove('bg-light-primary', 'text-light-on-primary');
                    b.classList.add('bg-light-surface-container-low', 'text-light-on-surface-variant');
                });
                btn.classList.remove('bg-light-surface-container-low', 'text-light-on-surface-variant');
                btn.classList.add('bg-light-primary', 'text-light-on-primary');
                filterMessages();
            });
        });

        if (inboxSearch) {
            inboxSearch.addEventListener('input', filterMessages);
        }
        if (categoryFilter) {
            categoryFilter.addEventListener('change', filterMessages);
        }

        processForm.addEventListener('submit', async (e) => {
            if (!activeItem) {
                return;
            }
            e.preventDefault();

            try {
                const response = await window.fetch(processForm.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new window.FormData(processForm),
                });

                const payload = await response.json().catch(() => ({}));
                if (response.ok && payload.item) {
                    const newStatus = payload.item.status;
                    activeItem.setAttribute('data-status', newStatus);
                    activeItem.setAttribute('data-unit', payload.item.assigned_unit);
                    activeItem.setAttribute('data-notes', payload.item.admin_notes || '');

                    const itemBadge = activeItem.querySelector('.msg-badge');
                    applyBadgeStyle(itemBadge, newStatus);
                    applyBadgeStyle(detailBadge, newStatus);

                    updateCounts(payload.counts || null);
                    filterMessages();

                    if (processFeedback) {
                        processFeedback.classList.remove('text-light-error');
                        processFeedback.classList.add('text-light-secondary');
                        processFeedback.textContent = payload.message || 'Status pesan diperbarui.';
                    }
                } else if (processFeedback) {
                    processFeedback.classList.remove('text-light-secondary');
                    processFeedback.classList.add('text-light-error');
                    processFeedback.textContent = payload.message || 'Gagal memperbarui status pesan.';
                }
            } catch {
                if (processFeedback) {
                    processFeedback.classList.remove('text-light-secondary');
                    processFeedback.classList.add('text-light-error');
                    processFeedback.textContent = 'Terjadi kesalahan jaringan saat menyimpan status.';
                }
            }
        });
    }

    const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));
    const countupElements = Array.from(document.querySelectorAll('[data-countup]'));
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const parseCountupSpec = (rawText) => {
        const trimmed = rawText.trim();
        const match = trimmed.match(/^([^\d\-+]*?)([+-]?)(\d+(?:[.,]\d+)*)(.*)$/);
        if (!match) return null;

        const [, prefix, sign, numericPart, suffix] = match;
        let normalized = numericPart;
        let useGrouping = false;
        let decimals = 0;
        let decimalSep = ',';

        if (/^\d{1,3}(?:\.\d{3})+$/.test(numericPart)) {
            useGrouping = true;
            normalized = numericPart.replace(/\./g, '');
        } else if (numericPart.includes(',')) {
            const parts = numericPart.split(',');
            const decimalPart = parts.pop() || '';
            const integerPart = parts.join('').replace(/\./g, '');
            useGrouping = numericPart.includes('.');
            decimals = decimalPart.length;
            decimalSep = ',';
            normalized = `${integerPart}.${decimalPart}`;
        } else if (numericPart.includes('.')) {
            const parts = numericPart.split('.');
            const decimalPart = parts.pop() || '';
            const integerPart = parts.join('');
            decimals = decimalPart.length;
            decimalSep = '.';
            normalized = `${integerPart}.${decimalPart}`;
        }

        const target = parseFloat(normalized);
        if (!Number.isFinite(target)) return null;

        return {
            originalText: sign === '+' ? trimmed.replace(/^\+\s*/, '') : trimmed,
            prefix,
            sign: sign === '-' ? '-' : '',
            target,
            decimals,
            useGrouping,
            decimalSep,
            suffix,
        };
    };

    const animateCountup = (el) => {
        if (el.dataset.countupDone === '1') return;
        el.dataset.countupDone = '1';

        const spec = parseCountupSpec(el.textContent || '');
        if (!spec || prefersReducedMotion) return;

        if (!el.getAttribute('aria-label')) {
            el.setAttribute('aria-label', spec.originalText);
        }

        const intFormatter = new Intl.NumberFormat('id-ID', {
            useGrouping: spec.useGrouping,
            maximumFractionDigits: 0,
        });

        const formatCountValue = (val) => {
            if (spec.decimals === 0) {
                return intFormatter.format(Math.round(val));
            }
            const fixed = Math.abs(val).toFixed(spec.decimals);
            const [intStr, fracStr] = fixed.split('.');
            const intFormatted = intFormatter.format(parseInt(intStr, 10) || 0);
            return `${intFormatted}${spec.decimalSep}${fracStr}`;
        };

        const delayAttr = el.dataset.countupDelay || el.closest('[data-reveal]')?.dataset.revealDelay || '0';
        const delayMs = Math.max(0, parseInt(delayAttr, 10) || 0);
        const durationMs = 1000;

        el.textContent = `${spec.prefix}${spec.sign}${formatCountValue(0)}${spec.suffix}`;

        const startAnimation = () => {
            const startTime = performance.now();

            const tick = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / durationMs);
                const eased = 1 - Math.pow(1 - progress, 2);
                const current = spec.target * eased;

                if (progress >= 1) {
                    el.textContent = spec.originalText;
                    return;
                }

                el.textContent = `${spec.prefix}${spec.sign}${formatCountValue(current)}${spec.suffix}`;
                window.requestAnimationFrame(tick);
            };

            window.requestAnimationFrame(tick);
        };

        if (delayMs > 0) {
            window.setTimeout(startAnimation, delayMs);
        } else {
            startAnimation();
        }
    };

    revealElements.forEach((el) => {
        const delay = el.dataset.revealDelay;
        if (delay) {
            const numericDelay = parseInt(delay, 10);
            el.style.setProperty('--reveal-delay', Number.isFinite(numericDelay) ? `${numericDelay}ms` : delay);
        }
    });

    if (prefersReducedMotion || typeof window.IntersectionObserver !== 'function') {
        revealElements.forEach((el) => el.classList.add('is-revealed'));
        document.documentElement.classList.remove('reveal-init');
        return;
    }

    const revealElement = (el) => {
        if (el.classList.contains('is-revealed')) return;
        el.classList.add('is-revealed');
        el.querySelectorAll('[data-countup]').forEach((counter) => animateCountup(counter));
    };

    const revealObserver = new window.IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                revealElement(entry.target);
                revealObserver.unobserve(entry.target);
            });
        },
        {
            threshold: 0.01,
            rootMargin: '0px 0px -24px 0px',
        },
    );

    const countupObserver = new window.IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                animateCountup(entry.target);
                countupObserver.unobserve(entry.target);
            });
        },
        {
            threshold: 0.05,
            rootMargin: '0px 0px -16px 0px',
        },
    );

    window.requestAnimationFrame(() => {
        window.requestAnimationFrame(() => {
            const vh = window.innerHeight || document.documentElement.clientHeight;
            revealElements.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < vh * 0.98 && rect.bottom > 0) {
                    revealElement(el);
                } else {
                    revealObserver.observe(el);
                }
            });
            countupElements.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < vh * 0.98 && rect.bottom > 0) {
                    animateCountup(el);
                } else {
                    countupObserver.observe(el);
                }
            });
        });
    });

    const mitraCarousel = document.getElementById('mitra-carousel');
    const mitraViewport = document.getElementById('mitra-viewport');
    const mitraTrack = document.getElementById('mitra-track');
    const mitraPrev = document.getElementById('mitra-prev-btn');
    const mitraNext = document.getElementById('mitra-next-btn');
    const mitraDots = document.getElementById('mitra-dots');

    if (mitraCarousel && mitraViewport && mitraTrack) {
        const slides = Array.from(mitraTrack.querySelectorAll('.mitra-slide'));
        let currentIndex = 0;
        let maxIndex = 0;
        let autoSlideTimer = null;

        const measureGeometry = () => {
            if (slides.length === 0) return { stepPx: 0, visibleCols: 1 };
            const first = slides[0];
            const second = slides[1];
            const stepPx = second ? second.offsetLeft - first.offsetLeft : first.offsetWidth;
            if (stepPx <= 0) return { stepPx: 0, visibleCols: 1 };
            const gap = second ? Math.max(0, stepPx - first.offsetWidth) : 0;
            const visibleCols = Math.max(1, Math.round((mitraViewport.clientWidth + gap) / stepPx));
            return { stepPx, visibleCols };
        };

        const updatePosition = () => {
            const { stepPx, visibleCols } = measureGeometry();
            maxIndex = Math.max(0, slides.length - visibleCols);
            if (currentIndex > maxIndex) {
                currentIndex = maxIndex;
            }
            const offset = stepPx > 0 ? currentIndex * stepPx : 0;
            mitraTrack.style.transform = `translate3d(-${offset}px, 0, 0)`;

            if (mitraDots) {
                const dotButtons = Array.from(mitraDots.querySelectorAll('button'));
                dotButtons.forEach((btn, idx) => {
                    const isActive = idx === currentIndex;
                    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    const pill = btn.firstElementChild;
                    if (pill) {
                        pill.className = isActive
                            ? 'block h-2 w-6 rounded-full bg-light-primary transition-all duration-300'
                            : 'block h-2 w-2 rounded-full bg-light-outline-variant hover:bg-light-outline transition-all duration-300';
                    }
                });
            }
        };

        const renderDots = () => {
            if (!mitraDots) return;
            const { visibleCols } = measureGeometry();
            const targetMax = Math.max(0, slides.length - visibleCols);
            const dotCount = targetMax + 1;
            if (mitraDots.childElementCount === dotCount) return;

            mitraDots.innerHTML = '';
            for (let i = 0; i < dotCount; i += 1) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('role', 'tab');
                btn.setAttribute('aria-label', `Tampilkan mitra ke-${i + 1}`);
                btn.className = 'w-8 h-8 inline-flex items-center justify-center rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary';
                const pill = document.createElement('span');
                btn.appendChild(pill);
                btn.addEventListener('click', () => {
                    goToSlide(i);
                    restartAutoSlide();
                });
                mitraDots.appendChild(btn);
            }
        };

        const goToSlide = (targetIndex) => {
            const { visibleCols } = measureGeometry();
            maxIndex = Math.max(0, slides.length - visibleCols);
            if (maxIndex === 0) {
                currentIndex = 0;
            } else if (targetIndex > maxIndex) {
                currentIndex = 0;
            } else if (targetIndex < 0) {
                currentIndex = maxIndex;
            } else {
                currentIndex = targetIndex;
            }
            updatePosition();
        };

        const stopAutoSlide = () => {
            if (autoSlideTimer !== null) {
                window.clearInterval(autoSlideTimer);
                autoSlideTimer = null;
            }
        };

        const startAutoSlide = () => {
            stopAutoSlide();
            if (prefersReducedMotion || slides.length <= 1) return;
            autoSlideTimer = window.setInterval(() => {
                if (document.hidden) return;
                goToSlide(currentIndex + 1);
            }, 3500);
        };

        const restartAutoSlide = () => {
            if (prefersReducedMotion) return;
            startAutoSlide();
        };

        if (mitraPrev) {
            mitraPrev.addEventListener('click', () => {
                goToSlide(currentIndex - 1);
                restartAutoSlide();
            });
        }

        if (mitraNext) {
            mitraNext.addEventListener('click', () => {
                goToSlide(currentIndex + 1);
                restartAutoSlide();
            });
        }

        mitraCarousel.addEventListener('mouseenter', stopAutoSlide);
        mitraCarousel.addEventListener('mouseleave', startAutoSlide);
        mitraCarousel.addEventListener('focusin', stopAutoSlide);
        mitraCarousel.addEventListener('focusout', (event) => {
            if (!mitraCarousel.contains(event.relatedTarget)) {
                startAutoSlide();
            }
        });
        mitraCarousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                goToSlide(currentIndex - 1);
                restartAutoSlide();
            } else if (event.key === 'ArrowRight') {
                goToSlide(currentIndex + 1);
                restartAutoSlide();
            }
        });

        window.addEventListener('resize', () => {
            renderDots();
            updatePosition();
        });

        renderDots();
        updatePosition();
        startAutoSlide();
    }

    const tmaNodes = Array.from(document.querySelectorAll('[data-tma-value]'));
    if (tmaNodes.length > 0) {
        const statusColorClasses = {
            Normal: 'text-light-secondary',
            Siaga: 'text-light-tertiary',
            Kritis: 'text-light-error',
        };
        const allStatusClasses = Object.values(statusColorClasses);

        const refreshLiveTma = async () => {
            if (document.hidden) return;
            try {
                const res = await window.fetch('/tma-terkini', {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });
                if (!res.ok) return;
                const data = await res.json().catch(() => null);
                if (!data || !Array.isArray(data.items)) return;

                data.items.forEach((item) => {
                    if (!item || !item.key) return;
                    document.querySelectorAll(`[data-tma-value="${item.key}"]`).forEach((el) => {
                        const currentTarget = el.getAttribute('aria-label') || el.textContent.trim();
                        if (currentTarget !== item.tinggi_muka_air) {
                            el.textContent = item.tinggi_muka_air;
                            el.setAttribute('aria-label', item.tinggi_muka_air);
                        }
                    });
                    document.querySelectorAll(`[data-tma-status="${item.key}"]`).forEach((badge) => {
                        badge.textContent = item.status;
                        allStatusClasses.forEach((cls) => badge.classList.remove(cls));
                        badge.classList.add(statusColorClasses[item.status] || 'text-light-secondary');
                    });
                });
            } catch {
                // Keep existing readings silently on network timeout.
            }
        };

        window.setInterval(refreshLiveTma, 30000);
    }

    const createAnimatedModal = (modalEl) => {
        if (!modalEl) return null;

        let lastTrigger = null;
        let closeTimer = null;
        const closeButtons = Array.from(modalEl.querySelectorAll(`[data-modal-close="${modalEl.id}"]`));

        const finishClose = () => {
            closeTimer = null;
            modalEl.classList.remove('flex', 'is-open', 'is-closing');
            modalEl.classList.add('hidden');
            modalEl.hidden = true;
            document.body.style.overflow = '';
            if (lastTrigger && typeof lastTrigger.setAttribute === 'function') {
                lastTrigger.setAttribute('aria-expanded', 'false');
            }
            if (lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
            }
        };

        const open = (trigger) => {
            if (closeTimer !== null) {
                window.clearTimeout(closeTimer);
                closeTimer = null;
            }
            lastTrigger = trigger;
            if (trigger && typeof trigger.setAttribute === 'function' && trigger.hasAttribute('aria-expanded')) {
                trigger.setAttribute('aria-expanded', 'true');
            }
            modalEl.hidden = false;
            modalEl.classList.remove('hidden', 'is-closing');
            modalEl.classList.add('flex');
            document.body.style.overflow = 'hidden';

            if (prefersReducedMotion) {
                modalEl.classList.add('is-open');
            } else {
                window.requestAnimationFrame(() => {
                    window.requestAnimationFrame(() => {
                        modalEl.classList.add('is-open');
                    });
                });
            }

            const primaryClose = closeButtons[closeButtons.length - 1] || closeButtons[0];
            if (primaryClose) {
                primaryClose.focus();
            }
        };

        const close = () => {
            if (modalEl.hidden || modalEl.classList.contains('is-closing')) return;
            if (prefersReducedMotion) {
                finishClose();
                return;
            }
            modalEl.classList.remove('is-open');
            modalEl.classList.add('is-closing');
            closeTimer = window.setTimeout(finishClose, 1000);
        };

        closeButtons.forEach((btn) => {
            btn.addEventListener('click', close);
        });

        modalEl.addEventListener('click', (event) => {
            if (event.target === modalEl) {
                close();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modalEl.hidden) {
                close();
            }
        });

        return { open, close };
    };

    const pasangBaruController = createAnimatedModal(document.getElementById('pasang-baru-modal'));
    if (pasangBaruController) {
        document.querySelectorAll('[data-pasang-baru-trigger]').forEach((btn) => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                pasangBaruController.open(btn);
            });
        });
    }

    const advisoryModal = document.getElementById('advisory-detail-modal');
    const advisoryModalTitle = document.getElementById('advisory-detail-modal-title');
    const advisoryModalBody = document.getElementById('advisory-detail-modal-body');
    const advisoryModalController = createAnimatedModal(advisoryModal);

    if (advisoryModalController && advisoryModalBody) {
        document.querySelectorAll('[data-advisory-toggle]').forEach((toggle) => {
            const container = toggle.closest('[data-advisory-details]');
            const sourcePanel = container?.querySelector('[data-advisory-panel]');
            if (!sourcePanel) return;

            toggle.addEventListener('click', () => {
                const regionTitle = toggle.getAttribute('data-advisory-title') || 'Detail Wilayah Terdampak';
                if (advisoryModalTitle) {
                    advisoryModalTitle.textContent = `${regionTitle} — Wilayah Terdampak`;
                }
                advisoryModalBody.innerHTML = sourcePanel.innerHTML;
                advisoryModalController.open(toggle);
            });
        });
    }
});
