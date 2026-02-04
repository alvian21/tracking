@extends('backend.main')
@section('title', 'Scan Surat Jalan')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Scan QR Surat Jalan</h1>
        </div>

        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Scanner</h4>
                        </div>
                        <div class="card-body">
                            <div id="reader" style="width: 100%"></div>
                            <div id="result" class="mt-3 text-center"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function onScanSuccess(decodedText, decodedResult) {
            // Stop scanning after success
            html5QrcodeScanner.clear();

            document.getElementById('result').innerHTML = `<div class="alert alert-success">Berhasil scan: ${decodedText}. Mencari lokasi...</div>`;

            // Get location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = position.coords.accuracy;

                    let isMocked = position.mocked || (position.coords && position.coords.isMocked);
                    if (accuracy < 1 && accuracy > 0) {
                        isMocked = true;
                    }

                    // Send to backend
                    $.ajax({
                        url: "{{ route('surat_jalan.update_tracking') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            code_value: decodedText,
                            lat: lat,
                            lng: lng,
                            accuracy: accuracy,
                            is_mocked: isMocked
                        },
                        success: function (response) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message + ' (SJ: ' + response.sj_number + ')',
                                icon: 'success'
                            }).then(() => {
                                window.location.reload();
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({
                                title: 'Error!',
                                text: xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan.',
                                icon: 'error'
                            }).then(() => {
                                window.location.reload();
                            });
                        }
                    });
                }, function (error) {
                    Swal.fire({
                        title: 'Error Lokasi!',
                        text: 'Gagal mendapatkan lokasi. Pastikan izin lokasi diberikan.',
                        icon: 'error'
                    }).then(() => {
                        window.location.reload();
                    });
                }, {
                    enableHighAccuracy: true
                });
            } else {
                Swal.fire('Error!', 'Browser tidak mendukung geolokasi.', 'error');
            }
        }

        function onScanFailure(error) {

        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: { width: 250, height: 250 } }, /* verbose= */ false);
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
@endpush