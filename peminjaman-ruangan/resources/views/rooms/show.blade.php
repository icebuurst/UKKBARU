@extends('layouts.app')

@section('title', 'Detail Ruangan')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">{{ $room->nama_room }}</h2>
        <p class="text-muted mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $room->lokasi }}</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-info-circle me-2"></i>Detail Ruangan</span>
                    <a href="{{ route('rooms.edit', $room->id_room) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3 fw-semibold">Nama Ruangan:</div>
                        <div class="col-md-9">{{ $room->nama_room }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3 fw-semibold">Lokasi:</div>
                        <div class="col-md-9">{{ $room->lokasi }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3 fw-semibold">Kapasitas:</div>
                        <div class="col-md-9">
                            <span class="badge bg-info"><i class="bi bi-people me-1"></i>{{ $room->kapasitas }} orang</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3 fw-semibold">Deskripsi:</div>
                        <div class="col-md-9">{{ $room->deskripsi ?? '-' }}</div>
                    </div>
                    @if($room->foto)
                    <div class="row">
                        <div class="col-md-3 fw-semibold">Foto:</div>
                        <div class="col-md-9">
                            <a href="{{ asset('storage/' . $room->foto) }}" class="glightbox" data-gallery="room-gallery">
                                <img src="{{ asset('storage/' . $room->foto) }}" alt="{{ $room->nama_room }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 300px; cursor: pointer; transition: all 0.3s;"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            </a>
                            <small class="text-muted d-block mt-2"><i class="bi bi-zoom-in me-1"></i>Klik untuk memperbesar</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Bookings -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-check me-2"></i>Riwayat Peminjaman ({{ $room->bookings->count() }})
                </div>
                <div class="card-body p-0">
                    @if($room->bookings->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-x fs-3 mb-2 d-block"></i>
                        <p class="mb-0">Belum ada riwayat peminjaman</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Keperluan</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($room->bookings->take(10) as $booking)
                                <tr>
                                    <td>{{ $booking->user->name }}</td>
                                    <td>{{ $booking->keperluan }}</td>
                                    <td>{{ $booking->tanggal_mulai->format('d M Y') }}</td>
                                    <td>{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td>
                                    <td><span class="badge-status badge-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Jadwal Reguler -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar3 me-2"></i>Jadwal Reguler
                </div>
                <div class="card-body">
                    @if($room->jadwalReguler->isEmpty())
                    <p class="text-muted mb-0">Tidak ada jadwal reguler</p>
                    @else
                    @foreach($room->jadwalReguler as $jadwal)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="fw-semibold">{{ $jadwal->nama_kegiatan }}</div>
                        <small class="text-muted">
                            <i class="bi bi-calendar me-1"></i>{{ $jadwal->hari }}
                        </small><br>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                        </small><br>
                        <small class="text-muted">
                            <i class="bi bi-person me-1"></i>{{ $jadwal->penanggung_jawab }}
                        </small>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-body">
                    <a href="{{ route('rooms.index') }}" class="btn btn-secondary btn-custom w-100 mb-2">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                    <a href="{{ route('rooms.edit', $room->id_room) }}" class="btn btn-warning btn-custom w-100">
                        <i class="bi bi-pencil me-2"></i>Edit Ruangan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
