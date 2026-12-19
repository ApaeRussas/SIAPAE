<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Donation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total de estudantes
        $totalStudents = Schema::hasTable('students')
            ? Student::count()
            : 0;

        // Total de atendimentos
        $totalAttendances = Schema::hasTable('attendances')
            ? Attendance::count()
            : 0;

        // Total de fichas de anamnese
        $totalAnamneses = Schema::hasTable('anamneses')
            ? DB::table('anamneses')->count()
            : 0;

        // Total de doações
        $totalDonations = Schema::hasTable('donations')
            ? Donation::count()
            : 0;

        // Cinco atendimentos mais recentes
        $recentAttendances = Schema::hasTable('attendances')
            ? Attendance::with('student')
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return view('dashboard', compact(
            'totalStudents',
            'totalAttendances',
            'totalAnamneses',
            'totalDonations',
            'recentAttendances'
        ));
    }
}
