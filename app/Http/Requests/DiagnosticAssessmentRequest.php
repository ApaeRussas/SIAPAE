<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiagnosticAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id'),
            ],

            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'series' => ['nullable', 'string', 'max:100'],
            'school' => ['nullable', 'string', 'max:255'],
            'cid' => ['nullable', 'string', 'max:100'],
            'date' => ['required', 'date_format:d/m/Y'],

            'language' => ['nullable', 'array'],
            'logical_mathematical' => ['nullable', 'array'],
            'functional_life' => ['nullable', 'array'],
            'body_experience' => ['nullable', 'array'],
            'nature_society' => ['nullable', 'array'],
            'educational_informatics' => ['nullable', 'array'],
            'cognitive' => ['nullable', 'array'],

            'cognitive.professional_analysis' => ['nullable', 'array'],
            'cognitive.professional_analysis.potentialities' => ['nullable', 'string'],
            'cognitive.professional_analysis.educational_needs' => ['nullable', 'array'],
            'cognitive.professional_analysis.educational_needs.*' => ['nullable', 'boolean'],
            'cognitive.professional_analysis.specific_needs' => ['nullable', 'array'],
            'cognitive.professional_analysis.specific_needs.*' => ['nullable', 'string', 'max:100'],
            'cognitive.professional_analysis.aspects' => ['nullable', 'array'],
            'cognitive.professional_analysis.aspects.*' => ['nullable', 'boolean'],
            'cognitive.professional_analysis.adjustment_types' => ['nullable', 'array'],
            'cognitive.professional_analysis.adjustment_types.*' => ['nullable', 'string', 'max:100'],
            'cognitive.professional_analysis.support_areas' => ['nullable', 'array'],
            'cognitive.professional_analysis.support_areas.*' => ['nullable', 'string', 'max:100'],
            'cognitive.professional_analysis.responsible_signature' => ['nullable', 'string', 'max:255'],
            'cognitive.professional_analysis.professional_signature' => ['nullable', 'string', 'max:255'],

            'cognitive.support_assessment' => ['nullable', 'array'],
            'cognitive.support_assessment.responsible_signature' => ['nullable', 'string', 'max:255'],
            'cognitive.support_assessment.professional_signature' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Selecione o aluno.',
            'student_id.exists' => 'O aluno selecionado não foi encontrado.',
            'age.integer' => 'A idade deve ser um número inteiro.',
            'age.min' => 'A idade não pode ser negativa.',
            'series.max' => 'A série não pode ter mais de 100 caracteres.',
            'school.max' => 'A escola não pode ter mais de 255 caracteres.',
            'cid.max' => 'O CID não pode ter mais de 100 caracteres.',
            'date.required' => 'Informe a data da sondagem.',
            'date.date_format' => 'A data deve estar no formato dd/mm/aaaa.',
            'language.array' => 'Os dados do eixo Linguagem são inválidos.',
            'logical_mathematical.array' => 'Os dados do eixo Lógico Matemático são inválidos.',
            'functional_life.array' => 'Os dados do eixo Vida Funcional são inválidos.',
            'body_experience.array' => 'Os dados do eixo Vivência Corporal são inválidos.',
            'nature_society.array' => 'Os dados do eixo Natureza e Sociedade são inválidos.',
            'educational_informatics.array' => 'Os dados do eixo Informática Pedagógica são inválidos.',
            'cognitive.array' => 'Os dados do eixo Cognitivo são inválidos.',
            'cognitive.professional_analysis.array' => 'Os dados da análise profissional são inválidos.',
            'cognitive.professional_analysis.potentialities.string' => 'As potencialidades devem ser informadas em texto.',
            'cognitive.professional_analysis.support_areas.array' => 'Selecione corretamente as áreas que necessitam de apoio.',
            'cognitive.professional_analysis.adjustment_types.array' => 'Selecione corretamente os tipos de adequação.',
        ];
    }
}