<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use chillerlan\QRCode\QRCode;


class PemesananSayaController extends Controller
{
    public function index(Request $request)
    {
        $items = Pemesanan::with('jalur')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('pemesanan.index', compact('items'));
    }

    public function show(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== $request->user()->id) abort(403);

        $pemesanan->load(['jalur','pendakis']);

        // Generate QR Code for the current page URL, using local IP for mobile access
        $host = $this->getLocalIP();
        $url = 'http://' . $host . ':8000' . route('pemesanan.show', $pemesanan->id, false);
        $qrCode = (new QRCode)->render($url);

        return view('pemesanan.show', compact('pemesanan', 'qrCode'));
    }

    private function getLocalIP()
    {
        exec('ipconfig', $output);
        foreach ($output as $line) {
            if (preg_match('/IPv4 Address.*: ([\d\.]+)/', $line, $matches)) {
                $ip = $matches[1];
                if ($ip !== '127.0.0.1') {
                    return $ip;
                }
            }
        }
        return '127.0.0.1';
    }
}