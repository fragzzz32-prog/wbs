<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>WBS Kota Bandung – Inspektorat Daerah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        (function () {
            const saved = localStorage.getItem('wbs-theme');
            if (saved === 'dark' || saved === 'light') {
                document.documentElement.setAttribute('data-theme', saved);
            }
        })();
    </script>
</head>
<body>

    <!-- Navbar -->
    <header class="wbs-header">
        <div class="wbs-wrap h-[68px] flex items-center justify-between gap-4">
            <a href="#beranda" class="flex items-center gap-3 no-underline">
                <img src="{{ asset('images/logo-bandung.png') }}" alt="Logo Kota Bandung" class="w-10 h-10 object-contain">
                <div class="leading-tight">
                    <div class="font-bold text-sm sm:text-base" style="color: var(--text);">WBS Kota Bandung</div>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-5 text-sm font-medium" style="color: var(--muted);">
                <a href="#beranda" class="hover:text-[var(--blue)] transition">Beranda</a>
                <a href="#cara-membuat" class="hover:text-[var(--blue)] transition">Cara Membuat Laporan</a>
                <a href="#kriteria-laporan" class="hover:text-[var(--blue)] transition">Kriteria Laporan</a>
                <a href="#laporkan-dugaan" class="hover:text-[var(--blue)] transition">Laporkan Dugaan</a>
                <a href="#lihat-laporan" class="hover:text-[var(--blue)] transition">Lihat Laporan</a>
                <a href="#faq" class="hover:text-[var(--blue)] transition">FAQ</a>
                <a href="#hubungi-kami" class="hover:text-[var(--blue)] transition">Hubungi Kami</a>
            </nav>

            <button type="button" id="themeToggle" onclick="toggleTheme()" aria-label="Ganti tema"
                class="w-9 h-9 rounded-lg flex items-center justify-center border transition"
                style="border-color: var(--line); background: var(--card); color: var(--text);">
                <svg id="sunIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="5"></circle>
                    <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"></path>
                </svg>
                <svg id="moonIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>
        </div>
    </header>

    <!-- 1. Hero Section Statis (Navy) -->
    <section id="beranda" class="wbs-section text-white" style="background-color: var(--navy); background-image: linear-gradient(to right, rgba(255,255,255,0.04) 1px, transparent 1px); background-size: 80px 100%;">
        <div class="wbs-wrap grid grid-cols-1 lg:grid-cols-12 gap-10 items-center py-6 lg:py-10">
            <div class="lg:col-span-7 space-y-5">
                <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold leading-[1.12] text-white">
                    Whistle Blowing System Pemerintah Kota Bandung
                </h1>
                <p class="text-base max-w-xl leading-relaxed text-slate-300">
                    Saluran resmi pelaporan dugaan pelanggaran berkadar pengawasan di lingkungan Pemerintah Kota Bandung dengan jaminan kerahasiaan identitas pelapor.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="#laporkan-dugaan" class="wbs-btn !bg-white !text-[#0B2545] hover:!bg-slate-100 font-bold">
                        Laporkan Dugaan
                    </a>
                    <a href="#lihat-laporan" class="wbs-btn !bg-transparent !text-white !border-white/25 hover:!bg-white/10">
                        Cek Tiket Laporan
                    </a>
                </div>
                <p class="text-xs pt-2 text-slate-300">
                    Bukan laporan pengawasan?
                    <a href="https://www.lapor.go.id/" target="_blank" rel="noopener" class="font-semibold underline underline-offset-4" style="color: #4CCB8B;">
                        Silakan ajukan ke SP4N-LAPOR &rarr;
                    </a>
                </p>
            </div>
            <div class="lg:col-span-5 flex justify-center">
                <div class="w-full max-w-sm bg-white text-[#14263B] rounded-2xl p-6 shadow-2xl border border-slate-200 transform rotate-[1.5deg]">
                    <div class="flex items-start gap-3 pb-4 border-b border-slate-200">
                        <img src="{{ asset('images/logo-bandung.png') }}" alt="Logo Kota Bandung" class="w-10 h-10 object-contain flex-none">
                        <div>
                            <div class="font-bold text-sm text-[#14263B]">Tiket rahasia Anda</div>
                            <div class="text-xs text-[#53667A] leading-snug mt-0.5">Dipakai untuk memantau laporan tanpa membuka identitas</div>
                        </div>
                    </div>
                    <div class="py-4">
                        <div class="font-mono font-extrabold text-lg text-[#00559B] tracking-wide">WBS-2026-55AC19F3</div>
                        <div class="text-xs text-[#53667A] mt-0.5">Status: terkirim</div>
                    </div>
                    <ul class="space-y-2.5 text-xs text-[#14263B]">
                        <li class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#E3F5EA] text-[#0E8A4B] flex items-center justify-center flex-none">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span>Identitas pelapor dilindungi</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#E3F5EA] text-[#0E8A4B] flex items-center justify-center flex-none">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span>Diverifikasi Tim Verifikator</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#E3F5EA] text-[#0E8A4B] flex items-center justify-center flex-none">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span>Ditindaklanjuti Inspektorat</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Scope Triage Strip -->
    <section class="wbs-section">
        <div class="wbs-wrap">
            <div class="mb-6">
                <div class="wbs-eyebrow">Pengalihan &amp; Klasifikasi Laporan</div>
                <h2 class="wbs-h2">Pastikan Jenis Laporan Anda Sesuai</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-card class="flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-lg" style="color: var(--text);">Berkadar Pengawasan (WBS)</h3>
                        <p class="text-sm mt-2 leading-relaxed" style="color: var(--muted);">
                            Tindak pidana korupsi, pungutan liar, gratifikasi/suap, penyalahgunaan wewenang, pelanggaran disiplin &amp; kode etik ASN Pemerintah Kota Bandung.
                        </p>
                    </div>
                    <div class="mt-5">
                        <x-button variant="primary" href="#laporkan-dugaan">Sistem WBS</x-button>
                    </div>
                </x-card>

                <x-card class="flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-lg" style="color: var(--text);">Non-Pengawasan / Layanan Publik (SP4N-LAPOR)</h3>
                        <p class="text-sm mt-2 leading-relaxed" style="color: var(--muted);">
                            Aspirasi, keluhan fasilitas umum, pelayanan administrasi, jalan rusak, dan keluhan laporan publik non-pengawasan.
                        </p>
                    </div>
                    <div class="mt-5">
                        <x-button variant="green" href="https://www.lapor.go.id/" target="_blank" rel="noopener">Menuju SP4N-LAPOR &#8599;</x-button>
                    </div>
                </x-card>
            </div>
        </div>
    </section>

    <!-- 3. Cara Membuat Laporan -->
    <section id="cara-membuat" class="wbs-section wbs-section--paper">
        <div class="wbs-wrap">
            <div class="mb-6">
                <div class="wbs-eyebrow">Cara Membuat Laporan</div>
                <h2 class="wbs-h2">3 Langkah Mudah Melapor</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <x-card>
                    <div class="text-sm font-bold mb-1.5" style="color: var(--blue);">1. Buat Laporan (Pelapor)</div>
                    <p class="text-xs leading-relaxed" style="color: var(--muted);">Isi formulir 4W+1H, uraian kejadian, pihak terlapor, dan sertakan bukti pendukung awal.</p>
                </x-card>
                <x-card>
                    <div class="text-sm font-bold mb-1.5" style="color: var(--blue);">2. Laporan Diterima (Inspektorat)</div>
                    <p class="text-xs leading-relaxed" style="color: var(--muted);">Laporan diterima dan diverifikasi oleh Admin serta ditelaah lebih lanjut oleh Inspektur.</p>
                </x-card>
                <x-card>
                    <div class="text-sm font-bold mb-1.5" style="color: var(--blue);">3. Lihat Laporan (Pantau Status)</div>
                    <p class="text-xs leading-relaxed" style="color: var(--muted);">Gunakan nomor tiket rahasia untuk memantau perkembangan tindak lanjut laporan.</p>
                </x-card>
            </div>
        </div>
    </section>

    <!-- 4. Kriteria Laporan (4W+1H) -->
    <section id="kriteria-laporan" class="wbs-section">
        <div class="wbs-wrap">
            <div class="mb-6">
                <div class="wbs-eyebrow">Kriteria Laporan (4W+1H)</div>
                <h2 class="wbs-h2">Kriteria Laporan yang Efektif (4W+1H)</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ([
                    ['WHAT', 'Perbuatan berindikasi pelanggaran yang diketahui.'],
                    ['WHO', 'Pihak-pihak yang terlibat dan bertanggung jawab.'],
                    ['WHERE', 'Tempat/unit kerja/OPD terjadinya perbuatan.'],
                    ['WHEN', 'Waktu (hari, tanggal, jam) kejadian berlangsung.'],
                    ['HOW', 'Kronologi dan modus bagaimana perbuatan dilakukan.'],
                ] as [$title, $desc])
                    <x-card class="!p-4">
                        <div class="font-bold text-sm" style="color: var(--blue);">{{ $title }}</div>
                        <div class="text-xs mt-1" style="color: var(--muted);">{{ $desc }}</div>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. Formulir "Laporkan Dugaan" (6-Step Wizard) -->
    <section id="laporkan-dugaan" class="wbs-section wbs-section--paper">
        <div class="wbs-wrap">
            <div class="mb-6">
                <div class="wbs-eyebrow">Formulir Pelaporan</div>
                <h2 class="wbs-h2">Laporkan Dugaan Pelanggaran</h2>
            </div>

            <div class="rounded-[14px] overflow-hidden grid grid-cols-1 lg:grid-cols-12 border" style="background: var(--card); border-color: var(--line);">
                <!-- Left Blue Panel -->
                <div class="lg:col-span-3 p-6 text-white flex flex-col justify-between" style="background: var(--navy);">
                    <div>
                        <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M11 5L6 9H2v6h4l5 4V5z"></path>
                                <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold">Laporkan Dugaan</h3>
                        <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                            Sampaikan dugaan pelanggaran secara aman, rahasia, dan terlindungi.
                        </p>
                    </div>
                    <div class="text-[11px] text-slate-400 mt-6">
                        Inspektorat Daerah Kota Bandung
                    </div>
                </div>

                <!-- Right 6-Step Wizard -->
                <div class="lg:col-span-9 p-6">
                    <!-- Stepper Indicator -->
                    <div class="grid grid-cols-6 gap-2 mb-6 text-center text-[11px]" id="wizardStepper">
                        @foreach (['Persetujuan', 'Detail Informasi', 'Pihak Terlapor', 'Lampiran', 'Pelapor', 'Selesai'] as $idx => $label)
                            <div class="step-indicator flex flex-col items-center gap-1" data-step="{{ $idx + 1 }}">
                                <div class="step-circle w-7 h-7 rounded-full flex items-center justify-center font-bold"
                                    style="{{ $idx === 0 ? 'background: var(--green); color: #fff;' : 'background: var(--paper); color: var(--muted); border: 1px solid var(--line);' }}">
                                    {{ $idx + 1 }}
                                </div>
                                <span class="hidden sm:inline font-medium" style="color: var(--muted);">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div id="wizardError" class="hidden mb-4 p-3 rounded text-xs" style="background: var(--red-t); color: var(--red);"></div>

                    <form id="wbsWizardForm" enctype="multipart/form-data">
                        <!-- Step 1: Persetujuan -->
                        <div class="wizard-step" data-step="1">
                            <h4 class="font-bold mb-3" style="color: var(--text);">Pakta Pernyataan Persetujuan</h4>
                            <div class="p-4 rounded text-xs space-y-2 leading-relaxed mb-4 border" style="background: var(--paper); border-color: var(--line); color: var(--muted);">
                                <p>1. Saya menyatakan bahwa informasi yang saya laporkan adalah benar dan sesuai fakta yang saya ketahui tanpa ada paksaan dari pihak mana pun.</p>
                                <p>2. Laporan ini dibuat bukan dengan niat fitnah, mencemarkan nama baik, atau laporan palsu (surat kaleng).</p>
                                <p>3. Saya bersedia berkomunikasi dengan tim pengelola WBS Inspektorat Daerah Kota Bandung apabila diperlukan klarifikasi lebih lanjut.</p>
                            </div>
                            <label class="inline-flex items-center gap-2 text-sm cursor-pointer" style="color: var(--text);">
                                <input type="checkbox" id="agreementCheck" name="agreement" value="1" class="rounded">
                                <span>Saya mengerti dan setuju dengan penjelasan di atas</span>
                            </label>
                            <div class="mt-6 flex justify-end">
                                <x-button variant="green" onclick="nextStep(2)">Buat Laporan &rarr;</x-button>
                            </div>
                        </div>

                        <!-- Step 2: Detail Informasi -->
                        <div class="wizard-step hidden" data-step="2">
                            <div class="space-y-4 text-xs">
                                <div>
                                    <label class="block font-semibold mb-1" style="color: var(--text);">Topik Laporan *</label>
                                    <input type="text" name="topic_text" id="topic_text" required placeholder="Masukkan topik dugaan pelanggaran..." class="wbs-input">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-semibold mb-1" style="color: var(--text);">Tanggal Kejadian *</label>
                                        <input type="date" name="incident_date" id="incident_date" required class="wbs-input">
                                    </div>
                                    <div>
                                        <label class="block font-semibold mb-1" style="color: var(--text);">Tempat Kejadian *</label>
                                        <select name="location_type" id="location_type" required onchange="toggleLocationField()" class="wbs-input">
                                            <option value="">Pilih salah satu</option>
                                            <option value="Tempat Kerja">Tempat Kerja</option>
                                            <option value="Loket Layanan Publik">Loket Layanan Publik</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="opdSelectWrap" class="hidden">
                                    <label class="block font-semibold mb-1" style="color: var(--text);">Pilih OPD / Unit Kerja *</label>
                                    <select name="opd_id" id="opd_id" class="wbs-input">
                                        <option value="">Pilih SKPD / Unit Kerja / Lokasi</option>
                                        @foreach ($opds as $opd)
                                            <option value="{{ $opd->id }}">{{ $opd->nama_opd }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="locationDetailWrap" class="hidden">
                                    <label class="block font-semibold mb-1" style="color: var(--text);">Keterangan Lokasi (Opsional)</label>
                                    <input type="text" name="location_detail" id="location_detail" placeholder="Sebutkan lokasi kejadian..." class="wbs-input">
                                </div>
                                <div>
                                    <label class="block font-semibold mb-1" style="color: var(--text);">Uraian Kejadian (4W+1H) *</label>
                                    <textarea name="description" id="description" rows="4" required placeholder="Jelaskan kronologi kejadian secara rinci: apa, siapa, di mana, kapan, bagaimana..." class="wbs-input"></textarea>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-semibold mb-1" style="color: var(--text);">Jumlah Rupiah</label>
                                        <div class="flex">
                                            <span class="px-3 py-2 border border-r-0 rounded-l text-xs" style="background: var(--paper); border-color: var(--line); color: var(--muted);">Rp.</span>
                                            <input type="number" name="amount_rupiah" min="0" placeholder="0" class="wbs-input !rounded-l-none">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-semibold mb-1" style="color: var(--text);">Lainnya (Barang / Fasilitas)</label>
                                        <input type="text" name="other_items" placeholder="Contoh: Bingkisan, hadiah, atau isi -" class="wbs-input">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-between">
                                <x-button variant="outline" onclick="prevStep(1)">&lsaquo; Sebelumnya</x-button>
                                <x-button variant="green" onclick="nextStep(3)">Selanjutnya &rsaquo;</x-button>
                            </div>
                        </div>

                        <!-- Step 3: Pihak Terlapor -->
                        <div class="wizard-step hidden" data-step="3">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-sm" style="color: var(--text);">Pihak Terlapor</h4>
                                <x-button variant="primary" onclick="addPartyRow()" class="!py-1.5 !px-3 !text-xs">+ Tambah Terlapor</x-button>
                            </div>
                            <div id="partiesContainer" class="space-y-3 text-xs">
                                <div class="party-row grid grid-cols-1 sm:grid-cols-4 gap-2 p-3 rounded border" style="background: var(--paper); border-color: var(--line);">
                                    <input type="text" name="parties[0][name]" placeholder="Nama *" required class="wbs-input">
                                    <input type="text" name="parties[0][nip]" placeholder="NIP (opsional)" class="wbs-input">
                                    <input type="text" name="parties[0][position]" placeholder="Jabatan (opsional)" class="wbs-input">
                                    <input type="text" name="parties[0][work_unit]" placeholder="Unit Kerja *" required class="wbs-input">
                                </div>
                            </div>
                            <div class="mt-6 flex justify-between">
                                <x-button variant="outline" onclick="prevStep(2)">&lsaquo; Sebelumnya</x-button>
                                <x-button variant="green" onclick="nextStep(4)">Selanjutnya &rsaquo;</x-button>
                            </div>
                        </div>

                        <!-- Step 4: Lampiran -->
                        <div class="wizard-step hidden" data-step="4">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <h4 class="font-bold text-sm" style="color: var(--text);">Lampiran Bukti Pendukung</h4>
                                    <p class="text-[11px]" style="color: var(--muted);">Format: .zip, .rar, .doc, .docx, .pdf, .xls, .xlsx, .jpg, .png (Maks. 10 MB)</p>
                                </div>
                                <x-button variant="primary" onclick="addAttachmentRow()" class="!py-1.5 !px-3 !text-xs">+ Tambah Berkas</x-button>
                            </div>
                            <div id="attachmentsContainer" class="space-y-3 text-xs">
                                <div class="attachment-row grid grid-cols-1 sm:grid-cols-2 gap-2 p-3 rounded border" style="background: var(--paper); border-color: var(--line);">
                                    <input type="text" name="attachment_names[]" placeholder="Nama Dokumen (Contoh: Bukti Transfer)" class="wbs-input">
                                    <input type="file" name="attachment_files[]" accept=".zip,.rar,.doc,.docx,.pdf,.xls,.xlsx,.jpg,.jpeg,.png" class="wbs-input">
                                </div>
                            </div>
                            <div class="mt-6 flex justify-between">
                                <x-button variant="outline" onclick="prevStep(3)">&lsaquo; Sebelumnya</x-button>
                                <x-button variant="green" onclick="nextStep(5)">Selanjutnya &rsaquo;</x-button>
                            </div>
                        </div>

                        <!-- Step 5: Pelapor -->
                        <div class="wizard-step hidden" data-step="5">
                            <div class="space-y-3 text-xs">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-semibold mb-1" style="color: var(--text);">Nama Pelapor * (Dirahasiakan)</label>
                                        <input type="text" name="pelapor_name" id="pelapor_name" required class="wbs-input">
                                    </div>
                                    <div>
                                        <label class="block font-semibold mb-1" style="color: var(--text);">No. Handphone *</label>
                                        <input type="text" name="pelapor_phone" id="pelapor_phone" required class="wbs-input">
                                    </div>
                                </div>
                                <div>
                                    <label class="block font-semibold mb-1" style="color: var(--text);">Alamat *</label>
                                    <input type="text" name="pelapor_address" id="pelapor_address" required class="wbs-input">
                                </div>
                                <div>
                                    <label class="block font-semibold mb-1" style="color: var(--text);">Email * (Untuk notifikasi status)</label>
                                    <input type="email" name="pelapor_email" id="pelapor_email" required class="wbs-input">
                                </div>
                            </div>
                            <div class="mt-6 flex justify-between">
                                <x-button variant="outline" onclick="prevStep(4)">&lsaquo; Sebelumnya</x-button>
                                <x-button variant="primary" id="submitReportBtn" onclick="submitWizard()">Kirim Laporan</x-button>
                            </div>
                        </div>

                        <!-- Step 6: Selesai -->
                        <div class="wizard-step hidden text-center py-6" data-step="6">
                            <div class="w-14 h-14 mx-auto rounded-full flex items-center justify-center mb-3" style="background: var(--green-t); color: var(--green);">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold" style="color: var(--text);">Laporan Berhasil Dikirim</h4>
                            <p class="text-xs mt-1" style="color: var(--muted);">Simpan kode tiket rahasia di bawah ini untuk memantau status laporan Anda:</p>
                            <div id="generatedTicketCode" class="inline-block mt-3 px-5 py-2.5 rounded border font-mono text-lg font-bold" style="background: var(--paper); border-color: var(--line); color: var(--blue);">
                                WBS-2026-XXXXXXXX
                            </div>
                            <div class="mt-5">
                                <x-button variant="primary" href="#lihat-laporan" onclick="fillTrackTicket()">Lacak Status Laporan</x-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Lihat Laporan (Lacak Kode Tiket) -->
    <section id="lihat-laporan" class="wbs-section">
        <div class="wbs-wrap max-w-3xl text-center">
            <div class="wbs-eyebrow">Lihat Laporan</div>
            <h2 class="wbs-h2">Lacak Status Laporan Anda</h2>
            <p class="text-xs mt-1 mb-5" style="color: var(--muted);">Masukkan nomor tiket rahasia yang Anda dapatkan saat mengirim laporan untuk melihat progres tindak lanjut.</p>

            <form id="trackForm" onsubmit="trackTicket(event)" class="flex flex-col sm:flex-row gap-2 max-w-xl mx-auto">
                <input type="text" id="trackTicketInput" name="ticket" value="{{ request('ticket') }}" placeholder="Masukkan Nomor Tiket (Contoh: WBS-2026-82DCCE4D)" class="wbs-input flex-1">
                <x-button variant="primary" type="submit">Lacak Laporan</x-button>
            </form>

            <div id="trackResult" class="mt-6 text-left hidden"></div>
        </div>
    </section>

    <!-- 7. FAQ -->
    <section id="faq" class="wbs-section wbs-section--paper">
        <div class="wbs-wrap">
            <div class="mb-6">
                <div class="wbs-eyebrow">Pertanyaan Umum (FAQ)</div>
                <h2 class="wbs-h2">Frequently Asked Questions</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($faqs as $faq)
                    <details class="wbs-card !p-4 group">
                        <summary class="font-semibold text-sm cursor-pointer list-none flex justify-between items-center" style="color: var(--text);">
                            <span>{{ $faq->question }}</span>
                            <svg class="w-4 h-4 transition-transform group-open:rotate-180" style="color: var(--muted);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <p class="text-xs mt-3 leading-relaxed border-t pt-2" style="color: var(--muted); border-color: var(--line);">
                            {{ $faq->answer }}
                        </p>
                    </details>
                @empty
                    <p class="text-xs" style="color: var(--muted);">Belum ada data FAQ.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 8. Hubungi Kami -->
    <section id="hubungi-kami" class="wbs-section !border-b-0">
        <div class="wbs-wrap grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <div>
                <div class="wbs-eyebrow">Hubungi Kami</div>
                <h2 class="wbs-h2">{{ $contact?->opd_name ?? 'Inspektorat Daerah Kota Bandung' }}</h2>
                <div class="mt-4 space-y-2.5 text-xs" style="color: var(--muted);">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-none" style="color: var(--blue);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>{{ $contact?->address ?? 'Jl. Wastukencana No. 2, Kota Bandung' }}</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-none" style="color: var(--blue);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <span>{{ $contact?->email ?? 'inspektorat@bandung.go.id' }}</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-none" style="color: var(--blue);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>{{ $contact?->phone ?? '(022) 4230000' }}</span>
                    </p>
                    @if ($contact?->operational_hours)
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 flex-none" style="color: var(--blue);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            <span>{{ $contact->operational_hours }}</span>
                        </p>
                    @endif
                </div>
            </div>

            <div>
                @if (session('contact_success'))
                    <div class="mb-4 p-3 rounded text-xs" style="background: var(--green-t); color: var(--green);">
                        {{ session('contact_success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('public.contact.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="name" required placeholder="Nama" class="wbs-input">
                        <input type="email" name="email" required placeholder="Email" class="wbs-input">
                    </div>
                    <textarea name="message" rows="3" required placeholder="Pesan" class="wbs-input"></textarea>
                    <x-button variant="primary" type="submit">Kirim Pesan</x-button>
                </form>
            </div>
        </div>
    </section>

    <footer class="wbs-footer">
        &copy; {{ date('Y') }} Pemerintah Kota Bandung. Hak Cipta Dilindungi.
    </footer>

    <script>
        function syncThemeIcons() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark' ||
                (!document.documentElement.getAttribute('data-theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.getElementById('sunIcon').classList.toggle('hidden', !isDark);
            document.getElementById('moonIcon').classList.toggle('hidden', isDark);
        }
        syncThemeIcons();

        function toggleTheme() {
            const current = document.documentElement.getAttribute('data-theme');
            const isDark = current === 'dark' || (!current && window.matchMedia('(prefers-color-scheme: dark)').matches);
            const next = isDark ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('wbs-theme', next);
            syncThemeIcons();
        }

        let partyIndex = 1;
        let lastTicketCode = '';

        function showStep(step) {
            document.querySelectorAll('.wizard-step').forEach(el => {
                el.classList.toggle('hidden', parseInt(el.dataset.step) !== step);
            });
            document.querySelectorAll('.step-indicator').forEach(el => {
                const s = parseInt(el.dataset.step);
                const circle = el.querySelector('.step-circle');
                if (s <= step) {
                    circle.style.background = 'var(--green)';
                    circle.style.color = '#ffffff';
                    circle.style.border = 'none';
                } else {
                    circle.style.background = 'var(--paper)';
                    circle.style.color = 'var(--muted)';
                    circle.style.border = '1px solid var(--line)';
                }
            });
            document.getElementById('wizardError').classList.add('hidden');
        }

        function showError(msg) {
            const box = document.getElementById('wizardError');
            box.textContent = msg;
            box.classList.remove('hidden');
        }

        function toggleLocationField() {
            const val = document.getElementById('location_type').value;
            const opdWrap = document.getElementById('opdSelectWrap');
            const detailWrap = document.getElementById('locationDetailWrap');
            opdWrap.classList.toggle('hidden', val !== 'Tempat Kerja');
            detailWrap.classList.toggle('hidden', val !== 'Loket Layanan Publik' && val !== 'Lainnya');
        }

        function nextStep(target) {
            if (target === 2 && !document.getElementById('agreementCheck').checked) {
                return showError('Anda wajib menyetujui pakta pernyataan terlebih dahulu.');
            }
            if (target === 3) {
                const locType = document.getElementById('location_type').value;
                if (!document.getElementById('topic_text').value.trim() || !document.getElementById('incident_date').value ||
                    !locType || (locType === 'Tempat Kerja' && !document.getElementById('opd_id').value) ||
                    !document.getElementById('description').value.trim()) {
                    return showError('Mohon lengkapi semua kolom wajib (*) pada Detail Informasi.');
                }
            }
            if (target === 4) {
                const firstName = document.querySelector('input[name="parties[0][name]"]').value.trim();
                const firstUnit = document.querySelector('input[name="parties[0][work_unit]"]').value.trim();
                if (!firstName || !firstUnit) {
                    return showError('Mohon lengkapi Nama dan Unit Kerja pihak terlapor.');
                }
            }
            showStep(target);
        }

        function prevStep(target) { showStep(target); }

        function addPartyRow() {
            const container = document.getElementById('partiesContainer');
            const row = document.createElement('div');
            row.className = 'party-row grid grid-cols-1 sm:grid-cols-4 gap-2 p-3 rounded border';
            row.style.background = 'var(--paper)';
            row.style.borderColor = 'var(--line)';
            row.innerHTML = `
                <input type="text" name="parties[${partyIndex}][name]" placeholder="Nama *" required class="wbs-input">
                <input type="text" name="parties[${partyIndex}][nip]" placeholder="NIP (opsional)" class="wbs-input">
                <input type="text" name="parties[${partyIndex}][position]" placeholder="Jabatan (opsional)" class="wbs-input">
                <div class="flex gap-1">
                    <input type="text" name="parties[${partyIndex}][work_unit]" placeholder="Unit Kerja *" required class="wbs-input">
                    <button type="button" onclick="this.closest('.party-row').remove()" class="px-2.5 bg-red-600 text-white rounded">&times;</button>
                </div>
            `;
            container.appendChild(row);
            partyIndex++;
        }

        function addAttachmentRow() {
            const container = document.getElementById('attachmentsContainer');
            const row = document.createElement('div');
            row.className = 'attachment-row grid grid-cols-1 sm:grid-cols-2 gap-2 p-3 rounded border';
            row.style.background = 'var(--paper)';
            row.style.borderColor = 'var(--line)';
            row.innerHTML = `
                <input type="text" name="attachment_names[]" placeholder="Nama Dokumen" class="wbs-input">
                <div class="flex gap-1">
                    <input type="file" name="attachment_files[]" accept=".zip,.rar,.doc,.docx,.pdf,.xls,.xlsx,.jpg,.jpeg,.png" class="wbs-input">
                    <button type="button" onclick="this.closest('.attachment-row').remove()" class="px-2.5 bg-red-600 text-white rounded">&times;</button>
                </div>
            `;
            container.appendChild(row);
        }

        async function submitWizard() {
            const btn = document.getElementById('submitReportBtn');
            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            const form = document.getElementById('wbsWizardForm');
            const formData = new FormData(form);

            try {
                const res = await fetch('{{ route('public.report.store') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal mengirim laporan.');
                    showError(firstErr);
                } else {
                    lastTicketCode = data.ticket_code;
                    document.getElementById('generatedTicketCode').textContent = data.ticket_code;
                    showStep(6);
                }
            } catch (e) {
                showError('Terjadi kesalahan jaringan. Silakan coba lagi.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Kirim Laporan';
            }
        }

        function fillTrackTicket() {
            if (lastTicketCode) {
                document.getElementById('trackTicketInput').value = lastTicketCode;
            }
        }

        async function trackTicket(e) {
            e.preventDefault();
            const ticket = document.getElementById('trackTicketInput').value.trim();
            const box = document.getElementById('trackResult');
            if (!ticket) return;

            box.classList.remove('hidden');
            box.innerHTML = '<div class="p-4 text-xs text-center" style="color: var(--muted);">Mencari tiket...</div>';

            try {
                const res = await fetch('{{ route('public.report.track') }}?ticket=' + encodeURIComponent(ticket));
                const data = await res.json();
                if (!res.ok || !data.found) {
                    box.innerHTML = `<div class="p-4 rounded text-xs" style="background: var(--red-t); color: var(--red);">${data.message || 'Tiket tidak ditemukan.'}</div>`;
                    return;
                }
                const r = data.report;
                const historiesHtml = (r.histories || []).map(h => `
                    <li class="border-l-2 pl-3 pb-3" style="border-color: var(--blue);">
                        <div class="font-semibold" style="color: var(--text);">${h.status} <span class="font-normal" style="color: var(--muted);">(${h.created_at})</span></div>
                        <div style="color: var(--muted);">${h.note || '-'}</div>
                    </li>
                `).join('');

                box.innerHTML = `
                    <div class="wbs-card text-xs space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-3" style="border-color: var(--line);">
                            <div>
                                <div class="font-mono font-bold text-sm" style="color: var(--blue);">${r.ticket_code}</div>
                                <div style="color: var(--muted);">${r.topic || '-'} &bull; ${r.opd || '-'}</div>
                            </div>
                            <span class="wbs-badge wbs-badge--blue">${r.status}</span>
                        </div>
                        ${r.status_display_message ? `<p style="color: var(--text);">${r.status_display_message}</p>` : ''}
                        ${r.latest_note ? `<div class="p-2.5 rounded border" style="background: var(--paper); border-color: var(--line);"><strong>Catatan:</strong> ${r.latest_note}</div>` : ''}
                        <div>
                            <div class="font-bold mb-2" style="color: var(--text);">Linimasa Proses:</div>
                            <ul class="space-y-1">${historiesHtml}</ul>
                        </div>
                    </div>
                `;
            } catch (err) {
                box.innerHTML = '<div class="p-4 rounded text-xs" style="background: var(--red-t); color: var(--red);">Gagal memuat data tiket.</div>';
            }
        }
    </script>
</body>
</html>
