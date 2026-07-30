<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PredictionController extends Controller
{
    public function index()
    {
        return view('predict');
    }

    public function predictPrice(Request $request)
    {
        // 1. Validasi input dari user
        $validated = $request->validate([
            'Weapon' => 'required|string',
            'Name_Skins' => 'required|string',
            'Rarity' => 'required|string',
            'Min_Wear' => 'required|numeric',
            'Max_Wear' => 'required|numeric',
            'Case' => 'required|string',
            'Condition' => 'required|string',
            'Is_StatTrak' => 'required|boolean',
        ]);

        // 2. Kirim request ke Python Flask API
        try {
            $response = Http::post('http://127.0.0.1:5000/api/predict', [
                'Weapon' => $validated['Weapon'],
                'Name_Skins' => $validated['Name_Skins'],
                'Rarity' => $validated['Rarity'],
                'Min Wear' => (float) $validated['Min_Wear'], // Spasi menyesuaikan dataframe Python
                'Max Wear' => (float) $validated['Max_Wear'],
                'Case' => $validated['Case'],
                'Condition' => $validated['Condition'],
                'Is_StatTrak' => (int) $validated['Is_StatTrak'],
            ]);

            if ($response->successful() && $response['status'] === 'success') {
                $price = $response['predicted_price'];
                return back()->with('success', 'Estimasi Harga Skin: $' . number_format($price, 2));
            } else {
                return back()->with('error', 'Terjadi kesalahan pada model prediksi.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal terhubung ke server Machine Learning (Python API tidak aktif).');
        }
    }
}