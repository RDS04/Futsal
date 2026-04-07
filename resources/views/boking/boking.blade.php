@extends('layout.layout')
@section("content")

<style>
    .page-logo-bg {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 700px;
        height: 700px;
        opacity: 0.18;
        background-image: url('{{ asset("static/img/logo.png") }}');
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
        z-index: 0;
        pointer-events: none;
    }

    .page-logo-gradient {
        position: fixed;
        top: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0) 0%, rgba(249, 250, 251, 0.25) 100%);
    }

    .content-wrapper {
        position: relative;
        z-index: 10;
    }

    .calendar-card-premium {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.85) 0%, rgba(248, 249, 255, 0.85) 100%);
        border-radius: 16px;
        border: 2px solid rgba(99, 102, 241, 0.1);
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        backdrop-filter: blur(8px);
    }

    .calendar-card-premium:hover {
        box-shadow: 0 15px 40px rgba(99, 102, 241, 0.12);
        border-color: rgba(99, 102, 241, 0.2);
        transform: translateY(-3px);
    }

    .calendar-header-gradient {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        color: white;
        padding: 0.5rem 0.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .calendar-header-gradient h2 {
        font-size: 0.95rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .calendar-nav-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .calendar-nav-button {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .calendar-nav-button:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-1px);
    }

    .calendar-content {
        padding: 0.5rem;
    }

    .calendar-month-title {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6366f1;
        text-align: center;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .calendar-time-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .calendar-time-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-logo-bg"></div>
<div class="page-logo-gradient"></div>

<div class=" page-logo-gradient min-h-screen bg-gray-50 py-5 px-5 content-wrapper">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12 py-10">
            <h1 class="text-5xl font-bold text-gray-900 mb-2 tracking-tight">Pesan Lapangan Futsal</h1>
            <p class="text-lg text-gray-600 font-normal">Pilih lapangan terbaik dan pesan dengan mudah</p>
        </div>

        <!-- Error Alert -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-900 text-red-900 px-4 py-3.5 rounded-md mb-6 text-sm font-medium">
                <strong>❌ Ada kesalahan pada form Anda</strong>
                <ul class="mt-2 ml-4 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Success Alert -->
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3.5 rounded-md mb-6 text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Info Alert -->
        @if (session('info'))
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-800 px-4 py-3.5 rounded-md mb-6 text-sm font-medium">
                ℹ️ {{ session('info') }}
            </div>
        @endif

        <!-- Error Alert (dari Blade) -->
        @if (session('error'))
            <div class="bg-red-50 border-l-4 border-red-900 text-red-900 px-4 py-3.5 rounded-md mb-6 text-sm font-medium">
                <strong>❌ Kesalahan</strong>
                <p class="mt-1">{{ session('error') }}</p>
            </div>
        @endif

        <form action="{{ route('boking.store') }}" method="POST" id="bookingForm">
            @csrf

            <!-- Main Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                
                <!-- Form Section - 1 Column -->
                <div class="bg-white/80 rounded-xl p-6 shadow-md border border-gray-200 hover:shadow-lg transition-shadow duration-300 h-fit backdrop-blur-sm">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-3 border-b-2 border-gray-100 flex items-center gap-2.5">
                        📋 Detail Pemesanan
                    </h2>

                    <!-- Region Info -->
                    <div class="mb-4 p-3 bg-blue-50 border-2 border-blue-200 rounded-lg">
                        <p class="text-xs text-gray-600 font-medium">Region Pemesanan</p>
                        <p class="text-base font-bold text-blue-600 capitalize mt-1">
                            @if($region === 'bypass')
                                Bypass
                            @elseif($region === 'ulakkarang')
                                Ulak Karang
                            @elseif($region === 'batusangkar')
                                Batu Sangkar
                            @endif
                        </p>
                    </div>

                    <!-- Nama Pemesan -->
                    <div class="mb-4">
                        <label for="nama" class="block mb-1.5 text-gray-900 font-semibold text-sm">Nama Pemesan</label>
                        <input type="text" id="nama" name="nama" 
                            value="{{ Auth::check() ? Auth::user()->name : old('nama') }}"
                            placeholder="Masukkan nama lengkap Anda"
                            class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm transition-all duration-200 bg-gray-50 focus:border-blue-600 focus:bg-white focus:ring-3 focus:ring-blue-600/10 focus:outline-none"
                            required>
                        <div class="bg-blue-50 border-l-4 border-blue-600 px-2.5 py-1.5 rounded text-xs text-blue-900 font-medium mt-1">
                            ✓ Nama akan ditampilkan pada booking
                        </div>
                    </div>

                    <!-- Pilih Lapangan -->
                    <div class="mb-4">
                        <label for="lapangan_id" class="block mb-1.5 text-gray-900 font-semibold text-sm">Pilih Lapangan</label>
                        <select id="lapangan_id" name="lapangan_id" 
                            class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm transition-all duration-200 bg-gray-50 focus:border-blue-600 focus:bg-white focus:ring-3 focus:ring-blue-600/10 focus:outline-none"
                            required onchange="handleLapanganChange()">
                            <option value="">-- Pilih Lapangan --</option>
                            @foreach($lapangan as $item)
                                <option value="{{ $item->id }}" data-nama="{{ $item->namaLapangan }}" data-harga="{{ $item->harga }}"
                                    @if($selectedLapanganId && $selectedLapanganId == $item->id) selected @endif>
                                    {{ $item->namaLapangan }} - Rp {{ number_format($item->harga, 0, ',', '.') }}/jam
                                </option>
                            @endforeach
                        </select>
                        <div class="bg-blue-50 border-l-4 border-blue-600 px-2.5 py-1.5 rounded text-xs text-blue-900 font-medium mt-1">
                            Harga per jam sudah termasuk pajak
                        </div>
                    </div>

                    <!-- Hidden Inputs -->
                    <input type="hidden" id="lapangan" name="lapangan" value="">
                    <input type="hidden" id="region" name="region" value="{{ $region }}">
                    <input type="hidden" id="tanggal" name="tanggal" required>

                    <!-- Jam Mulai & Selesai -->
                    <div class="grid grid-cols-2 gap-2 mb-4">
                        <div>
                            <label for="jam_mulai" class="block mb-1.5 text-gray-900 font-semibold text-sm">Jam Mulai</label>
                            <input type="time" id="jam_mulai" name="jam_mulai" readonly
                                class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm transition-all duration-200 bg-gray-50 focus:border-blue-600 focus:bg-white focus:ring-3 focus:ring-blue-600/10 focus:outline-none"
                                required>
                        </div>
                        <div>
                            <label for="jam_selesai" class="block mb-1.5 text-gray-900 font-semibold text-sm">Jam Selesai</label>
                            <input type="time" id="jam_selesai" name="jam_selesai" readonly
                                class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm transition-all duration-200 bg-gray-50 focus:border-blue-600 focus:bg-white focus:ring-3 focus:ring-blue-600/10 focus:outline-none"
                                required>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="mb-0">
                        <label for="catatan" class="block mb-1.5 text-gray-900 font-semibold text-sm">Catatan (Opsional)</label>
                        <textarea id="catatan" name="catatan" 
                            placeholder="Contoh: butuh kursi tambahan, ada acara khusus, dll"
                            class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm transition-all duration-200 bg-gray-50 focus:border-blue-600 focus:bg-white focus:ring-3 focus:ring-blue-600/10 focus:outline-none resize-none"
                            rows="3"></textarea>
                        <div class="bg-blue-50 border-l-4 border-blue-600 px-2.5 py-1.5 rounded text-xs text-blue-900 font-medium mt-1">
                            Catatan akan membantu kami melayani Anda lebih baik
                        </div>
                    </div>
                </div>

                <!-- Calendar & Time Slots Section - 1 Column -->
                <div class="lg:col-span-1">
                    <div class="calendar-time-wrapper">
                        
                        <!-- Calendar Card -->
                        <div class="calendar-card-premium">
                            <div class="calendar-header-gradient">
                                <h2 style="margin: 0; font-size: 0.85rem;">📅 Pilih Tanggal</h2>
                                <div class="calendar-nav-buttons">
                                    <button type="button" onclick="previousMonth()" class="calendar-nav-button" style="padding: 0.3rem 0.6rem; font-size: 0.7rem;">
                                        ← Prev
                                    </button>
                                    <button type="button" onclick="nextMonth()" class="calendar-nav-button" style="padding: 0.3rem 0.6rem; font-size: 0.7rem;">
                                        Next →
                                    </button>
                                </div>
                            </div>
                            
                            <div class="calendar-content">
                                <div class="calendar-month-title" id="monthTitle">Januari 2025</div>
                                <div id="calendarContainer">
                                    <div class="text-center py-2 text-gray-400 text-xs">Memuat kalender...</div>
                                </div>
                            </div>
                        </div>

                        <!-- Time Slots Card -->
                        <div class="bg-white/80 rounded-xl p-4 shadow-md border border-gray-200 hover:shadow-lg transition-shadow duration-300 hidden backdrop-blur-md" id="timeSlotsFullSection">
                            <h2 class="text-sm font-semibold text-gray-900 mb-3 pb-2 border-b-2 border-gray-100 flex items-center gap-2">
                                ⏰ Pilih Waktu
                            </h2>

                            <div class="mt-3 pt-3 border-t-2 border-gray-100">
                                <div class="text-gray-900 font-semibold mb-2 text-xs flex items-center gap-2">Jam Mulai Pemesanan</div>
                                <div class="loading active text-center py-2 text-blue-600 text-xs font-medium" id="timeSlotsLoading">Memuat jam tersedia...</div>
                                <div id="timeSlotsContainer"></div>
                                <div id="timeRangeInfo"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Summary Section -->
            <div class="bg-white rounded-xl p-8 shadow-md border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 pb-4 border-b-2 border-gray-100 flex items-center gap-2.5">
                    Ringkasan Pemesanan
                </h2>
                
                <div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-7">
                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs text-gray-600 font-semibold uppercase tracking-wide">Lapangan</span>
                        <strong id="summaryLapangan" class="text-gray-900 text-base font-semibold">-</strong>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs text-gray-600 font-semibold uppercase tracking-wide">Tanggal</span>
                        <strong id="summaryTanggal" class="text-gray-900 text-base font-semibold">-</strong>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs text-gray-600 font-semibold uppercase tracking-wide">Waktu</span>
                        <strong id="summaryJam" class="text-gray-900 text-base font-semibold">-</strong>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs text-gray-600 font-semibold uppercase tracking-wide">Durasi</span>
                        <strong id="summaryDurasi" class="text-gray-900 text-base font-semibold">-</strong>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs text-gray-600 font-semibold uppercase tracking-wide">Harga per Jam</span>
                        <strong id="summaryHarga" class="text-gray-900 text-base font-semibold">-</strong>
                    </div>
                </div>

                <div class="flex justify-between items-center px-5 py-5 bg-gray-50 rounded-lg border-2 border-gray-200 mb-7">
                    <span class="text-sm text-gray-600 font-semibold">Total Pembayaran</span>
                    <span id="summaryTotal" class="text-blue-600 text-2xl font-bold">Rp 0</span>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="resetForm()"
                        class="flex-1 px-6 py-3 bg-gray-100 text-gray-900 border-2 border-gray-300 rounded-lg text-sm font-semibold cursor-pointer transition-all duration-200 uppercase tracking-wide hover:bg-gray-200 hover:border-blue-600 hover:text-blue-600">
                        Reset Form
                    </button>
                    <button type="submit" id="submitBtn" disabled
                        class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg text-sm font-semibold cursor-pointer transition-all duration-200 uppercase tracking-wide hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/30 hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    // CSS untuk spinner loading
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 12px;
            color: #1a73e8;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .loading.active {
            display: block;
        }

        .loading::after {
            content: '';
            display: inline-block;
            animation: spin 1s linear infinite;
            border: 2.5px solid #e8e8e8;
            border-top-color: #1a73e8;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            margin-left: 8px;
            vertical-align: middle;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 2px;
            margin-bottom: 0;
        }

        .calendar-day-header {
            text-align: center;
            font-weight: 700;
            color: #8b5cf6;
            padding: 3px 0;
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            cursor: pointer;
            border: 1.5px solid #e5e7eb;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.65rem;
            background: white;
            color: #1a1a1a;
            position: relative;
            padding: 1px;
        }

        .calendar-day:hover:not(.other-month):not(.booked) {
            border-color: #6366f1;
            background: #f3e8ff;
            transform: scale(0.95);
        }

        .calendar-day.other-month {
            color: #d1d5db;
            cursor: default;
            background: #f9fafb;
            border-color: #f0f0f0;
        }

        .calendar-day.booked {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #b91c1c;
            border-color: #fca5a5;
            cursor: not-allowed;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.1);
        }

        .calendar-day.selected {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border-color: #6366f1;
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.3);
            transform: scale(1.08);
        }

        .calendar-day.today {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border-color: #86efac;
            color: #166534;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(34, 197, 94, 0.15);
        }

        .time-slots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
            gap: 5px;
            margin-bottom: 10px;
        }

        #timeSlotsContainer {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            #timeSlotsContainer {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 640px) {
            #timeSlotsContainer {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .time-slot {
            padding: 8px 6px;
            border: 1.5px solid #e0e0e0;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.8rem;
            font-weight: 600;
            background: white;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
        }

        .time-slot:hover:not(.unavailable) {
            border-color: #1a73e8;
            background: #f0f7ff;
            transform: translateY(-2px);
        }

        .time-slot.available {
            color: #1a1a1a;
            border-color: #e0e0e0;
        }

        .time-slot.unavailable {
            color: #ccc;
            border-color: #f0f0f0;
            background: #fafafa;
            cursor: not-allowed;
        }

        .time-slot.selected-start {
            background: #1a73e8;
            color: white;
            border-color: #1a73e8;
            box-shadow: 0 2px 8px rgba(26, 115, 232, 0.3);
        }

        .time-slot.selected-end {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }

        #timeRangeInfo {
            background: #dcfce7;
            border-left: 3px solid #22c55e;
            padding: 8px 10px;
            border-radius: 4px;
            color: #166534;
            font-size: 0.8rem;
            font-weight: 500;
            margin-top: 8px;
        }

        #timeRangeInfo em {
            color: #555;
            font-size: 0.75rem;
        }
    `;
    document.head.appendChild(style);
    let currentDate = new Date();
    let selectedDate = null;
    let selectedTimeStart = null;
    let selectedTimeEnd = null;
    let currentLapangan = null;
    let availableHours = [];

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        renderCalendar();
        handleLapanganChange();
    });

    function handleLapanganChange() {
        const select = document.getElementById('lapangan_id');
        const option = select.options[select.selectedIndex];
        const lapanganNama = option.dataset.nama;
        const lapanganId = select.value;

        if (lapanganId) {
            document.getElementById('lapangan').value = lapanganNama;
            currentLapangan = {
                id: lapanganId,
                nama: lapanganNama,
                harga: parseFloat(option.dataset.harga)
            };
            renderCalendar();
            updateSummary();
        } else {
            currentLapangan = null;
            selectedDate = null;
            selectedTimeStart = null;
            selectedTimeEnd = null;
            document.getElementById('timeSlotsFullSection').style.display = 'none';
            document.getElementById('tanggal').value = '';
            document.getElementById('jam_mulai').value = '';
            document.getElementById('jam_selesai').value = '';
            renderCalendar();
            updateSummary();
        }
    }

    function updateCalendar() {
        renderCalendar();
    }

    function renderCalendar() {
        const container = document.getElementById('calendarContainer');
        
        // Jika belum pilih lapangan, tampilkan pesan
        if (!currentLapangan) {
            container.innerHTML = '<div class="text-center py-10 text-gray-400 text-sm font-medium">Pilih lapangan terlebih dahulu untuk melihat ketersediaan</div>';
            return;
        }

        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        
        // Update month title di header
        document.getElementById('monthTitle').textContent = `${monthNames[month]} ${year}`;
        
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();
        const startingDayOfWeek = firstDay.getDay();

        let html = '<div class="calendar-grid">';
        
        // Day headers
        const dayHeaders = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        dayHeaders.forEach(day => {
            html += `<div class="calendar-day-header">${day}</div>`;
        });

        // Empty cells for days before month starts
        for (let i = 0; i < startingDayOfWeek; i++) {
            html += '<div class="calendar-day other-month"></div>';
        }

        // Days of month
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        // Format tanggal lokal tanpa timezone conversion
        const todayStr = String(today.getFullYear()).padStart(4, '0') + '-' +
                         String(today.getMonth() + 1).padStart(2, '0') + '-' +
                         String(today.getDate()).padStart(2, '0');

        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            
            // Format tanggal LOKAL tanpa menggunakan toISOString() yang bisa timezone-offset
            const dateStr = String(date.getFullYear()).padStart(4, '0') + '-' +
                           String(date.getMonth() + 1).padStart(2, '0') + '-' +
                           String(date.getDate()).padStart(2, '0');
            
            let classes = 'calendar-day';
            let isClickable = false;

            if (dateStr === todayStr) {
                classes += ' today';
                isClickable = true;
            } else if (dateStr < todayStr) {
                classes += ' other-month';
                isClickable = false;
            } else {
                // Tanggal di masa depan selalu clickable (cek jam availability di saat pemilihan jam)
                isClickable = true;
            }

            if (dateStr === selectedDate) {
                classes += ' selected';
            }
            
            html += `<div class="${classes}" ${isClickable ? `onclick="selectDate('${dateStr}')" style="cursor: pointer;"` : ''}>${day}</div>`;
        }

        html += '</div>';
        container.innerHTML = html;
    }

    function updateCalendar() {
        renderCalendar();
    }

    function selectDate(dateStr) {
        selectedDate = dateStr;
        selectedTimeStart = null;
        selectedTimeEnd = null;
        document.getElementById('tanggal').value = dateStr;
        renderCalendar();
        
        if (currentLapangan) {
            loadAvailableHours();
            document.getElementById('timeSlotsFullSection').style.display = 'block';
        }
        
        updateSummary();
    }

    function loadAvailableHours() {
        if (!currentLapangan || !selectedDate) return;

        const loading = document.getElementById('timeSlotsLoading');
        loading.classList.add('active');

        const url = new URL('{{ route("api.available-hours") }}', window.location.origin);
        url.searchParams.append('lapangan_id', currentLapangan.id);
        url.searchParams.append('tanggal', selectedDate);

        fetch(url.toString())
            .then(r => r.json())
            .then(data => {
                availableHours = data.hours || [];
                renderTimeSlots();
                loading.classList.remove('active');
            })
            .catch(err => {
                console.error('Error loading available hours:', err);
                alert('Gagal memuat jam yang tersedia. Silakan coba lagi.');
                loading.classList.remove('active');
            });
    }

    function renderTimeSlots() {
        const container = document.getElementById('timeSlotsContainer');
        let html = '';

        availableHours.forEach(slot => {
            const isAvailable = slot.available;
            const isSelected = (slot.hour === selectedTimeStart || slot.hour === selectedTimeEnd);
            const classes = `time-slot ${isAvailable ? 'available' : 'unavailable'} 
                ${slot.hour === selectedTimeStart ? 'selected-start' : ''} 
                ${slot.hour === selectedTimeEnd ? 'selected-end' : ''}`;

            html += `<div class="${classes}" 
                ${isAvailable ? `onclick="selectTimeStart('${slot.hour}')"` : ''}>
                ${slot.hour}
            </div>`;
        });

        container.innerHTML = html;
    }

    function selectTimeStart(hour) {
        selectedTimeStart = hour;
        document.getElementById('jam_mulai').value = hour;
        renderTimeSlots();
        showTimeEndOptions();
        updateSummary();
    }

    function showTimeEndOptions() {
        if (!selectedTimeStart) return;

        const container = document.getElementById('timeSlotsContainer');
        const startIndex = availableHours.findIndex(h => h.hour === selectedTimeStart);
        
        let html = '';
        availableHours.forEach((slot, index) => {
            const isAfterStart = index > startIndex;
            const isAvailable = slot.available && isAfterStart;
            const isSelected = slot.hour === selectedTimeEnd;
            const classes = `time-slot ${isAvailable ? 'available' : 'unavailable'} 
                ${isSelected ? 'selected-end' : ''}`;

            html += `<div class="${classes}" 
                ${isAvailable ? `onclick="selectTimeEnd('${slot.hour}')"` : ''}>
                ${slot.hour}
            </div>`;
        });

        container.innerHTML = html;
        renderTimeInfo();
    }

    function selectTimeEnd(hour) {
        selectedTimeEnd = hour;
        document.getElementById('jam_selesai').value = hour;
        updateSummary();
        renderTimeInfo();
    }

    function renderTimeInfo() {
        const info = document.getElementById('timeRangeInfo');
        if (selectedTimeStart && selectedTimeEnd) {
            const startHour = parseInt(selectedTimeStart);
            const endHour = parseInt(selectedTimeEnd);
            const durasi = endHour - startHour;
            info.innerHTML = `<strong>Jam dipilih:</strong> ${selectedTimeStart} - ${selectedTimeEnd} (${durasi} jam)`;
        } else if (selectedTimeStart) {
            info.innerHTML = `<strong>Jam mulai:</strong> ${selectedTimeStart} <br><em style="color: #666; font-size: 0.9rem;">Pilih jam selesai di atas</em>`;
        } else {
            info.innerHTML = '';
        }
    }

    function updateSummary() {
        const lapanganSelect = document.getElementById('lapangan_id');
        const lapanganOption = lapanganSelect.options[lapanganSelect.selectedIndex];
        const lapanganNama = lapanganOption.dataset.nama || '-';
        const harga = parseFloat(lapanganOption.dataset.harga) || 0;

        document.getElementById('summaryLapangan').textContent = lapanganNama || '-';
        document.getElementById('summaryTanggal').textContent = selectedDate ? new Date(selectedDate).toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }) : '-';

        if (selectedTimeStart && selectedTimeEnd) {
            const startHour = parseInt(selectedTimeStart);
            const endHour = parseInt(selectedTimeEnd);
            const durasi = endHour - startHour;
            document.getElementById('summaryJam').textContent = `${selectedTimeStart} - ${selectedTimeEnd}`;
            document.getElementById('summaryDurasi').textContent = `${durasi} jam`;
            document.getElementById('summaryHarga').textContent = `Rp ${number_format(harga, 0, ',', '.')}`;
            document.getElementById('summaryTotal').textContent = `Rp ${number_format(harga * durasi, 0, ',', '.')}`;
            document.getElementById('submitBtn').disabled = false;
        } else {
            document.getElementById('summaryJam').textContent = '-';
            document.getElementById('summaryDurasi').textContent = '-';
            document.getElementById('summaryHarga').textContent = 'Rp 0';
            document.getElementById('summaryTotal').textContent = 'Rp 0';
            document.getElementById('submitBtn').disabled = true;
        }
    }

    function previousMonth() {
        currentDate = new Date(currentDate.getFullYear(), currentDate.getMonth() - 1);
        selectedDate = null;
        selectedTimeStart = null;
        selectedTimeEnd = null;
        document.getElementById('timeSlotsFullSection').style.display = 'none';
        renderCalendar();
        updateSummary();
    }

    function nextMonth() {
        currentDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1);
        selectedDate = null;
        selectedTimeStart = null;
        selectedTimeEnd = null;
        document.getElementById('timeSlotsFullSection').style.display = 'none';
        renderCalendar();
        updateSummary();
    }

    function resetForm() {
        document.getElementById('bookingForm').reset();
        currentLapangan = null;
        selectedDate = null;
        selectedTimeStart = null;
        selectedTimeEnd = null;
        currentDate = new Date();
        document.getElementById('timeSlotsFullSection').style.display = 'none';
        renderCalendar();
        updateSummary();
    }

    function number_format(number, decimals, dec_point, thousands_sep) {
        var n = number;
        var prec = decimals;
        var sep = (typeof thousands_sep == 'undefined') ? ',' : thousands_sep;
        var dec = (typeof dec_point == 'undefined') ? '.' : dec_point;
        var s = '';
        var toFixedFix = function (n, prec) {
            var k = Math.pow(10, prec);
            return (Math.round(n * k) / k).toString();
        };
        s = (prec ? toFixedFix(n, prec) : Math.round(n)).toString().split('.');
        if (s[0].length > 3) {
            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
        }
        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }
        return s.join(dec);
    }
</script>

@endsection
