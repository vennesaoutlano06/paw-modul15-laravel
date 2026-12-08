<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        $positions = Position::withCount('employees')->get();

        $ageLabels = ['20–29 tahun', '30–39 tahun', '40–50 tahun'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => $ageLabels,
            'ageCounts' => $ageCounts,
        ]);
    }
}
