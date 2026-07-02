@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $order->order_number)

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;" class="reveal">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.orders') }}" class="btn btn-ghost" style="padding-left: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Kelola Pengajuan
            </a>
        @elseif(auth()->user()->isPimpinan())
            <a href="{{ route('pimpinan.dashboard') }}" class="btn btn-ghost" style="padding-left: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('customer.orders') }}" class="btn btn-ghost" style="padding-left: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Riwayat Pengajuan
            </a>
        @endif

        <span style="font-weight: 600; color: var(--text-muted); font-size: 0.9rem;">
            Tanggal Pengajuan: {{ $order->created_at->format('d M Y H:i') }}
        </span>
    </div>

    <div class="card reveal" style="padding: 40px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: 32px;">
        <!-- Order Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border); padding-bottom: 24px; margin-bottom: 32px; flex-wrap: wrap; gap: 16px;">
            <div>
                <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Nomor Referensi (Invoice)</span>
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--primary); font-family: monospace;">{{ $order->order_number }}</h2>
            </div>
            
            <div style="text-align: right;">
                <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Status Pengajuan</span>
                <span class="status-badge status-{{ $order->status }}" style="font-size: 1rem; padding: 6px 16px;">
                    @if($order->status == 'pending')
                        Menunggu Review
                    @elseif($order->status == 'paid')
                        Disetujui / Lunas
                    @elseif($order->status == 'shipping')
                        Tahap Instalasi
                    @elseif($order->status == 'completed')
                        Selesai
                    @elseif($order->status == 'cancelled')
                        Dibatalkan
                    @endif
                </span>
            </div>
        </div>

        <!-- Customer & Shipping Info -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
            <div>
                <h4 style="font-weight: 700; margin-bottom: 16px; color: var(--primary); font-size: 1.1rem; border-left: 4px solid var(--secondary); padding-left: 12px;">Informasi Instansi</h4>
                <div style="padding-left: 16px;">
                    <p style="font-size: 0.95rem; margin-bottom: 12px;"><strong style="color: var(--text-primary); display:inline-block; width: 120px;">Pemohon:</strong> <span style="color: var(--text-secondary);">{{ $order->user->name }}</span></p>
                    <p style="font-size: 0.95rem; margin-bottom: 12px;"><strong style="color: var(--text-primary); display:inline-block; width: 120px;">Email:</strong> <span style="color: var(--text-secondary);">{{ $order->user->email }}</span></p>
                    <p style="font-size: 0.95rem; margin-bottom: 12px;"><strong style="color: var(--text-primary); display:inline-block; width: 120px;">Kontak:</strong> <span style="color: var(--text-secondary);">{{ $order->user->phone }}</span></p>
                </div>
            </div>

            <div>
                <h4 style="font-weight: 700; margin-bottom: 16px; color: var(--primary); font-size: 1.1rem; border-left: 4px solid var(--secondary); padding-left: 12px;">Alamat Instalasi</h4>
                <div style="padding-left: 16px;">
                    <p style="font-size: 0.95rem; margin-bottom: 12px; line-height: 1.5; display: flex;"><strong style="color: var(--text-primary); display:inline-block; width: 120px; flex-shrink: 0;">Alamat Lengkap:</strong> <span style="color: var(--text-secondary);">{{ $order->shipping_address }}</span></p>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <h4 style="font-weight: 700; margin-bottom: 20px; color: var(--primary); font-size: 1.1rem; border-left: 4px solid var(--secondary); padding-left: 12px;">Rincian Pengadaan</h4>
        <div class="table-container" style="margin-bottom: 32px;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Deskripsi Solusi/Perangkat</th>
                        <th style="width: 100px; text-align: center;">Tipe</th>
                        <th style="width: 150px; text-align: right;">Harga Satuan</th>
                        <th style="width: 100px; text-align: center;">Kuantitas</th>
                        <th style="width: 150px; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $productTotal = 0; @endphp
                    @foreach($order->items as $item)
                        @php
                            $subtotal = $item->price * $item->quantity;
                            $productTotal += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                <strong style="color: var(--text-primary); font-size: 0.95rem;">{{ $item->product->name }}</strong>
                            </td>
                            <td style="text-align: center;">
                                <span style="background-color: var(--bg-surface-alt); padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase;">
                                    {{ $item->product->type }}
                                </span>
                            </td>
                            <td style="text-align: right; color: var(--text-secondary);">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center; color: var(--text-secondary);">
                                {{ $item->quantity }}
                            </td>
                            <td style="text-align: right; font-weight: 700; color: var(--text-primary);">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                    <!-- Total -->
                    <tr>
                        <td colspan="3" style="border: none;"></td>
                        <td style="text-align: right; font-weight: 800; font-size: 1.1rem; color: var(--primary);">Total Nilai Pengajuan</td>
                        <td style="text-align: right; font-weight: 800; font-size: 1.1rem; color: var(--secondary);">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Payment Info -->
        @if($order->status == 'paid' || $order->status == 'shipping' || $order->status == 'completed')
            <div class="alert alert-success" style="align-items: center; display: flex; gap: 12px; margin-top: 24px; padding: 16px; background-color: var(--success-bg); border: 1px solid #A7F3D0; border-radius: var(--radius-md); color: var(--success);">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <div style="flex-grow: 1;">
                    <strong>Pembayaran Terkonfirmasi:</strong> Transaksi lunas via <em>{{ strtoupper($order->payment_method ?? 'Transfer Bank Manual') }}</em>.
                </div>
            </div>
            
            @if($order->payment_proof)
                <div style="margin-top: 24px; border-top: 1px solid var(--border); padding-top: 20px;">
                    <h5 style="font-weight: 700; margin-bottom: 12px; color: var(--text-primary);">Bukti Transfer Terverifikasi:</h5>
                    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" style="display: inline-block;">
                        <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" style="max-width: 250px; border-radius: 8px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); display: block; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                    </a>
                </div>
            @endif
        @endif
    </div>

    <!-- Manual Bank Transfer Payment Method -->
    @if($order->status == 'pending')
        @if(auth()->user()->isCustomer())
            <div class="card reveal" style="padding: 32px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-top: 32px;">
                <h3 style="font-family: var(--font-heading); font-size: 1.35rem; margin-bottom: 20px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--secondary);"><rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    Instruksi Pembayaran (Transfer Bank Manual)
                </h3>
                <p style="color: var(--text-secondary); font-size: 0.92rem; margin-bottom: 24px; line-height: 1.5;">
                    Silakan lakukan transfer total pembayaran sebesar <strong style="color: var(--secondary); font-size: 1.05rem;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong> ke salah satu rekening bank CV Budi Luhur Abadi di bawah ini:
                </p>

                <!-- Bank Accounts Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 32px;">
                    <!-- BCA -->
                    <div style="padding: 20px; border: 1px solid var(--border); border-radius: var(--radius-md); background-color: var(--bg-surface-alt); position: relative;">
                        <span style="font-size: 0.72rem; font-weight: 700; color: #1e3a8a; background-color: #dbeafe; padding: 4px 10px; border-radius: 12px; position: absolute; top: 16px; right: 16px;">BCA</span>
                        <h4 style="font-weight: 700; margin-bottom: 8px; color: var(--primary);">Bank Central Asia</h4>
                        <p style="font-family: monospace; font-size: 1.15rem; font-weight: 700; color: var(--text-primary); margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                            018-999-1234
                            <button onclick="copyToClipboard('018-999-1234', this)" style="background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 0.9rem;" title="Salin Rekening"><i class="fa-regular fa-copy"></i></button>
                        </p>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">Atas Nama: <strong>CV Budi Luhur Abadi</strong></p>
                    </div>

                    <!-- Mandiri -->
                    <div style="padding: 20px; border: 1px solid var(--border); border-radius: var(--radius-md); background-color: var(--bg-surface-alt); position: relative;">
                        <span style="font-size: 0.72rem; font-weight: 700; color: #b45309; background-color: #fef3c7; padding: 4px 10px; border-radius: 12px; position: absolute; top: 16px; right: 16px;">MANDIRI</span>
                        <h4 style="font-weight: 700; margin-bottom: 8px; color: var(--primary);">Bank Mandiri</h4>
                        <p style="font-family: monospace; font-size: 1.15rem; font-weight: 700; color: var(--text-primary); margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                            140-00-1887625-1
                            <button onclick="copyToClipboard('140-00-1887625-1', this)" style="background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 0.9rem;" title="Salin Rekening"><i class="fa-regular fa-copy"></i></button>
                        </p>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">Atas Nama: <strong>CV Budi Luhur Abadi</strong></p>
                    </div>
                </div>

                <!-- Proof of Payment Upload Form -->
                <div style="border-top: 1px solid var(--border); padding-top: 28px;">
                    @if($order->payment_proof)
                        <div class="alert alert-info" style="align-items: center; display: flex; gap: 12px; margin-bottom: 24px; padding: 16px; background-color: #EFF6FF; border: 1px solid #BFDBFE; border-radius: var(--radius-md); color: #1E40AF;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                            <div style="flex-grow: 1;">
                                <strong>Bukti Transfer Terkirim:</strong> Bukti transfer Anda sudah berhasil diunggah dan saat ini sedang <strong>dalam proses verifikasi oleh Admin</strong>. Anda dapat mengunggah bukti baru di bawah jika ingin memperbaruinya.
                            </div>
                        </div>

                        <div style="margin-bottom: 28px;">
                            <span style="font-size: 0.85rem; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 8px; text-transform: uppercase;">Bukti Transfer yang Diunggah:</span>
                            <div style="display: inline-block; position: relative;">
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" style="max-height: 250px; border-radius: var(--radius-md); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                                </a>
                            </div>
                        </div>
                    @endif

                    <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--primary); font-size: 1.05rem;">
                        {{ $order->payment_proof ? 'Unggah Ulang Bukti Transfer' : 'Unggah Bukti Transfer' }}
                    </h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 16px;">Format yang didukung: JPEG, JPG, PNG, WEBP (Maksimal 2MB).</p>

                    <form action="{{ route('orders.upload_proof', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div style="display: flex; flex-direction: column; gap: 12px; max-width: 480px;">
                            <input type="file" name="payment_proof" accept="image/*" class="input" style="padding: 10px; border: 1px dashed var(--border); border-radius: var(--radius-sm); font-size: 0.9rem;" required>
                            
                            <button type="submit" class="btn btn-primary" style="align-self: flex-start; padding: 12px 24px; font-weight: 700;">
                                {{ $order->payment_proof ? 'Perbarui Bukti Transfer' : 'Kirim Bukti Pembayaran' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <script>
                function copyToClipboard(text, btn) {
                    navigator.clipboard.writeText(text).then(() => {
                        const icon = btn.innerHTML;
                        btn.innerHTML = '<i class="fa-solid fa-check" style="color: var(--success);"></i>';
                        setTimeout(() => {
                            btn.innerHTML = icon;
                        }, 2000);
                    });
                }
            </script>
        @endif

        <!-- Admin / Pimpinan Direct Approval Section -->
        @if(auth()->user()->isAdmin() || auth()->user()->isPimpinan())
            <div class="card reveal" style="padding: 32px; background-color: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-top: 32px;">
                <h3 style="font-family: var(--font-heading); font-size: 1.35rem; margin-bottom: 20px; font-weight: 700; color: var(--primary);">
                    Verifikasi Pembayaran & Review Pengajuan
                </h3>
                
                @if($order->payment_proof)
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px; align-items: start;">
                        <div>
                            <span style="font-size: 0.85rem; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 10px; text-transform: uppercase;">Bukti Transfer yang Dikirim User:</span>
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" style="display: block; text-align: center; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 12px; background: var(--bg-surface-alt);">
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" style="max-width: 100%; max-height: 400px; border-radius: var(--radius-sm); margin: 0 auto; display: block; object-fit: contain;">
                                <span style="font-size: 0.8rem; color: var(--primary-blue); font-weight: 700; margin-top: 8px; display: block;">Klik untuk Memperbesar Gambar <i class="fa-solid fa-up-right-from-square"></i></span>
                            </a>
                        </div>
                        
                        <div style="padding-top: 10px;">
                            <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--primary);">Validasi Transaksi</h4>
                            <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.5; margin-bottom: 24px;">
                                Silakan periksa kebenaran bukti transfer di samping dengan dana masuk pada rekening bank. Jika dana sudah masuk dan sesuai, Anda dapat menyetujui transaksi ini.
                            </p>
                            
                            @if(auth()->user()->isAdmin())
                                <div style="display: flex; flex-direction: column; gap: 12px;">
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="paid">
                                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px 24px; font-weight: 700; background-color: var(--success); border-color: var(--success); color: white; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                            <i class="fa-solid fa-circle-check"></i> Setujui & Konfirmasi Lunas
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-outline" style="width: 100%; padding: 14px 24px; font-weight: 700; color: #ef4444; border-color: #ef4444;" onclick="return confirm('Apakah Anda yakin ingin membatalkan dan menolak pengajuan ini?')">
                                            <i class="fa-solid fa-ban"></i> Tolak & Batalkan Pesanan
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div style="padding: 16px; background-color: var(--bg-surface-alt); border-radius: var(--radius-md); border: 1px solid var(--border); font-size: 0.88rem; color: var(--text-secondary);">
                                    <i class="fa-solid fa-info-circle" style="color: var(--primary-blue); margin-right: 4px;"></i> 
                                    Sebagai <strong>Pimpinan</strong>, Anda hanya dapat memantau dokumen bukti pembayaran. Persetujuan dan pembaruan status pengajuan dilakukan oleh <strong>Admin</strong>.
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div style="padding: 24px; text-align: center; border: 1px dashed var(--border); border-radius: var(--radius-md); color: var(--text-muted);">
                        <i class="fa-solid fa-circle-info" style="font-size: 2rem; margin-bottom: 12px; color: var(--border);"></i>
                        <p style="margin: 0; font-size: 0.95rem;">Pelanggan belum mengunggah bukti pembayaran untuk pengajuan ini.</p>
                        @if(auth()->user()->isAdmin())
                            <p style="font-size: 0.85rem; margin-top: 8px; color: var(--text-secondary);">
                                Anda dapat memperbarui status pesanan secara manual melalui halaman <a href="{{ route('admin.orders') }}" style="color: var(--primary-blue); font-weight: 700;">Kelola Pesanan</a>.
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    @endif
</div>
@endsection
