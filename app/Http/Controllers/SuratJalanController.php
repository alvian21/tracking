<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SuratJalan;
use App\Models\SuratJalanItem;
use App\Models\SuratJalanCode;
use App\Models\TrackingEvent;
use App\Models\PodReceipt;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SuratJalanController extends Controller
{
    public function index()
    {
        $suratJalans = SuratJalan::with('creator')->latest()->get();
        return view('backend.surat_jalan.index', compact('suratJalans'));
    }

    public function create()
    {
        Gate::authorize('surat-jalan.create');
        return view('backend.surat_jalan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'origin_address' => 'required',
            'destination_address' => 'required',
            'items' => 'required|array',
            'items.*.name' => 'required',
            'items.*.qty' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            $sj = SuratJalan::create([
                'origin_address' => $request->origin_address,
                'destination_address' => $request->destination_address,
                'created_by' => Auth::id(),
                'status' => 'DRAFT'
            ]);

            foreach ($request->items as $item) {
                SuratJalanItem::create([
                    'surat_jalan_id' => $sj->id,
                    'item_name' => $item['name'],
                    'qty' => $item['qty'],
                    'uom' => $item['uom'] ?? 'PCS',
                ]);
            }

            // Generate unique code value
            $codeValue = 'TRK-' . strtoupper(bin2hex(random_bytes(8)));

            SuratJalanCode::create([
                'surat_jalan_id' => $sj->id,
                'code_type' => 'QR',
                'code_value' => $codeValue,
                'generated_by' => Auth::id(),
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'CREATE',
                'surat_jalan_id' => $sj->id,
                'details' => json_encode(['origin' => $request->origin_address, 'destination' => $request->destination_address]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('surat_jalan.index')->with('success', 'Surat Jalan berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $sj = SuratJalan::with(['items', 'code', 'events.scanner', 'pod.uploader', 'auditLogs.user'])->findOrFail($id);

        $qrCode = QrCode::size(200)
            ->margin(2)
            ->backgroundColor(255, 255, 255)
            ->generate($sj->code->code_value);

        return view('backend.surat_jalan.show', compact('sj', 'qrCode'));
    }

    public function scan()
    {
        Gate::authorize('scan-tracking.scan');
        return view('backend.surat_jalan.scan');
    }

    public function updateTracking(Request $request)
    {
        $request->validate([
            'code_value' => 'required',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'accuracy' => 'nullable|numeric',
        ]);

        $code = SuratJalanCode::where('code_value', $request->code_value)->first();

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Kode tidak valid.'], 404);
        }

        $sj = $code->suratJalan;
        $ip = $request->ip();

        $ipLat = null;
        $ipLng = null;
        $city = null;
        $distance = null;
        $isSuspicious = false;
        $reason = null;

        try {

            $response = \Illuminate\Support\Facades\Http::get("http://ip-api.com/json/{$ip}")->json();
            if ($response && $response['status'] === 'success') {
                $ipLat = $response['lat'];
                $ipLng = $response['lon'];
                $city = $response['city'];


                $distance = $this->calculateDistance($request->lat, $request->lng, $ipLat, $ipLng);

                if ($distance > 50) {
                    $isSuspicious = true;
                    $reason = "Jarak lokasi GPS dengan IP terlalu jauh ({$distance} km).";
                }
            }
        } catch (\Exception $e) {

        }

        TrackingEvent::create([
            'surat_jalan_id' => $sj->id,
            'scanned_by' => Auth::id(),
            'event_time' => now(),
            'lat' => $request->lat,
            'lng' => $request->lng,
            'accuracy_m' => $request->accuracy,
            'ip_address' => $ip,
            'ip_lat' => $ipLat,
            'ip_lng' => $ipLng,
            'city' => $city,
            'distance_km' => $distance,
            'is_fake_gps_suspected' => $isSuspicious,
            'suspicion_reason' => $reason,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'SCAN',
            'surat_jalan_id' => $sj->id,
            'details' => json_encode(['lat' => $request->lat, 'lng' => $request->lng, 'is_suspicious' => $isSuspicious]),
            'ip_address' => $ip,
            'user_agent' => $request->userAgent(),
        ]);

        if ($sj->status === 'DRAFT') {
            $sj->update(['status' => 'IN_TRANSIT']);
        }

        return response()->json([
            'success' => true,
            'message' => $isSuspicious ? 'Lokasi diperbarui (Peringatan: Lokasi mencurigakan).' : 'Lokasi berhasil diperbarui.',
            'sj_number' => $sj->sj_number,
            'is_suspicious' => $isSuspicious
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }

    public function edit($id)
    {
        Gate::authorize('surat-jalan.update');
        $sj = SuratJalan::with('items')->findOrFail($id);

        if ($sj->status !== 'DRAFT') {
            return redirect()->route('surat_jalan.index')->with('error', 'Hanya Surat Jalan dengan status DRAFT yang dapat diubah.');
        }

        return view('backend.surat_jalan.edit', compact('sj'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'origin_address' => 'required',
            'destination_address' => 'required',
            'items' => 'required|array',
            'items.*.name' => 'required',
            'items.*.qty' => 'required|numeric',
        ]);

        $sj = SuratJalan::findOrFail($id);

        if ($sj->status !== 'DRAFT') {
            return redirect()->route('surat_jalan.index')->with('error', 'Hanya Surat Jalan dengan status DRAFT yang dapat diubah.');
        }

        try {
            DB::beginTransaction();

            $sj->update([
                'origin_address' => $request->origin_address,
                'destination_address' => $request->destination_address,
            ]);


            $sj->items()->delete();

            foreach ($request->items as $item) {
                SuratJalanItem::create([
                    'surat_jalan_id' => $sj->id,
                    'item_name' => $item['name'],
                    'qty' => $item['qty'],
                    'uom' => $item['uom'] ?? 'PCS',
                ]);
            }

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'UPDATE',
                'surat_jalan_id' => $sj->id,
                'details' => json_encode(['changes' => $sj->getChanges()]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('surat_jalan.index')->with('success', 'Surat Jalan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function uploadPod(Request $request, $id)
    {
        $request->validate([
            'receiver_name' => 'required',
            'photo' => 'required|image|max:2048',
        ]);

        $sj = SuratJalan::findOrFail($id);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('pod', 'public');

            PodReceipt::create([
                'surat_jalan_id' => $sj->id,
                'uploaded_by' => Auth::id(),
                'receiver_name' => $request->receiver_name,
                'received_at' => now(),
                'photo_url' => $path,
                'notes' => $request->notes,
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'UPLOAD_POD',
                'surat_jalan_id' => $sj->id,
                'details' => json_encode(['receiver' => $request->receiver_name]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $sj->update(['status' => 'DELIVERED']);

            return redirect()->back()->with('success', 'Bukti terima berhasil diunggah.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah foto.');
    }
}
