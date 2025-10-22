<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function sensor() {
        return view('sensor');
    }

    public function prosesData(Request $request) {
        $lokasisensor = $request ->input('lokasi sensor');
        $ketinggianair = $request ->('ketinggian air');
        $curahhujan = $request ->('curah hujan');
        $kelembabantanah = $request->('kelembaban tanah');

        return view('hasil', compact('lokasi sensor', 'ketinggian air', 'curah hujan', 'kelembaban tanah'));
    }
}
