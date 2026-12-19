<x-app-layout :context="$context">

    @php
        $headerFiles = glob(public_path('img/apae-cabecalh*')) ?: [];
        $footerFiles = glob(public_path('img/apae-rodape*')) ?: [];

        $headerImage = !empty($headerFiles)
            ? asset('img/' . basename($headerFiles[0]))
            : null;

        $footerImage = !empty($footerFiles)
            ? asset('img/' . basename($footerFiles[0]))
            : null;

        $language = $assessment->language ?? [];
        $math = $assessment->logical_mathematical ?? [];
        $functional = $assessment->functional_life ?? [];
        $body = $assessment->body_experience ?? [];
        $nature = $assessment->nature_society ?? [];
        $informatics = $assessment->educational_informatics ?? [];
        $cognitive = $assessment->cognitive ?? [];

        $itemMarcado = function ($array, $key) {
            return is_array($array) && !empty($array[$key]);
        };

        $valor = function ($array, $key, $fallback = 'Não informado') {
            return is_array($array) && isset($array[$key]) && $array[$key] !== ''
                ? $array[$key]
                : $fallback;
        };

        $languageLabels = [
            'represents_letters' => 'Representa as letras',
            'recognizes_letters' => 'Reconhece as letras',
            'syllable' => 'Reconhece/trabalha sílaba',
            'simple_word' => 'Reconhece palavra simples',
            'complex_word' => 'Reconhece palavra complexa',
            'short_sentence' => 'Reconhece frase curta',
            'long_sentence' => 'Reconhece frase longa',
            'understands_verbal_instructions' => 'Compreende instruções verbais',
            'holds_pencil_correctly' => 'Segura corretamente o lápis',
            'interest_in_writing' => 'Demonstra interesse pela escrita',
            'other_languages' => 'Outras línguas',
        ];

        $writingLevels = [
            'pre_syllabic' => 'Pré-silábico',
            'syllabic' => 'Silábico',
            'syllabic_alphabetic' => 'Silábico-alfabético',
            'alphabetic' => 'Alfabético',
        ];

        $mathLabels = [
            'identifies_numbers_contexts' => 'Identifica números em diferentes contextos',
            'identifies_number_position' => 'Identifica posição do número',
            'associates_number_name_symbol' => 'Associa denominação e representação simbólica',
            'relates_numbers_quantities' => 'Relaciona números às quantidades correspondentes',
            'quantifies' => 'Consegue quantificar',
            'understands_tens_units' => 'Compreende dezena e unidade',
            'knows_money' => 'Conhece dinheiro',
            'differentiates_money_values' => 'Consegue diferenciar valores',
            'solves_word_problems' => 'Consegue resolver situações-problemas',
        ];

        $functionalLabels = [
            'hygiene_objects' => 'Sabe identificar objetos de higiene',
            'clothing_types' => 'Identifica os tipos de vestuários',
            'tie_knot' => 'Sabe dar laço',
            'zipper_close' => 'Sabe fechar zíper',
            'zipper_open' => 'Sabe abrir zíper',
            'knot' => 'Sabe dar nó',
            'buckle_close' => 'Sabe fechar fivela',
            'buckle_open' => 'Sabe abrir fivela',
            'shoes' => 'Sabe se calçar',
        ];

        $bodyLabels = [
            'body_parts' => 'Identifica as partes do corpo',
            'right_left' => 'Diferencia lado direito e lado esquerdo',
        ];

        $natureLabels = [
            'environment_care' => 'Tem cuidado com o meio ambiente',
            'organizes_mess' => 'Ajuda a organizar o que bagunçou',
            'personal_objects_care' => 'Tem cuidado com seus objetos pessoais',
        ];

        $informaticsLabels = [
            'computer' => 'Conhece e sabe manusear o computador',
            'mouse' => 'Sabe o que é mouse',
            'screen' => 'Sabe o que é tela',
            'keyboard' => 'Sabe o que é teclado',
        ];

        $cognitiveLabels = [
            'story_sequence' => 'Sabe colocar a história na sequência correta',
            'pairs_image_shadow' => 'Sabe parear imagem à sombra',
            'sustained_attention' => 'Possui atenção sustentada',
            'story_beginning_middle_end' => 'Sabe diferenciar início, meio e fim de uma história',
            'repeat_five_words' => 'Consegue repetir uma frase de cinco palavras',
            'repeat_three_words' => 'Consegue repetir uma frase de três palavras',
        ];

        $drawingPhases = [
            'garatuja' => 'Garatuja',
            'pre_schematic' => 'Pré-esquemático',
            'schematic' => 'Esquemático',
            'realism' => 'Realismo',
        ];

        $timeLabels = [
            'ontem' => 'Ontem',
            'hoje' => 'Hoje',
            'amanha' => 'Amanhã',
        ];
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div>
                <p class="text-sm font-semibold tracking-wide text-[#3B7D5A] mb-1">
                    SIAPAE
                </p>

                <h2 class="text-2xl md:text-3xl font-bold text-[#102A43]">
                    Sondagem Diagnóstica
                </h2>
            </div>

            <div class="flex flex-wrap gap-3">
                <button
                    type="button"
                    onclick="imprimirSondagem()"
                    class="rounded-lg bg-[#3B7D5A] px-5 py-2.5 font-semibold text-white hover:bg-[#2F684A] transition"
                >
                    Imprimir
                </button>

                <a
                    href="{{ route('diagnostic-assessments.edit', $assessment->id) }}"
                    class="rounded-lg bg-[#3B7D5A] px-5 py-2.5 font-semibold text-white hover:bg-[#2F684A] transition"
                >
                    Editar
                </a>

                <a
                    href="{{ route('diagnostic-assessments.index') }}"
                    class="rounded-lg border border-[#D7DEE5] bg-white px-5 py-2.5 font-semibold text-[#334E68] hover:bg-[#F4F6F8] transition"
                >
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div id="print-root">

        <div class="print-header">
            @if ($headerImage)
                <img class="print-img" src="{{ $headerImage }}" alt="Cabeçalho APAE Russas">
            @endif
        </div>

        <div class="print-footer">
            @if ($footerImage)
                <img class="print-img" src="{{ $footerImage }}" alt="Rodapé APAE Russas">
            @endif
        </div>

        <table class="print-layout">
            <thead>
                <tr>
                    <td class="print-spacer-top">
                        @if ($headerImage)
                            <img class="print-spacer-img" src="{{ $headerImage }}" alt="">
                        @endif
                    </td>
                </tr>
            </thead>

            <tfoot>
                <tr>
                    <td class="print-spacer-bottom">
                        @if ($footerImage)
                            <img class="print-spacer-img" src="{{ $footerImage }}" alt="">
                        @endif
                    </td>
                </tr>
            </tfoot>

            <tbody>
                <tr>
                    <td>

                        <div id="diagnostic-print" class="py-6 bg-[#F4F6F8] min-h-screen">

                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                                <div class="diagnostic-identification bg-white rounded-2xl border border-[#E1E7EC] shadow-sm overflow-hidden mb-6">

                                    <div class="px-6 md:px-8 py-6 border-b border-[#E1E7EC]">
                                        <h1 class="text-xl md:text-2xl font-bold text-[#102A43]">
                                            Identificação
                                        </h1>

                                        <p class="mt-1 text-sm text-[#66788A]">
                                            Dados registrados na sondagem diagnóstica.
                                        </p>
                                    </div>

                                    <div class="px-6 md:px-8 py-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                                        <div class="lg:col-span-2">
                                            <p class="diagnostic-label">Aluno</p>
                                            <p class="diagnostic-identification-value">
                                                {{ $assessment->student->name ?? 'Aluno não encontrado' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="diagnostic-label">Idade</p>
                                            <p class="diagnostic-identification-value">
                                                {{ $assessment->age ?? '—' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="diagnostic-label">Série</p>
                                            <p class="diagnostic-identification-value">
                                                {{ $assessment->series ?: '—' }}
                                            </p>
                                        </div>

                                        <div class="lg:col-span-2">
                                            <p class="diagnostic-label">Escola</p>
                                            <p class="diagnostic-identification-value">
                                                {{ $assessment->school ?: '—' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="diagnostic-label">CID10 ou CID11</p>
                                            <p class="diagnostic-identification-value">
                                                {{ $assessment->cid ?: '—' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="diagnostic-label">Data</p>
                                            <p class="diagnostic-identification-value">
                                                {{ $assessment->date ? \Carbon\Carbon::parse($assessment->date)->format('d/m/Y') : '—' }}
                                            </p>
                                        </div>

                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>Linguagem</h2>
                                    </div>

                                    <div class="diagnostic-grid">
                                        @foreach ($languageLabels as $key => $label)
                                            <div class="diagnostic-item">
                                                <span class="diagnostic-check {{ $itemMarcado($language, $key) ? 'checked' : '' }}">
                                                    {{ $itemMarcado($language, $key) ? '✓' : '○' }}
                                                </span>
                                                <span>{{ $label }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Leitura e interpretação</h3>

                                        <div class="diagnostic-grid">
                                            @foreach ([
                                                'simple_text' => 'Texto simples',
                                                'simple_text_interprets' => 'Interpreta texto simples',
                                                'paragraph_text' => 'Texto com três parágrafos ou mais',
                                                'paragraph_text_interprets' => 'Interpreta texto com três parágrafos ou mais',
                                            ] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ $itemMarcado($language, $key) ? 'checked' : '' }}">
                                                        {{ $itemMarcado($language, $key) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Nível de escrita</h3>
                                        <p class="diagnostic-value">
                                            {{ $writingLevels[$language['writing_level'] ?? ''] ?? 'Não informado' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>Lógico Matemático</h2>
                                    </div>

                                    <div class="diagnostic-grid">
                                        @foreach ($mathLabels as $key => $label)
                                            <div class="diagnostic-item">
                                                <span class="diagnostic-check {{ $itemMarcado($math, $key) ? 'checked' : '' }}">
                                                    {{ $itemMarcado($math, $key) ? '✓' : '○' }}
                                                </span>
                                                <span>{{ $label }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Formas geométricas</h3>

                                        <div class="diagnostic-grid">
                                            @foreach ([
                                                'triangle' => 'Triângulo',
                                                'square' => 'Quadrado',
                                                'circle' => 'Círculo',
                                                'rectangle' => 'Retângulo',
                                            ] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ $itemMarcado($math['geometric_shapes'] ?? [], $key) ? 'checked' : '' }}">
                                                        {{ $itemMarcado($math['geometric_shapes'] ?? [], $key) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Operações</h3>

                                        <div class="diagnostic-grid">
                                            @foreach ([
                                                'addition' => 'Adição',
                                                'multiplication' => 'Multiplicação',
                                                'subtraction' => 'Subtração',
                                                'division' => 'Divisão',
                                            ] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ $itemMarcado($math['operations'] ?? [], $key) ? 'checked' : '' }}">
                                                                                                                {{ $itemMarcado($math['operations'] ?? [], $key) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Conhecimento espacial</h3>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            @foreach ([
                                                'inside_outside' => 'Dentro / Fora',
                                                'behind_front' => 'Atrás / Na frente',
                                                'above_below' => 'Em cima / Em baixo',
                                                'much_little' => 'Muito / Pouco',
                                            ] as $key => $label)
                                                <div>
                                                    <p class="text-sm font-semibold text-[#334E68]">
                                                        {{ $label }}
                                                    </p>
                                                    <p class="mt-1 text-sm text-[#66788A]">
                                                        {{ $valor($math['spatial_knowledge'] ?? [], $key) }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>Vida Funcional — AVD's e AVP's</h2>
                                    </div>

                                    <div class="diagnostic-grid">
                                        @foreach ($functionalLabels as $key => $label)
                                            <div class="diagnostic-item">
                                                <span class="diagnostic-check {{ $itemMarcado($functional, $key) ? 'checked' : '' }}">
                                                    {{ $itemMarcado($functional, $key) ? '✓' : '○' }}
                                                </span>
                                                <span>{{ $label }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>Vivência Corporal</h2>
                                    </div>

                                    <div class="diagnostic-grid">
                                        @foreach ($bodyLabels as $key => $label)
                                            <div class="diagnostic-item">
                                                <span class="diagnostic-check {{ $itemMarcado($body, $key) ? 'checked' : '' }}">
                                                    {{ $itemMarcado($body, $key) ? '✓' : '○' }}
                                                </span>
                                                <span>{{ $label }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Fase do desenho do corpo</h3>
                                        <p class="diagnostic-value">
                                            {{ $drawingPhases[$body['drawing_phase'] ?? ''] ?? 'Não informado' }}
                                        </p>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Lado dominante</h3>
                                        <p class="diagnostic-value">
                                            {{ $valor($body, 'dominant_side') }}
                                        </p>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Expressão facial</h3>

                                        <div class="diagnostic-grid">
                                            @foreach ([
                                                'alegre' => 'Alegre',
                                                'triste' => 'Triste',
                                                'raiva' => 'Raiva',
                                                'dor' => 'Dor',
                                                'timido' => 'Tímido',
                                            ] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ $itemMarcado($body['facial_expression'] ?? [], $key) ? 'checked' : '' }}">
                                                        {{ $itemMarcado($body['facial_expression'] ?? [], $key) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>Natureza e Sociedade</h2>
                                    </div>

                                    <div class="diagnostic-grid">
                                        <div class="diagnostic-item">
                                            <span class="diagnostic-check {{ $itemMarcado($nature, 'traffic_light_colors') ? 'checked' : '' }}">
                                                {{ $itemMarcado($nature, 'traffic_light_colors') ? '✓' : '○' }}
                                            </span>
                                            <span>Conhece e sabe identificar as cores do semáforo</span>
                                        </div>

                                        @foreach ($natureLabels as $key => $label)
                                            <div class="diagnostic-item">
                                                <span class="diagnostic-check {{ $itemMarcado($nature, $key) ? 'checked' : '' }}">
                                                    {{ $itemMarcado($nature, $key) ? '✓' : '○' }}
                                                </span>
                                                <span>{{ $label }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Placas de trânsito</h3>

                                        <div class="diagnostic-grid">
                                            @foreach ([
                                                'stop' => 'Pare',
                                                'left' => 'À esquerda',
                                                'right' => 'À direita',
                                                'pedestrian_crossing' => 'Faixa de pedestre',
                                                'school' => 'Placa escola',
                                                'hospital' => 'Placa hospital',
                                            ] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ $itemMarcado($nature['traffic_signs'] ?? [], $key) ? 'checked' : '' }}">
                                                        {{ $itemMarcado($nature['traffic_signs'] ?? [], $key) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>Informática Pedagógica</h2>
                                    </div>

                                    <div class="diagnostic-grid">
                                        @foreach ($informaticsLabels as $key => $label)
                                            <div class="diagnostic-item">
                                                <span class="diagnostic-check {{ $itemMarcado($informatics, $key) ? 'checked' : '' }}">
                                                    {{ $itemMarcado($informatics, $key) ? '✓' : '○' }}
                                                </span>
                                                <span>{{ $label }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="diagnostic-card mb-6">
                                    <div class="diagnostic-card-header">
                                        <h2>Cognitivo</h2>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Conhecimento temporal</h3>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                            @foreach ([
                                                'day' => 'Dia',
                                                'month' => 'Mês',
                                                'year' => 'Ano',
                                            ] as $key => $label)
                                                <div>
                                                    <p class="text-sm font-semibold text-[#334E68]">
                                                        {{ $label }}
                                                    </p>

                                                    <p class="mt-1 text-sm text-[#66788A]">
                                                        @php
                                                            $timeValue = $cognitive['time_knowledge'][$key] ?? '';
                                                        @endphp

                                                        @if ($key === 'day')
                                                            {{ $timeLabels[$timeValue] ?? 'Não informado' }}
                                                        @else
                                                            {{ [
                                                                'ontem' => 'Passado',
                                                                'hoje' => 'Atual',
                                                                'amanha' => 'Futuro',
                                                            ][$timeValue] ?? 'Não informado' }}
                                                        @endif
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-grid">
                                        @foreach ($cognitiveLabels as $key => $label)
                                            <div class="diagnostic-item">
                                                <span class="diagnostic-check {{ $itemMarcado($cognitive, $key) ? 'checked' : '' }}">
                                                    {{ $itemMarcado($cognitive, $key) ? '✓' : '○' }}
                                                </span>
                                                <span>{{ $label }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>9. Registro e análise do profissional</h2>
                                    </div>

                                    @php
                                        $professional = is_array($cognitive['professional_analysis'] ?? null)
                                            ? $cognitive['professional_analysis']
                                            : [];

                                        $professional['specific_needs'] = is_array($professional['specific_needs'] ?? null) ? $professional['specific_needs'] : [];
                                        $professional['assessed_aspects'] = is_array($professional['assessed_aspects'] ?? null) ? $professional['assessed_aspects'] : [];
                                        $professional['adjustment_types'] = is_array($professional['adjustment_types'] ?? null) ? $professional['adjustment_types'] : [];
                                        $professional['support_areas'] = is_array($professional['support_areas'] ?? null) ? $professional['support_areas'] : [];

                                        $professionalLists = [
                                            'specific_needs' => [
                                                'alternative_communication' => 'Comunicação alternativa',
                                                'curricular_adaptations' => 'Adaptações curriculares',
                                                'teaching_conditions' => 'Adaptações nas condições de ensino',
                                                'individual_support' => 'Apoio individualizado',
                                                'accessible_materials' => 'Materiais acessíveis',
                                                'assistive_technology' => 'Tecnologia assistiva',
                                            ],
                                            'assessed_aspects' => [
                                                'attention_concentration' => 'Atenção e concentração',
                                                'comprehension' => 'Compreensão',
                                                'memory' => 'Memória',
                                                'reading_writing' => 'Leitura e escrita',
                                                'logical_reasoning' => 'Raciocínio lógico',
                                                'communication' => 'Comunicação',
                                                'motor_coordination' => 'Coordenação motora',
                                                'autonomy' => 'Autonomia',
                                                'social_interaction' => 'Interação social',
                                            ],
                                            'adjustment_types' => [
                                                'curriculum' => 'Adequação curricular',
                                                'objectives' => 'Adequação dos objetivos',
                                                'contents' => 'Adequação dos conteúdos',
                                                'activities' => 'Adequação das atividades',
                                                'time' => 'Adequação do tempo',
                                                'methodology' => 'Adequação da metodologia',
                                                'materials' => 'Adequação dos materiais',
                                                'communication' => 'Adequação da comunicação',
                                                'space' => 'Adequação do espaço',
                                                'evaluation' => 'Adequação da avaliação',
                                            ],
                                            'support_areas' => [
                                                'communication_support' => 'Comunicação',
                                                'learning_support' => 'Aprendizagem',
                                                'cognitive_support' => 'Desenvolvimento cognitivo',
                                                'motor_support' => 'Desenvolvimento motor',
                                                'social_support' => 'Interação social',
                                                'emotional_support' => 'Aspectos emocionais',
                                                'autonomy_support' => 'Autonomia e vida diária',
                                                'accessibility_support' => 'Acessibilidade e participação',
                                            ],
                                        ];
                                    @endphp

                                    <div class="diagnostic-subsection">
                                        <h3>Potencialidades do aluno</h3>
                                        <p class="diagnostic-value" style="white-space: pre-line;">
                                            {{ $professional['potentialities'] ?? 'Não informado' }}
                                        </p>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Necessidades educacionais específicas</h3>
                                        <div class="diagnostic-grid">
                                            @foreach ($professionalLists['specific_needs'] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ in_array($key, $professional['specific_needs'] ?? []) ? 'checked' : '' }}">
                                                        {{ in_array($key, $professional['specific_needs'] ?? []) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Aspectos observados na avaliação</h3>
                                        <div class="diagnostic-grid">
                                            @foreach ($professionalLists['assessed_aspects'] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ in_array($key, $professional['assessed_aspects'] ?? []) ? 'checked' : '' }}">
                                                        {{ in_array($key, $professional['assessed_aspects'] ?? []) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Adaptações e estratégias propostas pelo profissional</h3>
                                        <p class="diagnostic-value" style="white-space: pre-line;">
                                            {{ $professional['proposed_adaptations'] ?? 'Não informado' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="diagnostic-card">
                                    <div class="diagnostic-card-header">
                                        <h2>10. Avaliação — Registro individual dos avanços e das necessidades de apoio</h2>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Tipos de adequação</h3>
                                        <div class="diagnostic-grid">
                                            @foreach ($professionalLists['adjustment_types'] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ in_array($key, $professional['adjustment_types'] ?? []) ? 'checked' : '' }}">
                                                        {{ in_array($key, $professional['adjustment_types'] ?? []) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Áreas que necessitam de apoio</h3>
                                        <div class="diagnostic-grid">
                                            @foreach ($professionalLists['support_areas'] as $key => $label)
                                                <div class="diagnostic-item">
                                                    <span class="diagnostic-check {{ in_array($key, $professional['support_areas'] ?? []) ? 'checked' : '' }}">
                                                        {{ in_array($key, $professional['support_areas'] ?? []) ? '✓' : '○' }}
                                                    </span>
                                                    <span>{{ $label }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Registro dos avanços e das necessidades de apoio</h3>
                                        <p class="diagnostic-value" style="white-space: pre-line;">
                                            {{ $professional['individual_progress'] ?? 'Não informado' }}
                                        </p>
                                    </div>

                                    <div class="diagnostic-subsection">
                                        <h3>Declaração e identificação dos responsáveis</h3>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                            <div>
                                                <p class="diagnostic-label">Profissional responsável</p>
                                                <p class="diagnostic-identification-value">
                                                    {{ $professional['professional_name'] ?? 'Não informado' }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="diagnostic-label">Cargo/Função</p>
                                                <p class="diagnostic-identification-value">
                                                    {{ $professional['professional_role'] ?? 'Não informado' }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="diagnostic-label">Responsável pelo aluno</p>
                                                <p class="diagnostic-identification-value">
                                                    {{ $professional['responsible_name'] ?? 'Não informado' }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="diagnostic-label">Data</p>
                                                <p class="diagnostic-identification-value">
                                                    {{ $professional['signature_date'] ?? 'Não informado' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </td>
                </tr>
            </tbody>
        </table>

    </div>

    <style>
        .diagnostic-card {
            margin-bottom: 24px;
            padding: 24px;
            border: 1px solid #E1E7EC;
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 1px 3px rgba(16, 42, 67, 0.05);
        }

        .diagnostic-card-header {
            margin: -24px -24px 20px;
            padding: 18px 24px;
            border-bottom: 1px solid #E1E7EC;
            background: #F8FAF9;
            border-radius: 16px 16px 0 0;
        }

        .diagnostic-card-header h2 {
            margin: 0;
            color: #23543E;
            font-size: 18px;
            font-weight: 700;
        }

        .diagnostic-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 20px;
        }

        .diagnostic-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #334E68;
            font-size: 14px;
            line-height: 1.5;
        }

        .diagnostic-check {
            display: inline-flex;
            flex: 0 0 22px;
            width: 22px;
            height: 22px;
            align-items: center;
            justify-content: center;
            border: 1px solid #C8D2CC;
            border-radius: 6px;
            background: #FFFFFF;
            color: #82918A;
            font-size: 14px;
            font-weight: 700;
        }

        .diagnostic-check.checked {
            border-color: #3B7D5A;
            background: #EDF5F0;
            color: #3B7D5A;
        }

        .diagnostic-subsection {
            margin-top: 22px;
            padding: 18px;
            border: 1px solid #E1E7EC;
            border-radius: 12px;
            background: #FFFFFF;
        }

        .diagnostic-subsection h3 {
            margin: 0 0 14px;
            font-size: 15px;
            font-weight: 700;
            color: #102A43;
        }

        .diagnostic-value {
            margin: 0;
            font-size: 14px;
            color: #334E68;
            font-weight: 600;
        }

        .diagnostic-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #66788A;
        }

        .diagnostic-identification-value {
            margin-top: 4px;
            font-size: 16px;
            color: #334E68;
            font-weight: 600;
        }

        .print-header,
        .print-footer {
            display: none;
        }

        .print-layout,
        .print-layout > tbody,
        .print-layout > tbody > tr,
        .print-layout > tbody > tr > td {
            display: block;
            width: 100%;
            padding: 0;
            border: 0;
        }

        .print-layout > thead,
        .print-layout > tfoot {
            display: none;
        }

        @media (max-width: 768px) {
            .diagnostic-card {
                padding: 18px;
            }

            .diagnostic-card-header {
                margin: -18px -18px 18px;
                padding: 16px 18px;
            }

            .diagnostic-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm 10mm;
            }

            html,
            body {
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .print-hide {
                display: none !important;
            }

            .print-ancestor {
                display: block !important;
                position: static !important;
                width: auto !important;
                max-width: none !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 0 !important;
                overflow: visible !important;
                transform: none !important;
                filter: none !important;
                contain: none !important;
                box-shadow: none !important;
                background: #FFFFFF !important;
            }

            #print-root {
                display: block !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .print-header,
            .print-footer {
                display: block !important;
                position: fixed !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
                z-index: 1000 !important;
            }

            .print-header {
                top: 0 !important;
            }

            .print-footer {
                bottom: 0 !important;
            }

            .print-header img,
            .print-footer img {
                display: block !important;
                width: 100% !important;
                height: auto !important;
                max-width: 100% !important;
            }

            .print-layout {
                display: table !important;
                width: 100% !important;
                border-collapse: collapse !important;
                border-spacing: 0 !important;
                table-layout: fixed !important;
            }

            .print-layout > thead {
                display: table-header-group !important;
            }

            .print-layout > tfoot {
                display: table-footer-group !important;
            }

            .print-layout > tbody {
                display: table-row-group !important;
            }

            .print-layout > thead > tr,
            .print-layout > tfoot > tr,
            .print-layout > tbody > tr {
                display: table-row !important;
            }

            .print-layout > thead > tr > td,
            .print-layout > tfoot > tr > td,
            .print-layout > tbody > tr > td {
                display: table-cell !important;
                width: auto !important;
                padding: 0 !important;
                border: 0 !important;
                vertical-align: top !important;
            }

            .print-layout > thead > tr > td {
                padding-bottom: 4mm !important;
            }

            .print-layout > tfoot > tr > td {
                padding-top: 4mm !important;
            }

            .print-spacer-img {
                display: block !important;
                width: 100% !important;
                height: auto !important;
                visibility: hidden !important;
            }

            #diagnostic-print {
                position: static !important;
                width: 100% !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
            }

            #diagnostic-print > div {
                width: 100% !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .diagnostic-identification {
                margin-bottom: 18px !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .diagnostic-card {
                margin: 0 0 18px !important;
                padding: 18px !important;
                border: 1px solid #DDE5DF !important;
                border-radius: 10px !important;
                background: #FFFFFF !important;
                box-shadow: none !important;
            }

            .diagnostic-card-header {
                margin: -18px -18px 16px !important;
                padding: 14px 18px !important;
                background: #F8FAF9 !important;
                border-radius: 10px 10px 0 0 !important;
                break-after: avoid;
                page-break-after: avoid;
            }

            .diagnostic-card-header h2 {
                color: #23543E !important;
                font-size: 17px !important;
            }

            .diagnostic-grid {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 10px 16px !important;
            }

            .diagnostic-item {
                display: flex !important;
                align-items: flex-start !important;
                gap: 8px !important;
                font-size: 11px !important;
                line-height: 1.4 !important;
                color: #334E68 !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .diagnostic-check {
                flex: 0 0 18px !important;
                width: 18px !important;
                height: 18px !important;
                font-size: 11px !important;
            }

            .diagnostic-check.checked {
                background: #EDF5F0 !important;
                color: #3B7D5A !important;
                border-color: #3B7D5A !important;
            }

            .diagnostic-subsection {
                margin-top: 14px !important;
                padding: 12px !important;
                border: 1px solid #E1E7EC !important;
                border-radius: 8px !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .diagnostic-subsection h3 {
                font-size: 13px !important;
                margin-bottom: 10px !important;
                break-after: avoid;
                page-break-after: avoid;
            }

            .diagnostic-value {
                font-size: 12px !important;
            }

            .bg-white {
                background: #FFFFFF !important;
            }

            .shadow-sm {
                box-shadow: none !important;
            }

            .rounded-2xl {
                border-radius: 10px !important;
            }

            .overflow-hidden {
                overflow: visible !important;
            }

            .grid {
                display: grid !important;
            }

            .grid-cols-1,
            .md\:grid-cols-2,
            .lg\:grid-cols-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

            a,
            button {
                display: none !important;
            }
        }
    </style>

    <script>
        function prepararImpressaoSondagem() {
            var raiz = document.getElementById('print-root');

            if (!raiz || document.documentElement.classList.contains('imprimindo-sondagem')) {
                return;
            }

            document.documentElement.classList.add('imprimindo-sondagem');

            var ignorar = ['SCRIPT', 'STYLE', 'LINK', 'TEMPLATE', 'NOSCRIPT'];
            var no = raiz;

            while (no && no !== document.documentElement) {
                var pai = no.parentElement;

                if (!pai) {
                    break;
                }

                pai.classList.add('print-ancestor');

                Array.prototype.forEach.call(pai.children, function (filho) {
                    if (filho === no || ignorar.indexOf(filho.tagName) !== -1) {
                        return;
                    }

                    filho.classList.add('print-hide');
                });

                no = pai;
            }
        }

        function restaurarImpressaoSondagem() {
            document.querySelectorAll('.print-ancestor').forEach(function (el) {
                el.classList.remove('print-ancestor');
            });

            document.querySelectorAll('.print-hide').forEach(function (el) {
                el.classList.remove('print-hide');
            });

            document.documentElement.classList.remove('imprimindo-sondagem');
        }

        window.addEventListener('beforeprint', prepararImpressaoSondagem);
        window.addEventListener('afterprint', restaurarImpressaoSondagem);

        function imprimirSondagem() {
            var imagens = Array.prototype.slice.call(
                document.querySelectorAll('#print-root img')
            );

            var carregarImagem = function (imagem) {
                return new Promise(function (resolve) {
                    if (imagem.complete) {
                        resolve();
                        return;
                    }

                    imagem.addEventListener('load', resolve, { once: true });
                    imagem.addEventListener('error', resolve, { once: true });
                });
            };

            Promise.all(imagens.map(carregarImagem)).then(function () {
                window.focus();
                window.print();
            });
        }
    </script>

</x-app-layout>