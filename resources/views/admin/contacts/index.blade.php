@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pesan masuk</h1>
        <p class="page-subtitle">Daftar pertanyaan konsultasi dan permintaan penawaran dari formulir kontak.</p>
    </div>
    <div class="page-header-actions">
        <span class="period-meta">{{ $messages->count() }} pesan</span>
    </div>
</div>

<section class="panel panel-tight">
    @if($messages->isEmpty())
        <div class="empty-state">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            <p class="empty-state-title">Kotak masuk kosong</p>
            <p class="empty-state-desc">Pesan baru dari halaman kontak akan ditampilkan di sini.</p>
        </div>
    @else
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pengirim</th>
                        <th>Subjek</th>
                        <th>Isi pesan</th>
                        <th class="col-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                        <tr>
                            <td class="cell-date cell-top">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                            <td class="cell-top">
                                <span class="cell-primary">{{ $msg->name }}</span>
                                <a href="mailto:{{ $msg->email }}" class="cell-sub">{{ $msg->email }}</a>
                            </td>
                            <td class="cell-top cell-primary">{{ $msg->subject }}</td>
                            <td class="cell-top">
                                <details class="row-details">
                                    <summary>Baca pesan</summary>
                                    <div class="row-details-box">{{ $msg->message }}</div>
                                </details>
                            </td>
                            <td class="col-center cell-top">
                                <form action="{{ route('admin.contacts.delete', $msg->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
