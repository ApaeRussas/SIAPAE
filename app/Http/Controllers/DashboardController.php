<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiagnosticAssessmentRequest;
use App\Models\DiagnosticAssessment;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DiagnosticAssessmentController extends Controller
{
    public function index(Request $request)
    {
        session([
            'previous_url' => $request->fullUrl(),
            'previous_url_secondary' => $request->fullUrl(),
        ]);

        $context = 'diagnostic-assessment';
        $date_range = $request->input('date_range');

        $query = DiagnosticAssessment::with('student');

        if ($date_range) {
            $dates = explode(' à ', $date_range);

            if (count($dates) === 2) {
                try {
                    $startDate = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->format('Y-m-d');
                    $endDate = Carbon::createFromFormat('d/m/Y', trim($dates[1]))->format('Y-m-d');

                    $query->whereDate('date', '>=', $startDate)
                        ->whereDate('date', '<=', $endDate);
                } catch (\Exception $e) {
                    $date_range = null;
                }
            }
        }

        $assessments = $query
            ->orderByDesc('date')
            ->paginate(15)
            ->appends($request->query());

        return view('diagnostic-assessments.index', compact(
            'assessments',
            'date_range',
            'context'
        ));
    }

    public function create(Request $request)
    {
        $student_id = $request->query('student_id');
        $date = $request->query('date', '');

        if ($date) {
            try {
                if (strlen($date) === 5) {
                    $date .= '/' . Carbon::now()->format('Y');
                }

                Carbon::createFromFormat('d/m/Y', $date);
            } catch (\Exception $e) {
                $date = '';
            }
        }

        $students = Student::where('state_student', 'alive')
            ->orderBy('name')
            ->get();

        $context = 'diagnostic-assessment';

        return view('diagnostic-assessments.create', compact(
            'student_id',
            'date',
            'students',
            'context'
        ));
    }

    public function store(DiagnosticAssessmentRequest $request)
    {
        $data = $this->prepareAssessmentData($request->validated());

        $assessment = DiagnosticAssessment::create($data);

        if (!$assessment) {
            return redirect()
                ->route('diagnostic-assessments.create')
                ->withInput()
                ->with('error', 'Falha ao adicionar a sondagem diagnóstica.');
        }

        return redirect()
            ->route('diagnostic-assessments.index')
            ->with('success', 'Sondagem diagnóstica adicionada com sucesso!');
    }

    public function show($id, Request $request)
    {
        session(['previous_url_secondary' => $request->fullUrl()]);

        $assessment = DiagnosticAssessment::with('student')->findOrFail($id);
        $context = 'diagnostic-assessment';

        return view('diagnostic-assessments.show', compact(
            'assessment',
            'context'
        ));
    }

    public function edit($id)
    {
        $assessment = DiagnosticAssessment::with('student')->findOrFail($id);

        $date = $assessment->date
            ? $assessment->date->format('d/m/Y')
            : '';

        $students = Student::where('state_student', 'alive')
            ->orWhere('id', $assessment->student_id)
            ->orderBy('name')
            ->get();

        $context = 'diagnostic-assessment';

        return view('diagnostic-assessments.edit', compact(
            'assessment',
            'students',
            'context',
            'date'
        ));
    }

    public function update(DiagnosticAssessmentRequest $request, $id)
    {
        $assessment = DiagnosticAssessment::findOrFail($id);

        $data = $this->prepareAssessmentData($request->validated());

        $updated = $assessment->update($data);

        if (!$updated) {
            return redirect()
                ->route('diagnostic-assessments.edit', $id)
                ->withInput()
                ->with('error', 'Falha ao atualizar a sondagem diagnóstica.');
        }

        return redirect()
            ->route('diagnostic-assessments.show', $id)
            ->with('success', 'Sondagem diagnóstica atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $assessment = DiagnosticAssessment::findOrFail($id);
        $assessment->delete();

        return redirect()
            ->route('diagnostic-assessments.index')
            ->with('success', 'Sondagem diagnóstica excluída com sucesso!');
    }

    private function prepareAssessmentData(array $data): array
    {
        $data['date'] = Carbon::createFromFormat(
            'd/m/Y',
            $data['date']
        )->format('Y-m-d');

        $axes = [
            'language',
            'logical_mathematical',
            'functional_life',
            'body_experience',
            'nature_society',
            'educational_informatics',
            'cognitive',
        ];

        foreach ($axes as $axis) {
            $data[$axis] = $data[$axis] ?? [];
        }

        $data['cognitive']['professional_analysis'] =
            $data['cognitive']['professional_analysis'] ?? [];

        $data['cognitive']['support_assessment'] =
            $data['cognitive']['support_assessment'] ?? [];

        $professional = &$data['cognitive']['professional_analysis'];

        $professional['potentialities'] =
            $professional['potentialities'] ?? '';

        $professional['educational_needs'] =
            $professional['educational_needs'] ?? [];

        $professional['specific_needs'] =
            $professional['specific_needs'] ?? [];

        $professional['aspects'] =
            $professional['aspects'] ?? [];

        $professional['adjustment_types'] =
            $professional['adjustment_types'] ?? [];

        $professional['support_areas'] =
            $professional['support_areas'] ?? [];

        $professional['responsible_signature'] =
            $professional['responsible_signature'] ?? '';

        $professional['professional_signature'] =
            $professional['professional_signature'] ?? '';

        $supportAssessment = &$data['cognitive']['support_assessment'];

        $supportAssessment['responsible_signature'] =
            $supportAssessment['responsible_signature'] ?? '';

        $supportAssessment['professional_signature'] =
            $supportAssessment['professional_signature'] ?? '';

        return $data;
    }
}