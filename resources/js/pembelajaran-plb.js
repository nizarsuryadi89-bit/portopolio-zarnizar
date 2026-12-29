/**
 * Zarnizar Learning - Interactive Engine (Bab 6 PLB Semester Genap)
 * Mobile-First: LocalStorage Progress, Sheets Simulator, LKPD, ATS CV Builder & Assessment
 */

(function () {
    'use strict';

    const STORAGE_KEY = 'zl_pembelajaran_plb_v1';
    const TOTAL_WEEKS = 7;

    const Storage = {
        get() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                if (!raw) {
                    return this.defaultState();
                }
                const parsed = JSON.parse(raw);
                return Object.assign(this.defaultState(), parsed);
            } catch (e) {
                console.warn('LocalStorage tidak tersedia:', e);
                return this.defaultState();
            }
        },

        save(state) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
                return true;
            } catch (e) {
                console.warn('Gagal menyimpan progres PLB:', e);
                return false;
            }
        },

        defaultState() {
            return {
                completed_weeks: [],
                week_checklists: {},
                week_quizzes: {},
                lkpd: {},
                lkpd_jurnal: [],
                cv: {},
                email_checks: {},
                assessment: null,
            };
        },

        reset() {
            try {
                localStorage.removeItem(STORAGE_KEY);
                return true;
            } catch (e) {
                return false;
            }
        },

        markWeekComplete(weekId) {
            const state = this.get();
            const id = parseInt(weekId, 10);
            if (!state.completed_weeks.includes(id)) {
                state.completed_weeks.push(id);
                this.save(state);
            }
        },

        isWeekComplete(weekId) {
            const state = this.get();
            return state.completed_weeks.includes(parseInt(weekId, 10));
        },
    };

    window.PLBStorage = Storage;

    document.addEventListener('DOMContentLoaded', () => {
        initResetButtons();
        initCopyButtons();
        initSubtemaTabs();
        initHomeDashboard();
        initWeekPage();
        initSheetsSimulator();
        initLkpdPage();
        initCvBuilderPage();
        initAssessmentPage();
        initResultPage();
    });

    /* 1. Reset Progres */
    function initResetButtons() {
        document.querySelectorAll('.plb-trigger-reset').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (confirm('Yakin ingin mereset seluruh progres belajar PLB, catatan LKPD, CV, dan hasil asesmen pada perangkat ini?')) {
                    Storage.reset();
                    alert('Seluruh progres PLB pada perangkat ini telah direset.');
                    window.location.reload();
                }
            });
        });
    }

    /* 2. Copy to Clipboard Buttons (Mobile-Friendly) */
    function initCopyButtons() {
        document.querySelectorAll('.plb-copy-btn').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const targetId = btn.getAttribute('data-copy-target');
                const targetEl = targetId ? document.getElementById(targetId) : null;
                if (!targetEl) return;

                const text = targetEl.innerText || targetEl.textContent || '';
                try {
                    await navigator.clipboard.writeText(text.trim());
                    const original = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin!';
                    btn.classList.add('btn-success');
                    btn.classList.remove('btn-outline-light', 'btn-outline-dark');
                    setTimeout(() => {
                        btn.innerHTML = original;
                        btn.classList.remove('btn-success');
                        btn.classList.add(btn.getAttribute('data-copy-style') || 'btn-outline-light');
                    }, 1800);
                } catch (err) {
                    const ta = document.createElement('textarea');
                    ta.value = text.trim();
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    alert('Teks berhasil disalin ke clipboard HP!');
                }
            });
        });
    }

    /* 3. Sub-Tema Tabs (UMKM vs Riset Kuliah/Kerja) */
    function initSubtemaTabs() {
        document.querySelectorAll('.plb-tab-switcher').forEach((wrapper) => {
            const buttons = wrapper.querySelectorAll('.plb-tab-btn');
            const panels = wrapper.querySelectorAll('.plb-tab-panel');
            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-tab-target');
                    buttons.forEach((b) => b.classList.toggle('active', b === btn));
                    panels.forEach((p) => {
                        p.style.display = p.getAttribute('data-tab-panel') === target ? 'block' : 'none';
                    });
                });
            });
        });
    }

    /* 4. Home Dashboard Progress */
    function initHomeDashboard() {
        const homeEl = document.querySelector('.plb-home-dashboard');
        if (!homeEl) return;

        const state = Storage.get();
        const completedCount = state.completed_weeks.length;
        const percent = Math.round((completedCount / TOTAL_WEEKS) * 100);

        const bar = document.getElementById('plb-overall-progress');
        const text = document.getElementById('plb-progress-text');
        const countEl = document.getElementById('plb-completed-count');

        if (bar) {
            bar.style.width = `${percent}%`;
            bar.setAttribute('aria-valuenow', String(percent));
        }
        if (text) text.textContent = `${percent}% Selesai`;
        if (countEl) countEl.textContent = `${completedCount} dari ${TOTAL_WEEKS} Minggu Selesai`;

        for (let i = 1; i <= TOTAL_WEEKS; i++) {
            const badge = document.getElementById(`plb-week-status-${i}`);
            const btn = document.getElementById(`plb-week-btn-${i}`);
            if (badge) {
                if (state.completed_weeks.includes(i)) {
                    badge.className = 'zl-badge zl-badge-success';
                    badge.innerHTML = '<i class="bi bi-check-circle-fill"></i> Selesai';
                    if (btn) btn.innerHTML = 'Buka Lagi <i class="bi bi-arrow-right"></i>';
                } else {
                    badge.className = 'zl-badge zl-badge-primary';
                    badge.innerHTML = '<i class="bi bi-book"></i> Siap Dipelajari';
                }
            }
        }

        const assessBadge = document.getElementById('plb-home-assess-status');
        if (assessBadge) {
            if (state.assessment) {
                const passed = state.assessment.kktp_passed;
                assessBadge.className = `zl-badge ${passed ? 'zl-badge-success' : 'zl-badge-warning'}`;
                assessBadge.innerHTML = `<i class="bi bi-award-fill"></i> Skor Terakhir: ${state.assessment.score}/100 (${passed ? 'Tuntas' : 'Perlu Bimbingan'})`;
            } else {
                assessBadge.className = 'zl-badge zl-badge-primary';
                assessBadge.innerHTML = '<i class="bi bi-clock"></i> Belum Dikerjakan';
            }
        }
    }

    /* 5. Week Detail Page (Complete Button, Checklist & 3-Question Quiz) */
    function initWeekPage() {
        const weekRoot = document.querySelector('.plb-week-page');
        if (!weekRoot) return;

        const weekId = parseInt(weekRoot.getAttribute('data-week-id'), 10);

        // Complete Buttons
        const completeBtns = document.querySelectorAll('.plb-btn-complete-week');
        const refreshCompleteUi = () => {
            const done = Storage.isWeekComplete(weekId);
            completeBtns.forEach((btn) => {
                if (done) {
                    btn.classList.remove('zl-btn-outline');
                    btn.classList.add('zl-btn-success');
                    btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Minggu Selesai';
                } else {
                    btn.classList.remove('zl-btn-success');
                    btn.classList.add('zl-btn-outline');
                    btn.innerHTML = '<i class="bi bi-check2-circle"></i> Tandai Selesai';
                }
            });
        };
        refreshCompleteUi();

        completeBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                Storage.markWeekComplete(weekId);
                refreshCompleteUi();
            });
        });

        // Interactive Checklist
        const state = Storage.get();
        const savedChecks = state.week_checklists[weekId] || {};
        document.querySelectorAll('.plb-week-checkbox').forEach((cb) => {
            const idx = cb.getAttribute('data-check-idx');
            const label = cb.closest('.plb-check-item');
            if (savedChecks[idx]) {
                cb.checked = true;
                if (label) label.classList.add('plb-checked');
            }
            cb.addEventListener('change', () => {
                const st = Storage.get();
                if (!st.week_checklists[weekId]) st.week_checklists[weekId] = {};
                st.week_checklists[weekId][idx] = cb.checked;
                Storage.save(st);
                if (label) label.classList.toggle('plb-checked', cb.checked);
            });
        });

        // Weekly Quiz (3 Soal)
        const quizForm = document.getElementById('plb-week-quiz-form');
        if (!quizForm) return;

        const submitBtn = document.getElementById('plb-week-quiz-submit');
        const summaryBox = document.getElementById('plb-week-quiz-summary');

        quizForm.querySelectorAll('.zl-option-label').forEach((lbl) => {
            lbl.addEventListener('click', () => {
                const group = lbl.closest('.zl-options-group');
                if (group) {
                    group.querySelectorAll('.zl-option-label').forEach((o) => o.classList.remove('zl-selected'));
                    lbl.classList.add('zl-selected');
                }
            });
        });

        if (submitBtn) {
            submitBtn.addEventListener('click', () => {
                const cards = quizForm.querySelectorAll('.plb-quiz-item');
                let answered = 0;
                let correct = 0;

                cards.forEach((card) => {
                    const checked = card.querySelector('input[type="radio"]:checked');
                    if (checked) answered++;
                });

                if (answered < cards.length) {
                    alert(`Masih ada ${cards.length - answered} soal kuis yang belum dijawab. Silakan lengkapi terlebih dahulu.`);
                    return;
                }

                cards.forEach((card) => {
                    const kunci = parseInt(card.getAttribute('data-answer'), 10);
                    const checked = card.querySelector('input[type="radio"]:checked');
                    const chosen = parseInt(checked.value, 10);
                    const expBox = card.querySelector('.zl-explanation-box');

                    card.querySelectorAll('.zl-option-label').forEach((lbl) => {
                        lbl.classList.remove('zl-correct', 'zl-incorrect');
                        const inp = lbl.querySelector('input[type="radio"]');
                        const val = parseInt(inp.value, 10);
                        if (val === kunci) lbl.classList.add('zl-correct');
                        if (val === chosen && chosen !== kunci) lbl.classList.add('zl-incorrect');
                    });

                    if (chosen === kunci) {
                        correct++;
                        if (expBox) {
                            expBox.className = 'zl-explanation-box zl-box-correct mt-3';
                            expBox.style.display = 'block';
                        }
                    } else if (expBox) {
                        expBox.className = 'zl-explanation-box zl-box-incorrect mt-3';
                        expBox.style.display = 'block';
                    }
                });

                const score = Math.round((correct / cards.length) * 100);
                const st = Storage.get();
                st.week_quizzes[weekId] = { correct, total: cards.length, score };
                Storage.save(st);
                Storage.markWeekComplete(weekId);
                refreshCompleteUi();

                if (summaryBox) {
                    summaryBox.style.display = 'block';
                    summaryBox.className = `alert border-2 border-dark mt-3 ${score >= 67 ? 'alert-success' : 'alert-warning'}`;
                    summaryBox.innerHTML = `<strong>Skor Kuis Minggu ${weekId}: ${score}/100</strong> (${correct} dari ${cards.length} soal benar). Minggu ini otomatis ditandai selesai!`;
                }
            });
        }
    }

    /* 6. Interactive Google Sheets Formula Simulator (Minggu 2 & 4) */
    function initSheetsSimulator() {
        const simRoot = document.getElementById('plb-sheets-simulator');
        if (!simRoot) return;

        const masterMenu = {
            'Kopi Susu': { modal: 7000, jual: 15000 },
            'Es Teh Manis': { modal: 2500, jual: 6000 },
            'Seblak Original': { modal: 8000, jual: 15000 },
            'Roti Bakar': { modal: 6000, jual: 12000 },
        };

        const umkmRows = [
            { menu: 'Kopi Susu', qty: 4 },
            { menu: 'Es Teh Manis', qty: 6 },
            { menu: 'Seblak Original', qty: 3 },
            { menu: 'Kopi Susu', qty: 2 },
        ];

        const karierRows = [
            { nama: 'Rani', jalur: 'Kuliah', skor: 4 },
            { nama: 'Dimas', jalur: 'Kerja', skor: 3 },
            { nama: 'Siti', jalur: 'Kuliah', skor: 5 },
            { nama: 'Budi', jalur: 'Wirausaha', skor: 2 },
            { nama: 'Nadia', jalur: 'Kerja', skor: 4 },
        ];

        const formatRp = (n) => 'Rp' + Number(n).toLocaleString('id-ID');

        const updateUmkmTotals = () => {
            const tbody = document.getElementById('plb-sim-umkm-body');
            if (!tbody) return;

            let totalOmzet = 0;
            let totalLaba = 0;
            let omzetKopi = 0;

            umkmRows.forEach((row, idx) => {
                const ref = masterMenu[row.menu] || { modal: 0, jual: 0 };
                const omzet = ref.jual * row.qty;
                const laba = (ref.jual - ref.modal) * row.qty;
                totalOmzet += omzet;
                totalLaba += laba;
                if (row.menu === 'Kopi Susu') omzetKopi += omzet;

                const tr = tbody.children[idx];
                if (tr) {
                    const priceCell = tr.querySelector('.plb-umkm-price');
                    const omzetCell = tr.querySelector('.plb-umkm-omzet');
                    const labaCell = tr.querySelector('.plb-umkm-laba');
                    if (priceCell) priceCell.textContent = formatRp(ref.jual);
                    if (omzetCell) omzetCell.textContent = formatRp(omzet);
                    if (labaCell) labaCell.textContent = formatRp(laba);
                }
            });

            const omzetEl = document.getElementById('plb-sim-total-omzet');
            const labaEl = document.getElementById('plb-sim-total-laba');
            const kopiEl = document.getElementById('plb-sim-sumif-kopi');
            const statusEl = document.getElementById('plb-sim-if-target');

            if (omzetEl) omzetEl.textContent = formatRp(totalOmzet);
            if (labaEl) labaEl.textContent = formatRp(totalLaba);
            if (kopiEl) kopiEl.textContent = formatRp(omzetKopi);
            if (statusEl) {
                const tercapai = totalOmzet >= 150000;
                statusEl.textContent = tercapai ? 'Target Tercapai' : 'Perlu Promo';
                statusEl.className = `zl-badge ${tercapai ? 'zl-badge-success' : 'zl-badge-warning'}`;
            }
        };

        const renderUmkm = () => {
            const tbody = document.getElementById('plb-sim-umkm-body');
            if (!tbody) return;
            tbody.innerHTML = '';

            umkmRows.forEach((row, idx) => {
                const tr = document.createElement('tr');
                const optionsHtml = Object.keys(masterMenu)
                    .map((m) => `<option value="${m}" ${m === row.menu ? 'selected' : ''}>${m}</option>`)
                    .join('');

                tr.innerHTML = `
                    <td class="font-mono text-muted">${idx + 2}</td>
                    <td><select class="form-select form-select-sm plb-umkm-menu" data-idx="${idx}">${optionsHtml}</select></td>
                    <td><input type="number" min="1" max="99" class="form-control form-control-sm plb-umkm-qty" data-idx="${idx}" value="${row.qty}" style="width:70px;"></td>
                    <td class="font-mono text-primary plb-umkm-price"></td>
                    <td class="font-mono fw-bold plb-umkm-omzet"></td>
                    <td class="font-mono text-success fw-bold plb-umkm-laba"></td>
                `;
                tbody.appendChild(tr);
            });

            tbody.querySelectorAll('.plb-umkm-menu').forEach((sel) => {
                sel.addEventListener('change', (e) => {
                    umkmRows[parseInt(e.target.dataset.idx, 10)].menu = e.target.value;
                    updateUmkmTotals();
                });
            });
            tbody.querySelectorAll('.plb-umkm-qty').forEach((inp) => {
                inp.addEventListener('input', (e) => {
                    const parsed = parseInt(e.target.value, 10);
                    umkmRows[parseInt(e.target.dataset.idx, 10)].qty = Number.isNaN(parsed) ? 0 : Math.max(0, parsed);
                    updateUmkmTotals();
                });
            });

            updateUmkmTotals();
        };

        const updateKarierTotals = () => {
            const tbody = document.getElementById('plb-sim-karier-body');
            if (!tbody) return;

            let countKuliah = 0;
            let countKerja = 0;
            let sumSkor = 0;

            karierRows.forEach((row, idx) => {
                if (row.jalur === 'Kuliah') countKuliah++;
                if (row.jalur === 'Kerja') countKerja++;
                sumSkor += row.skor;
                const status = row.skor >= 4 ? 'Siap' : (row.skor >= 3 ? 'Cukup' : 'Perlu Bimbingan');
                const badgeClass = row.skor >= 4 ? 'zl-badge-success' : (row.skor >= 3 ? 'zl-badge-warning' : 'zl-badge-danger');

                const tr = tbody.children[idx];
                const badgeEl = tr ? tr.querySelector('.plb-karier-status') : null;
                if (badgeEl) {
                    badgeEl.textContent = status;
                    badgeEl.className = `zl-badge ${badgeClass} plb-karier-status`;
                }
            });

            const kuliahEl = document.getElementById('plb-sim-count-kuliah');
            const kerjaEl = document.getElementById('plb-sim-count-kerja');
            const avgEl = document.getElementById('plb-sim-avg-skor');

            if (kuliahEl) kuliahEl.textContent = `${countKuliah} Siswa`;
            if (kerjaEl) kerjaEl.textContent = `${countKerja} Siswa`;
            if (avgEl) avgEl.textContent = `${(sumSkor / karierRows.length).toFixed(2)} / 5`;
        };

        const renderKarier = () => {
            const tbody = document.getElementById('plb-sim-karier-body');
            if (!tbody) return;
            tbody.innerHTML = '';

            karierRows.forEach((row, idx) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="font-mono text-muted">${idx + 2}</td>
                    <td class="fw-semibold">${row.nama}</td>
                    <td>
                        <select class="form-select form-select-sm plb-karier-jalur" data-idx="${idx}">
                            <option value="Kuliah" ${row.jalur === 'Kuliah' ? 'selected' : ''}>Kuliah</option>
                            <option value="Kerja" ${row.jalur === 'Kerja' ? 'selected' : ''}>Kerja</option>
                            <option value="Wirausaha" ${row.jalur === 'Wirausaha' ? 'selected' : ''}>Wirausaha</option>
                        </select>
                    </td>
                    <td><input type="number" min="1" max="5" class="form-control form-control-sm plb-karier-skor" data-idx="${idx}" value="${row.skor}" style="width:65px;"></td>
                    <td><span class="zl-badge plb-karier-status"></span></td>
                `;
                tbody.appendChild(tr);
            });

            tbody.querySelectorAll('.plb-karier-jalur').forEach((sel) => {
                sel.addEventListener('change', (e) => {
                    karierRows[parseInt(e.target.dataset.idx, 10)].jalur = e.target.value;
                    updateKarierTotals();
                });
            });
            tbody.querySelectorAll('.plb-karier-skor').forEach((inp) => {
                inp.addEventListener('input', (e) => {
                    const parsed = parseInt(e.target.value, 10);
                    karierRows[parseInt(e.target.dataset.idx, 10)].skor = Number.isNaN(parsed) ? 1 : Math.min(5, Math.max(1, parsed));
                    updateKarierTotals();
                });
            });

            updateKarierTotals();
        };

        renderUmkm();
        renderKarier();
    }

    /* 7. LKPD Digital Page (Tabel 6.1 s.d. 6.13) */
    function initLkpdPage() {
        const root = document.getElementById('plb-lkpd-page');
        if (!root) return;

        const state = Storage.get();
        const saved = state.lkpd || {};

        root.querySelectorAll('[data-lkpd-field]').forEach((el) => {
            const key = el.getAttribute('data-lkpd-field');
            if (el.type === 'checkbox') {
                el.checked = Boolean(saved[key]);
            } else if (saved[key] !== undefined) {
                el.value = saved[key];
            }

            const handler = () => {
                const st = Storage.get();
                if (!st.lkpd) st.lkpd = {};
                st.lkpd[key] = el.type === 'checkbox' ? el.checked : el.value;
                Storage.save(st);
                showSaveStatus('plb-lkpd-save-badge');
            };
            el.addEventListener('input', handler);
            el.addEventListener('change', handler);
        });

        // Dynamic Jurnal Rows (Tabel 6.6)
        const jurnalBody = document.getElementById('plb-jurnal-tbody');
        const addBtn = document.getElementById('plb-add-jurnal-row');

        let rows = Array.isArray(state.lkpd_jurnal) && state.lkpd_jurnal.length > 0
            ? state.lkpd_jurnal
            : [
                { tanggal: '15 Jan 2027', aktivitas: 'Pembentukan tim & folder Google Drive', pelaksana: 'Semua Anggota', keterangan: 'Folder & Tabel 6.4 selesai' },
                { tanggal: '29 Jan 2027', aktivitas: 'Observasi lapangan / sebar kuesioner Forms', pelaksana: 'Pencari Data', keterangan: 'Data primer terkumpul' },
                { tanggal: '05 Feb 2027', aktivitas: 'Bangun prototipe Google Sheets & Dashboard', pelaksana: 'Prototipe & Analis', keterangan: 'Rumus VLOOKUP/SUMIF aktif' },
            ];

        const saveJurnal = () => {
            const st = Storage.get();
            st.lkpd_jurnal = rows;
            Storage.save(st);
            showSaveStatus('plb-lkpd-save-badge');
        };

        const renderJurnal = () => {
            if (!jurnalBody) return;
            jurnalBody.innerHTML = '';
            rows.forEach((row, idx) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="text-center font-mono">${idx + 1}</td>
                    <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-j-idx="${idx}" data-j-key="tanggal" value="${escapeHtml(row.tanggal || '')}" placeholder="Tgl/Jam"></td>
                    <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-j-idx="${idx}" data-j-key="aktivitas" value="${escapeHtml(row.aktivitas || '')}" placeholder="Nama aktivitas"></td>
                    <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-j-idx="${idx}" data-j-key="pelaksana" value="${escapeHtml(row.pelaksana || '')}" placeholder="Nama siswa"></td>
                    <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-j-idx="${idx}" data-j-key="keterangan" value="${escapeHtml(row.keterangan || '')}" placeholder="Hasil / kendala"></td>
                    <td class="text-center zl-no-print">
                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 plb-del-jurnal" data-j-idx="${idx}" title="Hapus baris"><i class="bi bi-trash"></i></button>
                    </td>
                `;
                jurnalBody.appendChild(tr);
            });

            jurnalBody.querySelectorAll('input').forEach((inp) => {
                inp.addEventListener('input', (e) => {
                    const i = parseInt(e.target.dataset.jIdx, 10);
                    const k = e.target.dataset.jKey;
                    rows[i][k] = e.target.value;
                    saveJurnal();
                });
            });

            jurnalBody.querySelectorAll('.plb-del-jurnal').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    const i = parseInt(e.currentTarget.dataset.jIdx, 10);
                    if (rows.length > 1) {
                        rows.splice(i, 1);
                        saveJurnal();
                        renderJurnal();
                    }
                });
            });
        };

        renderJurnal();

        if (addBtn) {
            addBtn.addEventListener('click', () => {
                rows.push({ tanggal: '', aktivitas: '', pelaksana: '', keterangan: '' });
                saveJurnal();
                renderJurnal();
            });
        }

        const printBtn = document.getElementById('plb-print-lkpd');
        if (printBtn) {
            printBtn.addEventListener('click', () => {
                document.body.classList.remove('plb-print-cv-only');
                window.print();
            });
        }
    }

    /* 8. CV ATS Builder & Etika Email Page */
    function initCvBuilderPage() {
        const root = document.getElementById('plb-cv-page');
        if (!root) return;

        const defaultCv = {
            nama: 'AHMAD FAUZAN',
            kota: 'Tasikmalaya, Jawa Barat',
            wa: '0812-3456-7890',
            email: 'ahmad.fauzan@gmail.com',
            portfolio: 'https://zarnizar.com/pembelajaran/plb',
            ringkasan: 'Lulusan SMA Negeri 4 Tasikmalaya (2027) yang teliti, cepat belajar, dan memiliki keterampilan pengolahan data menggunakan Google Sheets (VLOOKUP, SUMIF, COUNTIF, IF), Google Forms, kolaborasi cloud, serta literasi AI yang etis. Siap berkontribusi secara profesional di lingkungan kerja maupun perkuliahan.',
            pendidikan: 'SMA Negeri 4 Tasikmalaya — Peminatan Informatika (2024 – 2027)',
            proyek_judul: 'Sistem Pencatatan Kasir & Laba Rugi UMKM Berbasis Google Forms & Sheets',
            proyek_peran: 'Analis Data (Data Analyst) • Jan – Feb 2027',
            proyek_poin: "Merancang struktur database 3-sheet (Master Produk, Transaksi, Dashboard) menggunakan Google Forms & Google Sheets.\nMengotomatisasi perhitungan omzet dan laba bersih harian dengan rumus VLOOKUP, SUMIF, IF, dan IFERROR.\nMenyusun infografis visual, katalog web mini di Canva, dan laporan proyek secara kolaboratif.",
            organisasi: 'Anggota OSIS / Ekstrakurikuler SMAN 4 Tasikmalaya (2025 – 2026) — Membantu pendataan kegiatan sekolah dan publikasi digital.',
            skills: 'Google Sheets & Excel Dasar (SUM, AVERAGE, IF, COUNTIF, SUMIF, VLOOKUP, Grafik), Google Forms & Docs, Canva (Infografis & Website Mini), Literasi AI & Fact-Checking, Komunikasi Email Profesional.',
        };

        const state = Storage.get();
        const data = Object.assign({}, defaultCv, state.cv || {});

        const updatePreview = () => {
            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val || '-';
            };

            setText('cv-prev-nama', (data.nama || 'NAMA LENGKAP').toUpperCase());
            const contactParts = [data.kota, data.wa, data.email, data.portfolio].filter(Boolean);
            setText('cv-prev-kontak', contactParts.join(' | '));
            setText('cv-prev-ringkasan', data.ringkasan);
            setText('cv-prev-pendidikan', data.pendidikan);
            setText('cv-prev-proyek-judul', data.proyek_judul);
            setText('cv-prev-proyek-peran', data.proyek_peran);
            setText('cv-prev-organisasi', data.organisasi);
            setText('cv-prev-skills', data.skills);

            const ul = document.getElementById('cv-prev-proyek-list');
            if (ul) {
                ul.innerHTML = '';
                const lines = (data.proyek_poin || '').split('\n').map((s) => s.trim()).filter(Boolean);
                lines.forEach((line) => {
                    const li = document.createElement('li');
                    li.textContent = line;
                    ul.appendChild(li);
                });
            }
        };

        root.querySelectorAll('[data-cv-field]').forEach((el) => {
            const key = el.getAttribute('data-cv-field');
            el.value = data[key] || '';
            el.addEventListener('input', () => {
                data[key] = el.value;
                const st = Storage.get();
                st.cv = data;
                Storage.save(st);
                updatePreview();
                showSaveStatus('plb-cv-save-badge');
            });
        });

        updatePreview();

        // Preset buttons
        const presetUmkm = document.getElementById('plb-cv-preset-umkm');
        const presetKarier = document.getElementById('plb-cv-preset-karier');

        const applyPreset = (patch) => {
            Object.assign(data, patch);
            root.querySelectorAll('[data-cv-field]').forEach((el) => {
                const key = el.getAttribute('data-cv-field');
                if (patch[key] !== undefined) el.value = patch[key];
            });
            const st = Storage.get();
            st.cv = data;
            Storage.save(st);
            updatePreview();
            showSaveStatus('plb-cv-save-badge');
        };

        if (presetUmkm) {
            presetUmkm.addEventListener('click', () => {
                applyPreset({
                    ringkasan: defaultCv.ringkasan,
                    proyek_judul: defaultCv.proyek_judul,
                    proyek_peran: defaultCv.proyek_peran,
                    proyek_poin: defaultCv.proyek_poin,
                });
            });
        }

        if (presetKarier) {
            presetKarier.addEventListener('click', () => {
                applyPreset({
                    ringkasan: 'Calon mahasiswa lulusan SMA Negeri 4 Tasikmalaya (2027) dengan minat kuat pada analisis data dan riset terapan. Terampil merancang kuesioner Google Forms, mengolah data statistik deskriptif di Google Sheets, menyusun laporan ilmiah rapi, serta memanfaatkan AI secara etis.',
                    proyek_judul: 'Riset Mini & Dashboard Pemetaan Kesiapan Pasca-SMA Siswa XII SMAN 4 Tasikmalaya',
                    proyek_peran: 'Peneliti & Analis Data • Jan – Feb 2027',
                    proyek_poin: "Merancang instrumen survei terstruktur menggunakan Google Forms dan mengumpulkan 30+ data responden valid.\nMengolah persentase minat kuliah/kerja dan skor kesiapan menggunakan Google Sheets (COUNTIF, AVERAGE, IF, Grafik).\nMemublikasikan infografis panduan karier dan laporan riset lengkap sesuai standar akademik.",
                });
            });
        }

        const printCvBtn = document.getElementById('plb-print-cv-btn');
        if (printCvBtn) {
            printCvBtn.addEventListener('click', () => {
                document.body.classList.add('plb-print-cv-only');
                window.print();
                setTimeout(() => document.body.classList.remove('plb-print-cv-only'), 500);
            });
        }

        // Email Pre-Send Checklist
        const savedEmailChecks = state.email_checks || {};
        root.querySelectorAll('.plb-email-check').forEach((cb) => {
            const idx = cb.getAttribute('data-email-check');
            const label = cb.closest('.plb-check-item');
            if (savedEmailChecks[idx]) {
                cb.checked = true;
                if (label) label.classList.add('plb-checked');
            }
            cb.addEventListener('change', () => {
                const st = Storage.get();
                if (!st.email_checks) st.email_checks = {};
                st.email_checks[idx] = cb.checked;
                Storage.save(st);
                if (label) label.classList.toggle('plb-checked', cb.checked);
            });
        });
    }

    /* 9. Asesmen Akhir PLB (10 Soal, KKTP 75) */
    function initAssessmentPage() {
        const form = document.getElementById('plb-assessment-form');
        if (!form) return;

        const submitBtn = document.getElementById('plb-assessment-submit');
        const answeredCountEl = document.getElementById('plb-assess-answered');
        const nameInput = document.getElementById('plb-student-name');
        const classInput = document.getElementById('plb-student-class');

        const updateStatus = () => {
            let count = 0;
            for (let i = 1; i <= 10; i++) {
                const checked = form.querySelector(`input[name="q${i}"]:checked`);
                const palBtn = document.getElementById(`plb-pal-${i}`);
                if (checked) {
                    count++;
                    if (palBtn) palBtn.classList.add('zl-palette-answered');
                } else if (palBtn) {
                    palBtn.classList.remove('zl-palette-answered');
                }
            }
            if (answeredCountEl) answeredCountEl.textContent = `${count} / 10 Dijawab`;
        };

        form.querySelectorAll('.zl-option-label').forEach((lbl) => {
            lbl.addEventListener('click', () => {
                const group = lbl.closest('.zl-options-group');
                if (group) {
                    group.querySelectorAll('.zl-option-label').forEach((o) => o.classList.remove('zl-selected'));
                    lbl.classList.add('zl-selected');
                }
                setTimeout(updateStatus, 20);
            });
        });

        document.querySelectorAll('.plb-palette-jump').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(`plb-soal-${btn.dataset.q}`);
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        if (submitBtn) {
            submitBtn.addEventListener('click', () => {
                const studentName = (nameInput?.value || '').trim();
                const studentClass = (classInput?.value || '').trim();

                if (!studentName) {
                    alert('Mohon isi Nama Lengkap Siswa terlebih dahulu sebelum mengirim jawaban.');
                    nameInput?.focus();
                    return;
                }

                const answers = {};
                let missing = [];
                let correctCount = 0;

                for (let i = 1; i <= 10; i++) {
                    const card = document.getElementById(`plb-soal-${i}`);
                    const kunci = card ? card.getAttribute('data-kunci') : 'A';
                    const checked = form.querySelector(`input[name="q${i}"]:checked`);
                    if (!checked) {
                        missing.push(i);
                    } else {
                        answers[i] = checked.value;
                        if (checked.value === kunci) correctCount++;
                    }
                }

                if (missing.length > 0) {
                    alert(`Masih ada soal yang belum dijawab: Nomor ${missing.join(', ')}. Silakan lengkapi seluruh 10 soal.`);
                    const first = document.getElementById(`plb-soal-${missing[0]}`);
                    first?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                const score = correctCount * 10;
                const kktpPassed = score >= 75;
                const now = new Date();
                const dateStr = now.toLocaleDateString('id-ID', {
                    day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit',
                });

                const st = Storage.get();
                st.assessment = {
                    name: studentName,
                    class_name: studentClass || 'Kelas XII',
                    score,
                    correct: correctCount,
                    wrong: 10 - correctCount,
                    kktp_passed: kktpPassed,
                    answers,
                    completed_at: dateStr,
                };
                Storage.save(st);

                const resultUrl = form.getAttribute('data-result-url') || '/pembelajaran/plb/hasil';
                window.location.href = resultUrl;
            });
        }
    }

    /* 10. Halaman Hasil Asesmen Akhir PLB */
    function initResultPage() {
        const resultPage = document.querySelector('.plb-result-page');
        if (!resultPage) return;

        const state = Storage.get();
        const assess = state.assessment;
        const emptyBox = document.getElementById('plb-result-empty');
        const contentBox = document.getElementById('plb-result-content');

        if (!assess) {
            if (emptyBox) emptyBox.style.display = 'block';
            if (contentBox) contentBox.style.display = 'none';
            return;
        }

        if (emptyBox) emptyBox.style.display = 'none';
        if (contentBox) contentBox.style.display = 'block';

        const setEl = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        setEl('plb-res-name', assess.name || '-');
        setEl('plb-res-class', assess.class_name || '-');
        setEl('plb-res-date', assess.completed_at || '-');
        setEl('plb-res-score', String(assess.score));
        setEl('plb-res-correct', `${assess.correct} Benar`);
        setEl('plb-res-wrong', `${assess.wrong} Salah`);

        const badge = document.getElementById('plb-res-kktp-badge');
        const motiv = document.getElementById('plb-res-motivation');
        if (badge) {
            if (assess.kktp_passed) {
                badge.className = 'zl-badge zl-badge-success fs-6 py-2 px-3';
                badge.innerHTML = '<i class="bi bi-patch-check-fill"></i> TUNTAS (Memenuhi KKTP)';
            } else {
                badge.className = 'zl-badge zl-badge-danger fs-6 py-2 px-3';
                badge.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> PERLU BIMBINGAN (< 75)';
            }
        }
        if (motiv) {
            motiv.innerHTML = assess.kktp_passed
                ? '<strong>Luar biasa!</strong> Anda telah menguasai konsep Praktik Lintas Bidang, pengolahan data Google Sheets, literasi AI yang etis, CV ATS, dan etika digital sebagai bekal kuliah maupun dunia kerja.'
                : '<strong>Tetap semangat!</strong> Pelajari kembali pembahasan soal di bawah ini, terutama bagian rumus Spreadsheet dan literasi digital, lalu coba ulangi asesmen hingga mencapai KKTP 75.';
        }

        // Fill Breakdown
        document.querySelectorAll('.plb-breakdown-card').forEach((card) => {
            const qNum = card.getAttribute('data-q');
            const kunci = card.getAttribute('data-kunci');
            const userAns = assess.answers ? (assess.answers[qNum] || '-') : '-';
            const isCorrect = userAns === kunci;

            const userSpan = card.querySelector('.plb-bd-user');
            const statusSpan = card.querySelector('.plb-bd-status');

            if (userSpan) userSpan.textContent = userAns;
            if (statusSpan) {
                statusSpan.className = `zl-badge ${isCorrect ? 'zl-badge-success' : 'zl-badge-danger'}`;
                statusSpan.innerHTML = isCorrect
                    ? '<i class="bi bi-check-circle-fill"></i> Benar (+10)'
                    : '<i class="bi bi-x-circle-fill"></i> Salah (0)';
            }
        });

        const printBtn = document.getElementById('plb-print-result-btn');
        if (printBtn) {
            printBtn.addEventListener('click', () => {
                document.body.classList.remove('plb-print-cv-only');
                window.print();
            });
        }
    }

    function showSaveStatus(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.innerHTML = '<i class="bi bi-cloud-check-fill"></i> Tersimpan otomatis di HP';
        el.className = 'zl-badge zl-badge-success';
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
})();
