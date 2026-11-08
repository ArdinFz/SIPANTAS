<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Score;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Mengarahkan previewPdf ke fungsi cetak PDF
    public function previewPdf(Request $request)
    {
        $classroomId = $request->input('classroom_id');
        $mapel = $request->input('mapel', 'Matematika');

        $classroom = Classroom::findOrFail($classroomId);
        $students = Student::where('classroom_id', $classroomId)->get();
        $scores = Score::whereIn('student_id', $students->pluck('id'))
            ->where('mapel', $mapel)
            ->get()
            ->keyBy('student_id');

        $pdf = Pdf::loadView('frontend.scores.pdf', compact('classroom', 'mapel', 'students', 'scores'));
        return $pdf->download('Rekap_Nilai_' . $classroom->nama_kelas . '_' . $mapel . '.pdf');
    }
}