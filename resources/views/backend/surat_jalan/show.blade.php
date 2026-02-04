@extends('backend.main')
@section('title', 'Detail Surat Jalan')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map {
            height: 400px;
            width: 100%;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
@endpush

@section('content')

    <section class="section">
        <div class="section-header">
            <div class="section-header-back">
                <a href="{{ route('surat_jalan.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
            </div>
            <h1>Detail Surat Jalan</h1>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Lokasi Pengiriman</h4>
                        </div>
                        <div class="card-body">
                            <div id="map"></div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Informasi Pengiriman</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>No. Surat Jalan:</h6>
                                    <p>{{ $sj->sj_number }}</p>
                                    <h6>Status:</h6>
                                    <p>
                                        @if ($sj->status == 'DRAFT')
                                            <span class="badge badge-secondary">DRAFT</span>
                                        @elseif($sj->status == 'IN_TRANSIT')
                                            <span class="badge badge-primary">DIKIRIM</span>
                                        @elseif($sj->status == 'DELIVERED')
                                            <span class="badge badge-success">DITERIMA</span>
                                        @else
                                            <span class="badge badge-danger">DIBATALKAN</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6 text-md-right">
                                    <h6>Dibuat Pada:</h6>
                                    <p>{{ $sj->created_at->format('d M Y H:i') }}</p>
                                    <h6>Dibuat Oleh:</h6>
                                    <p>{{ $sj->creator->name }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Alamat Asal:</h6>
                                    <p>{{ $sj->origin_address }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Alamat Tujuan:</h6>
                                    <p>{{ $sj->destination_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Barang</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Barang</th>
                                        <th>Qty</th>
                                        <th>Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sj->items as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->item_name }}</td>
                                            <td>{{ number_format($item->qty) }}</td>
                                            <td>{{ $item->uom }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Riwayat Tracking</h4>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                @forelse($sj->events as $event)
                                    <li class="media">
                                        <div class="media-body">
                                            <div class="float-right text-muted">{{ $event->event_time }}</div>
                                            <div class="media-title">
                                                Di-scan oleh {{ $event->scanner->name }}
                                                @if ($event->is_fake_gps_suspected)
                                                    <span class="badge badge-danger ml-2">Mencurigakan</span>
                                                @endif
                                            </div>
                                            <span class="text-small text-muted">
                                                Lokasi GPS: {{ $event->lat }}, {{ $event->lng }} (Akurasi:
                                                {{ $event->accuracy_m }}m)
                                                @if ($event->ip_address)
                                                    <br>Lokasi IP (Estimasi): {{ $event->city ?? 'N/A' }}
                                                    ({{ $event->distance_km ?? '?' }} km dari GPS)
                                                @endif
                                                @if ($event->suspicion_reason)
                                                    <br><strong class="text-danger">Alasan: {{ $event->suspicion_reason }}</strong>
                                                @endif
                                            </span>
                                        </div>
                                    </li>
                                    <hr>
                                @empty
                                    <p class="text-center text-muted">Belum ada riwayat tracking.</p>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Audit Trail (Log Aktivitas)</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Waktu</th>
                                            <th>User</th>
                                            <th>Aksi</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sj->auditLogs->sortByDesc('created_at') as $log)
                                            <tr>
                                                <td>{{ $log->created_at->format('d M Y H:i:s') }}</td>
                                                <td>{{ $log->user ? $log->user->name : 'System' }}</td>
                                                <td>
                                                    @if($log->action == 'CREATE')
                                                        <span class="badge badge-success">CREATED</span>
                                                    @elseif($log->action == 'UPDATE')
                                                        <span class="badge badge-warning">UPDATED</span>
                                                    @elseif($log->action == 'SCAN')
                                                        <span class="badge badge-info">SCANNED</span>
                                                    @elseif($log->action == 'UPLOAD_POD')
                                                        <span class="badge badge-primary">POD UPLOADED</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ $log->action }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small>IP: {{ $log->ip_address }}</small>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada log aktivitas.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>QR Tracking</h4>
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                {!! $qrCode !!}
                            </div>
                            <p class="text-muted small">Scan QR ini untuk mengupdate lokasi</p>
                            @can('scan-tracking.scan')
                                <hr>
                                <a href="{{ route('surat_jalan.scan') }}" class="btn btn-primary btn-block">
                                    <i class="fas fa-qrcode"></i> Scan QR
                                </a>
                            @endcan
                        </div>
                    </div>

                    @if ($sj->status != 'DELIVERED')
                        @can('scan-tracking.scan')
                            <div class="card">
                                <div class="card-header">
                                    <h4>Upload Bukti Terima</h4>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('surat_jalan.upload_pod', $sj->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label>Nama Penerima</label>
                                            <input type="text" name="receiver_name" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Foto Serah Terima</label>
                                            <input type="file" name="photo" class="form-control" required accept="image/*">
                                        </div>
                                        <div class="form-group">
                                            <label>Catatan (Opsional)</label>
                                            <textarea name="notes" class="form-control"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-block">Submit POD</button>
                                    </form>
                                </div>
                            </div>
                        @endcan
                    @else
                        <div class="card">
                            <div class="card-header">
                                <h4>Bukti Terima (POD)</h4>
                            </div>
                            <div class="card-body">
                                <h6>Penerima:</h6>
                                <p>{{ $sj->pod->receiver_name }}</p>
                                <h6>Diterima Pada:</h6>
                                <p>{{ $sj->pod->received_at }}</p>
                                <h6>Foto:</h6>
                                <img src="{{ asset('storage/' . $sj->pod->photo_url) }}" class="img-fluid rounded"
                                    alt="POD Photo">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const events = {!! $sj->events->toJson() !!};

            if (events && events.length > 0) {
                // Latest location
                const latest = events[0];
                const map = L.map('map').setView([parseFloat(latest.lat), parseFloat(latest.lng)], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                const markers = [];
                events.forEach((event, index) => {
                    const lat = parseFloat(event.lat);
                    const lng = parseFloat(event.lng);
                    const marker = L.marker([lat, lng]).addTo(map)
                        .bindPopup(`<strong>${event.scanner ? event.scanner.name : 'Unknown'}</strong><br>${event.event_time}`);

                    markers.push([lat, lng]);
                });

                if (markers.length > 1) {
                    const polyline = L.polyline(markers, { color: 'blue' }).addTo(map);
                    map.fitBounds(polyline.getBounds());
                }
            } else {
                // Default view (Indonesia)
                const map = L.map('map').setView([-2.5489, 118.0149], 5);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);
            }
        });
    </script>
@endpush