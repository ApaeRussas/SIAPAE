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
                <button type="button" onclick="imprimirSondagem()"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#3B7D5A] px-5 py-2.5 font-semibold text-white hover:bg-[#2F684A] transition">
                    Imprimir
                </button>

                <a href="{{ route('diagnostic-assessments.edit', $assessment->id) }}"
                    class="inline-flex items-center rounded-lg bg-[#3B7D5A] px-5 py-2.5 font-semibold text-white hover:bg-[#2F684A] transition">
                    Editar
                </a>

                <a href="{{ route('diagnostic-assessments.index') }}"
                    class="inline-flex items-center rounded-lg border border-[#D7DEE5] bg-white px-5 py-2.5 font-semibold text-[#334E68] hover:bg-[#F4F6F8] transition">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div id="print-root">

        {{-- Cabeçalho e rodapé: fixos, aparecem somente na impressão e se repetem em todas as páginas --}}
        <div class="print-header">
            @if ($headerImage)
                <img class="print-img" src="{{ $headerImage }}" alt="Cabeçalho APAE Russas" loading="eager">
            @endif
        </div>

        <div class="print-footer">
            @if ($footerImage)
                <img class="print-img" src="{{ $footerImage }}" alt="Rodapé APAE Russas" loading="eager">
            @endif
        </div>

        {{-- Estrutura de impressão: thead/tfoot reservam, em TODAS as páginas, o espaço exato das imagens.
             Na tela, essa tabela é transparente (display: block) e não altera a aparência. --}}
        <table class="print-layout">
            <thead>
                <tr>
                    <td class="print-spacer-top">
                        @if ($headerImage)
                            <img class="print-spacer-img" src="{{ $headerImage }}" alt="" aria-hidden="true" loading="eager">
                        @endif
                    </td>
                </tr>
            </thead>

            <tfoot>
                <tr>
                    <td class="print-spacer-bottom">
                        @if ($footerImage)
                            <img class="print-spacer-img" src="{{ $footerImage }}" alt="" aria-hidden="true" loading="eager">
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
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#66788A]">Aluno</p>
                        <p class="mt-1 text-base font-semibold text-[#102A43]">
                            {{ $assessment->student->name ?? 'Aluno não encontrado' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#66788A]">Idade</p>
                        <p class="mt-1 text-base text-[#334E68]">{{ $assessment->age ?? '—' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#66788A]">Série</p>
                        <p class="mt-1 text-base text-[#334E68]">{{ $assessment->series ?: '—' }}</p>
                    </div>

                    <div class="lg:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#66788A]">Escola</p>
                        <p class="mt-1 text-base text-[#334E68]">{{ $assessment->school ?: '—' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#66788A]">CID10 ou CID11</p>
                        <p class="mt-1 text-base text-[#334E68]">{{ $assessment->cid ?: '—' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#66788A]">Data</p>
                        <p class="mt-1 text-base font-semibold text-[#334E68]">
                            {{ optional($assessment->date)->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
            </div>

            @php
                $itemMarcado = function ($array, $key) {
                    return isset($array[$key]) && $array[$key];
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
            @endphp

            <div class="diagnostic-card">
                <div class="diagnostic-card-header"><h2>Linguagem</h2></div>

                <div class="diagnostic-grid">
                    @foreach ($languageLabels as $key => $label)
                        <div class="diagnostic-item">
                            <span class="diagnostic-check {{ $itemMarcado($assessment->language ?? [], $key) ? 'checked' : '' }}">
                                {{ $itemMarcado($assessment->language ?? [], $key) ? '✓' : '○' }}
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
                            'paragraph_text_interprets' => 'Interpreta texto com três parágrafos ou mais'
                        ] as $key => $label)
                            <div class="diagnostic-item">
                                <span class="diagnostic-check {{ $itemMarcado($assessment->language ?? [], $key) ? 'checked' : '' }}">
                                    {{ $itemMarcado($assessment->language ?? [], $key) ? '✓' : '○' }}
                                </span>
                                <span>{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="diagnostic-subsection">
                    <h3>Nível de escrita</h3>
                    <p class="diagnostic-value">
                        {{ $writingLevels[$assessment->language['writing_level'] ?? ''] ?? 'Não informado' }}
                    </p>
                </div>
            </div>

            <div class="diagnostic-card">
                <div class="diagnostic-card-header"><h2>Lógico Matemático</h2></div>

                <div class="diagnostic-grid">
                    @foreach ($mathLabels as $key => $label)
                        <div class="diagnostic-item">
                            <span class="diagnostic-check {{ $itemMarcado($assessment->logical_mathematical ?? [], $key) ? 'checked' : '' }}">
                                {{ $itemMarcado($assessment->logical_mathematical ?? [], $key) ? '✓' : '○' }}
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
                            'rectangle' => 'Retângulo'
                        ] as $key => $label)
                            <div class="diagnostic-item">
                                <span class="diagnostic-check {{ $itemMarcado($assessment->logical_mathematical['geometric_shapes'] ?? [], $key) ? 'checked' : '' }}">
                                    {{ $itemMarcado($assessment->logical_mathematical['geometric_shapes'] ?? [], $key) ? '✓' : '○' }}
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
                            'division' => 'Divisão'
                        ] as $key => $label)
                            <div class="diagnostic-item">
                                <span class="diagnostic-check {{ $itemMarcado($assessment->logical_mathematical['operations'] ?? [], $key) ? 'checked' : '' }}">
                                    {{ $itemMarcado($assessment->logical_mathematical['operations'] ?? [], $key) ? '✓' : '○' }}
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
                            'much_little' => 'Muito / Pouco'
                        ] as $key => $label)
                            <div>
                                <p class="text-sm font-semibold text-[#334E68]">{{ $label }}</p>
                                <p class="mt-1 text-sm text-[#66788A]">
                                    {{ $assessment->logical_mathematical['spatial_knowledge'][$key] ?? 'Não informado' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="diagnostic-card">
                <div class="diagnostic-card-header"><h2>Vida Funcional — AVD's e AVP's</h2></div>

                <div class="diagnostic-grid">
                    @foreach ($functionalLabels as $key => $label)
                        <div class="diagnostic-item">
                            <span class="diagnostic-check {{ $itemMarcado($assessment->functional_life ?? [], $key) ? 'checked' : '' }}">
                                {{ $itemMarcado($assessment->functional_life ?? [], $key) ? '✓' : '○' }}
                            </span>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="diagnostic-card">
                <div class="diagnostic-card-header"><h2>Vivência Corporal</h2></div>

                <div class="diagnostic-grid">
                    @foreach ($bodyLabels as $key => $label)
                        <div class="diagnostic-item">
                            <span class="diagnostic-check {{ $itemMarcado($assessment->body_experience ?? [], $key) ? 'checked' : '' }}">
                                {{ $itemMarcado($assessment->body_experience ?? [], $key) ? '✓' : '○' }}
                            </span>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="diagnostic-subsection">
                    <h3>Fase do desenho do corpo</h3>
                    @php
                        $drawingPhases = [
                            'garatuja' => 'Garatuja',
                            'pre_schematic' => 'Pré-esquemático',
                            'schematic' => 'Esquemático',
                            'realism' => 'Realismo'
                        ];
                    @endphp
                    <p class="diagnostic-value">
                        {{ $drawingPhases[$assessment->body_experience['drawing_phase'] ?? ''] ?? 'Não informado' }}
                    </p>
                </div>

                <div class="diagnostic-subsection">
                    <h3>Lado dominante</h3>
                    <p class="diagnostic-value">
                        {{ $assessment->body_experience['dominant_side'] ?? 'Não informado' }}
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
                            'timido' => 'Tímido'
                        ] as $key => $label)
                            <div class="diagnostic-item">
                                <span class="diagnostic-check {{ $itemMarcado($assessment->body_experience['facial_expression'] ?? [], $key) ? 'checked' : '' }}">
                                    {{ $itemMarcado($assessment->body_experience['facial_expression'] ?? [], $key) ? '✓' : '○' }}
                                </span>
                                <span>{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="diagnostic-card">
                <div class="diagnostic-card-header"><h2>Natureza e Sociedade</h2></div>

                <div class="diagnostic-grid">
                    <div class="diagnostic-item">
                        <span class="diagnostic-check {{ $itemMarcado($assessment->nature_society ?? [], 'traffic_light_colors') ? 'checked' : '' }}">
                            {{ $itemMarcado($assessment->nature_society ?? [], 'traffic_light_colors') ? '✓' : '○' }}
                        </span>
                        <span>Conhece e sabe identificar as cores do semáforo</span>
                    </div>

                    @foreach ($natureLabels as $key => $label)
                        <div class="diagnostic-item">
                            <span class="diagnostic-check {{ $itemMarcado($assessment->nature_society ?? [], $key) ? 'checked' : '' }}">
                                {{ $itemMarcado($assessment->nature_society ?? [], $key) ? '✓' : '○' }}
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
                            'hospital' => 'Placa hospital'
                        ] as $key => $label)
                            <div class="diagnostic-item">
                                <span class="diagnostic-check {{ $itemMarcado($assessment->nature_society['traffic_signs'] ?? [], $key) ? 'checked' : '' }}">
                                    {{ $itemMarcado($assessment->nature_society['traffic_signs'] ?? [], $key) ? '✓' : '○' }}
                                </span>
                                <span>{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="diagnostic-card">
                <div class="diagnostic-card-header"><h2>Informática Pedagógica</h2></div>

                <div class="diagnostic-grid">
                    @foreach ($informaticsLabels as $key => $label)
                        <div class="diagnostic-item">
                            <span class="diagnostic-check {{ $itemMarcado($assessment->educational_informatics ?? [], $key) ? 'checked' : '' }}">
                                {{ $itemMarcado($assessment->educational_informatics ?? [], $key) ? '✓' : '○' }}
                            </span>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="diagnostic-card mb-6">
                <div class="diagnostic-card-header"><h2>Cognitivo</h2></div>

                <div class="diagnostic-subsection">
                    <h3>Conhecimento temporal</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach ([
                            'day' => 'Dia',
                            'month' => 'Mês',
                            'year' => 'Ano'
                        ] as $key => $label)
                            <div>
                                <p class="text-sm font-semibold text-[#334E68]">{{ $label }}</p>
                                <p class="mt-1 text-sm text-[#66788A]">
                                    {{
                                        (
                                            ($key === 'day')
                                                ? [
                                                    'ontem' => 'Ontem',
                                                    'hoje' => 'Hoje',
                                                    'amanha' => 'Amanhã'
                                                ]
                                                : [
                                                    'ontem' => 'Passado',
                                                    'hoje' => 'Atual',
                                                    'amanha' => 'Futuro'
                                                ]
                                        )[$assessment->cognitive['time_knowledge'][$key] ?? ''] ?? 'Não informado'
                                    }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="diagnostic-grid">
                    @foreach ($cognitiveLabels as $key => $label)
                        <div class="diagnostic-item">
                            <span class="diagnostic-check {{ $itemMarcado($assessment->cognitive ?? [], $key) ? 'checked' : '' }}">
                                {{ $itemMarcado($assessment->cognitive ?? [], $key) ? '✓' : '○' }}
                            </span>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

                    </td>
                </tr>
            </tbody>
        </table>

    </div>{{-- /#print-root --}}

    <style>
        /* =========================================================
           TELA (aparência normal - não alterada)
           ========================================================= */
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

        /* Elementos exclusivos de impressão: invisíveis na tela */
        .print-header,
        .print-footer {
            display: none;
        }

        /* A tabela de impressão é "transparente" na tela */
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

        /* =========================================================
           IMPRESSÃO (A4)

           Estratégia:
           1) @page com margem pequena e simétrica (dentro da área imprimível).
           2) Cabeçalho/rodapé: position: fixed com top: 0 / bottom: 0.
              Em impressão o Chrome posiciona "fixed" em relação à área útil
              da página e repete o elemento em TODAS as páginas.
              Sem valores negativos, nada sai da área imprimível.
           3) thead/tfoot repetidos reservam o espaço exato das imagens
              (usando uma cópia invisível da própria imagem), então o
              conteúdo nunca fica por baixo delas, qualquer que seja
              a proporção dos arquivos.
           4) O JS (beforeprint/afterprint) retira o layout do sistema
              (menu, cabeçalho da página) do fluxo apenas durante a impressão.
           ========================================================= */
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

            /* Itens do layout fora da sondagem (menu, cabeçalho com botões, etc.) */
            .print-hide {
                display: none !important;
            }

            /* Ancestrais do conteúdo: neutraliza o que quebra "fixed" e a paginação */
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

            /* Cabeçalho e rodapé fixos, repetidos em todas as páginas */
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
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Tabela de impressão: thead/tfoot repetem em cada página */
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

            /* Cópia invisível da imagem: só reserva a altura exata */
            .print-spacer-img {
                display: block !important;
                width: 100% !important;
                height: auto !important;
                visibility: hidden !important;
            }

            /* Conteúdo */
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
                break-inside: auto;
                page-break-inside: auto;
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

            .grid-cols-1 {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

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
        /*
         * Prepara a página para impressão: remove do fluxo tudo que não faz parte
         * da sondagem (menu, cabeçalho com botões etc.) e neutraliza estilos dos
         * ancestrais que quebram "position: fixed" e a paginação.
         * Tudo é revertido após a impressão, então a tela não é alterada.
         */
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
                document.querySelectorAll('#print-root .print-header img, #print-root .print-footer img, #print-root .print-spacer-img')
            );

            var cabecalho = document.querySelector('.print-header img');
            var rodape = document.querySelector('.print-footer img');

            if (!cabecalho || !rodape) {
                alert('Não foi possível localizar as imagens do cabeçalho e do rodapé. Verifique os arquivos na pasta public/img.');
                return;
            }

            var carregarImagem = function (imagem) {
                return new Promise(function (resolve, reject) {
                    if (imagem.complete && imagem.naturalWidth > 0) {
                        resolve();
                        return;
                    }

                    imagem.addEventListener('load', function () { resolve(); }, { once: true });
                    imagem.addEventListener('error', function () { reject(); }, { once: true });
                });
            };

            Promise.all(imagens.map(carregarImagem))
                .then(function () {
                    window.focus();
                    window.print();
                })
                .catch(function () {
                    alert('Uma das imagens não conseguiu carregar. Verifique se os arquivos estão dentro de public/img.');
                });
        }
    </script>

</x-app-layout>