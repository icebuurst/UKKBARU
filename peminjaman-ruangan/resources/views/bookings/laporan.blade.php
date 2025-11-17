@extends('layouts.app')

@section('title', 'Laporan Peminjaman Ruangan')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Laporan Peminjaman Ruangan</h2>
        <p class="text-muted mb-0">Filter dan export data peminjaman ruangan</p>
    </div>
    
    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-funnel me-2"></i>Filter Laporan
        </div>
        <div class="card-body">
            <form action="{{ route('bookings.laporan') }}" method="GET" id="filterForm">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="{{ $startDate }}" required>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label for="end_date" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="{{ $endDate }}" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary-custom btn-custom me-2">
                            <i class="bi bi-search me-2"></i>Tampilkan
                        </button>
                        <button type="button" class="btn btn-secondary btn-custom" onclick="resetFilter()">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-white-50">Total Peminjaman</h6>
                    <h2 class="mb-0">{{ $bookings->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-white-50">Disetujui</h6>
                    <h2 class="mb-0">{{ $bookings->where('status', 'approved')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-white-50">Pending</h6>
                    <h2 class="mb-0">{{ $bookings->where('status', 'pending')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-white-50">Ditolak</h6>
                    <h2 class="mb-0">{{ $bookings->where('status', 'rejected')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Button -->
    @if($bookings->count() > 0)
    <div class="mb-3">
        <form action="{{ route('bookings.export') }}" method="GET" class="d-inline">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
            <button type="submit" class="btn btn-success btn-custom">
                <i class="bi bi-file-earmark-excel me-2"></i>Export ke Excel
            </button>
        </form>
        <span class="text-muted ms-2">
            <i class="bi bi-info-circle me-1"></i>
            Total {{ $bookings->count() }} data akan di-export
        </span>
    </div>
    @endif

    <!-- Data Table -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-table me-2"></i>Preview Data Peminjaman
            <span class="badge bg-secondary ms-2">{{ $bookings->count() }} data</span>
        </div>
        <div class="card-body">
            @if($bookings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Tanggal Booking</th>
                            <th>Peminjam</th>
                            <th>Ruangan</th>
                            <th>Keperluan</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Jam</th>
                            <th>Peserta</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $index => $booking)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $booking->created_at ? $booking->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>
                                <div class="fw-bold">{{ $booking->user->nama }}</div>
                                <small class="text-muted">{{ $booking->user->email }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $booking->room->nama_room }}</div>
                                <small class="text-muted">{{ $booking->room->lokasi }}</small>
                            </td>
                            <td>{{ Str::limit($booking->keperluan, 40) }}</td>
                            <td>{{ $booking->tanggal_mulai->format('d/m/Y') }}</td>
                            <td>{{ $booking->tanggal_selesai->format('d/m/Y') }}</td>
                            <td>
                                <small>{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</small>
                            </td>
                            <td class="text-center">{{ $booking->jumlah_peserta ?? '-' }}</td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($booking->status == 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($booking->status == 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Tidak ada data peminjaman pada periode ini</p>
                <p class="text-muted small">Silakan ubah filter tanggal untuk melihat data lain</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function resetFilter() {
    // Set to current month
    const now = new Date();
    const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
    const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
    
    document.getElementById('start_date').value = firstDay.toISOString().split('T')[0];
    document.getElementById('end_date').value = lastDay.toISOString().split('T')[0];
    
    document.getElementById('filterForm').submit();
}

// Validate end_date >= start_date
document.getElementById('start_date').addEventListener('change', function() {
    const startDate = this.value;
    document.getElementById('end_date').min = startDate;
});

document.getElementById('end_date').addEventListener('change', function() {
    const endDate = this.value;
    const startDate = document.getElementById('start_date').value;
    
    if (endDate < startDate) {
        alert('Tanggal selesai tidak boleh lebih kecil dari tanggal mulai');
        this.value = startDate;
    }
});
</script>
@endsection
