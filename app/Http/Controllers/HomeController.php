<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';

        // Grafik 1: Jumlah Karyawan per Posisi
        $positions = Position::withCount('employees')->get();
        $labels = $positions->pluck('name');
        $counts = $positions->pluck('employees_count');

        // Grafik 2: Jumlah Karyawan per Kelompok Umur
        $ageLabels = ['20–29', '30–39', '40–50'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', compact('pageTitle', 'labels', 'counts', 'ageLabels', 'ageCounts'));
    }
}
