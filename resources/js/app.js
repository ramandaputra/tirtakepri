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
    const idOut = document.getElementById('bill-customer-id');

    if (billForm && idInput && idOut) {
        billForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const val = idInput.value.trim();
            if (val) {
                idOut.textContent = val;
            }
        });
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

    const filterBtns = document.querySelectorAll('.news-filter-btn');
    const newsCards = document.querySelectorAll('.news-card');
    const searchInput = document.getElementById('news-search-input');

    if (filterBtns.length > 0 && newsCards.length > 0) {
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

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && adminNav.classList.contains('flex') && !adminNav.classList.contains('hidden')) {
                setMobileAdminNav(false);
            }
        });
    }

    const adminSidebar = document.getElementById('admin-sidebar');
    const desktopToggleBtn = document.getElementById('sidebar-toggle-btn');
    const desktopToggleIcon = document.getElementById('sidebar-toggle-icon');
    const sidebarStorageKey = 'tirta-admin-sidebar-collapsed';

    if (adminSidebar && desktopToggleBtn) {
        const applyDesktopSidebarState = (collapsed) => {
            adminSidebar.classList.toggle('lg:hidden', collapsed);
            desktopToggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            desktopToggleBtn.setAttribute('aria-label', collapsed ? 'Buka menu navigasi admin' : 'Tutup menu navigasi admin');
            if (desktopToggleIcon) {
                desktopToggleIcon.textContent = collapsed ? 'menu' : 'menu_open';
            }
        };

        try {
            const savedCollapsed = window.localStorage.getItem(sidebarStorageKey) === '1';
            if (savedCollapsed) {
                applyDesktopSidebarState(true);
            }
        } catch {
            // Ignore storage errors in restricted environments.
        }

        const toggleDesktopSidebar = () => {
            const nextCollapsed = !adminSidebar.classList.contains('lg:hidden');
            applyDesktopSidebarState(nextCollapsed);
            try {
                window.localStorage.setItem(sidebarStorageKey, nextCollapsed ? '1' : '0');
            } catch {
                // Ignore storage errors.
            }
        };

        desktopToggleBtn.addEventListener('click', toggleDesktopSidebar);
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

    const bodyInput = document.getElementById('article-body-input');
    document.querySelectorAll('[data-format-action]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!bodyInput) {
                return;
            }
            const action = btn.getAttribute('data-format-action');
            const start = bodyInput.selectionStart ?? bodyInput.value.length;
            const end = bodyInput.selectionEnd ?? start;
            const selected = bodyInput.value.slice(start, end) || 'Teks berita';
            const wrapped = {
                bold: `**${selected}**`,
                italic: `*${selected}*`,
                heading: `\n## ${selected}`,
                list: `\n- ${selected}`,
                quote: `\n> ${selected}`,
                link: `[${selected}](https://tirtakepri.co.id)`,
            }[action] || selected;

            bodyInput.setRangeText(wrapped, start, end, 'end');
            bodyInput.focus();
        });
    });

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
});
