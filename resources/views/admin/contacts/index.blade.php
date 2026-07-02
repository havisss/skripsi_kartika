@extends('layouts.admin')

@section('title', 'Pesan Masuk (Kontak)')

@section('content')
<div class="card" style="border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 32px; background-color: var(--card-bg); box-shadow: var(--shadow-sm); animation: fadeIn 0.4s ease;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
        <div>
            <h2 style="font-family: var(--font-heading); color: var(--text-main); font-size: 1.6rem; font-weight: 800; letter-spacing: -0.5px;">Pesan Masuk Kontak Sales</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">Daftar pesan konsultasi dan penawaran dari pelanggan/instansi.</p>
        </div>
        <div style="background-color: rgba(91, 96, 229, 0.1); color: var(--primary-blue); font-weight: 700; font-size: 0.9rem; padding: 8px 16px; border-radius: var(--radius-sm); border: 1px solid rgba(91, 96, 229, 0.2);">
            Total: {{ $messages->count() }} Pesan
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check" style="font-size: 1.1rem;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($messages->isEmpty())
        <div style="text-align: center; padding: 64px 20px;">
            <div style="display:inline-flex; align-items:center; justify-content:center; width:80px; height:80px; background-color:var(--bg-primary); border-radius:50%; margin-bottom:24px; color:var(--text-muted);">
                <i class="fa-solid fa-envelope-open" style="font-size: 2.2rem;"></i>
            </div>
            <h3 style="font-weight: 700; color: var(--text-main); font-size: 1.3rem;">Belum Ada Pesan</h3>
            <p style="color: var(--text-muted); margin-top: 8px;">Kotak masuk Anda saat ini masih kosong.</p>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 160px;">Tanggal</th>
                        <th style="width: 220px;">Pengirim</th>
                        <th style="width: 240px;">Subjek</th>
                        <th>Isi Pesan</th>
                        <th style="width: 80px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                        <tr>
                            <td style="color: var(--text-muted); font-size: 0.85rem; vertical-align: top;">
                                {{ $msg->created_at->format('d M Y, H:i') }}
                            </td>
                            <td style="vertical-align: top;">
                                <strong style="color: var(--text-main); display: block; font-size: 0.9rem;">{{ $msg->name }}</strong>
                                <a href="mailto:{{ $msg->email }}" style="font-size: 0.8rem; color: var(--primary-blue); text-decoration: none;">{{ $msg->email }}</a>
                            </td>
                            <td style="font-weight: 600; color: var(--text-main); vertical-align: top; font-size: 0.88rem;">
                                {{ $msg->subject }}
                            </td>
                            <td style="vertical-align: top;">
                                <details style="cursor: pointer; font-size: 0.88rem; color: var(--text-main);">
                                    <summary style="color: var(--primary-blue); font-weight: 600; outline: none; margin-bottom: 6px; user-select: none;">Tampilkan Detail Pesan</summary>
                                    <div style="background-color: var(--bg-primary); padding: 16px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); white-space: pre-line; line-height: 1.6; color: #334155; margin-top: 8px; cursor: default;">
                                        {{ $msg->message }}
                                    </div>
                                </details>
                            </td>
                            <td style="text-align: center; vertical-align: top;">
                                <form action="{{ route('admin.contacts.delete', $msg->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; height: auto;">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
