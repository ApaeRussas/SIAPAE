<x-app-layout>

    <x-slot name="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold tracking-wide text-[#3B7D5A] mb-1">SIAPAE</p>
            <h2 class="text-2xl md:text-3xl font-bold leading-tight text-[#102A43]">Sondagem Diagnóstica</h2>
        </div>
    </x-slot>

    <div class="diagnostic-create-page">
        <div class="py-6 bg-[#EAF3ED] min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl border border-[#E1E7EC] shadow-sm overflow-hidden">

                    <div class="px-6 md:px-8 pt-7 pb-6 border-b border-[#DCE7E1]">
                        <h1 class="text-xl md:text-2xl font-bold text-[#102A43]">Sondagem Diagnóstica Psicopedagógica</h1>
                        <p class="mt-1 text-sm md:text-base text-[#66788A]">Preencha os dados do aluno e registre os resultados da sondagem.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mx-6 md:mx-8 mt-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4">
                            <p class="font-semibold text-red-700 mb-2">Verifique os campos abaixo:</p>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('diagnostic-assessments.store') }}" class="px-6 md:px-8 py-6">
                        @csrf

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">1. Identificação</h2>
                                <p class="mt-1 text-sm text-[#66788A]">Dados de identificação do aluno, conforme a ficha da sondagem.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                                <div class="lg:col-span-2">
                                    <label for="student_id" class="block text-sm font-semibold text-[#334E68] mb-2">
                                        Aluno <span class="text-red-600">*</span>
                                    </label>
                                    <select id="student_id" name="student_id" required class="w-full rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                        <option value="">Selecione um aluno</option>
                                        @foreach ($students as $student)
                                            <option value="{{ $student->id }}" {{ old('student_id', $student_id ?? '') == $student->id ? 'selected' : '' }}>
                                                {{ $student->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('student_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="age" class="block text-sm font-semibold text-[#334E68] mb-2">Idade</label>
                                    <input type="number" id="age" name="age" min="0" max="150" value="{{ old('age') }}" class="w-full rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                </div>

                                <div>
                                    <label for="series" class="block text-sm font-semibold text-[#334E68] mb-2">Série</label>
                                    <input type="text" id="series" name="series" value="{{ old('series') }}" placeholder="Ex.: 3º ano" maxlength="100" class="w-full rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                </div>

                                <div class="lg:col-span-2">
                                    <label for="school" class="block text-sm font-semibold text-[#334E68] mb-2">Escola</label>
                                    <input type="text" id="school" name="school" value="{{ old('school') }}" maxlength="255" class="w-full rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                </div>

                                <div>
                                    <label for="cid" class="block text-sm font-semibold text-[#334E68] mb-2">CID10 ou CID11</label>
                                    <input type="text" id="cid" name="cid" value="{{ old('cid') }}" maxlength="100" class="w-full rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                </div>

                                <div>
                                    <label for="date" class="block text-sm font-semibold text-[#334E68] mb-2">
                                        Data <span class="text-red-600">*</span>
                                    </label>
                                    <input type="text" id="date" name="date" value="{{ old('date', $date ?? now()->format('d/m/Y')) }}" placeholder="dd/mm/aaaa" maxlength="10" inputmode="numeric" pattern="\d{2}/\d{2}/\d{4}" required oninput="formatarData(this)" class="w-full rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                    @error('date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] mb-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">2. Linguagem</h2>
                                <p class="mt-1 text-sm text-[#66788A]">Registre os itens observados durante a avaliação.</p>
                            </div>

                            <div class="rounded-xl bg-[#EDF5F0] border border-[#DCEBE2] px-5 py-4 mb-5">
                                <p class="text-sm font-bold text-[#2F684A] mb-2">Jogos para avaliação</p>
                                <p class="text-sm text-[#66788A]">Linguístico, alfabeto móvel, loto palavra, texto simples, texto paragrafado e frases.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                                @php
                                    $languageItems = [
                                        'represents_letters' => 'Representa as letras',
                                        'recognizes_letters' => 'Reconhece as letras',
                                        'syllable' => 'Reconhece/trabalha sílaba',
                                        'simple_word' => 'Reconhece palavra simples',
                                        'complex_word' => 'Reconhece palavra complexa',
                                        'short_sentence' => 'Reconhece frase curta',
                                        'long_sentence' => 'Reconhece frase longa',
                                        'understands_verbal_instructions' => 'Capacidade de compreender instruções verbais',
                                        'holds_pencil_correctly' => 'Segura corretamente o lápis',
                                        'interest_in_writing' => 'Demonstra interesse pela escrita (letras, numerais, palavras, Braille e Libras)',
                                        'other_languages' => 'Outras línguas',
                                    ];
                                @endphp

                                @foreach ($languageItems as $key => $label)
                                    <label class="assessment-check">
                                        <input type="checkbox" name="language[{{ $key }}]" value="1" {{ old("language.$key") ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-6 rounded-xl border border-[#E1E7EC] bg-white p-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Leitura e interpretação</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="space-y-3">
                                        <label class="assessment-check">
                                            <input type="checkbox" name="language[simple_text]" value="1" {{ old('language.simple_text') ? 'checked' : '' }}>
                                            <span>Texto simples</span>
                                        </label>
                                        <label class="assessment-check">
                                            <input type="checkbox" name="language[simple_text_interprets]" value="1" {{ old('language.simple_text_interprets') ? 'checked' : '' }}>
                                            <span>Interpreta texto simples</span>
                                        </label>
                                    </div>
                                    <div class="space-y-3">
                                        <label class="assessment-check">
                                            <input type="checkbox" name="language[paragraph_text]" value="1" {{ old('language.paragraph_text') ? 'checked' : '' }}>
                                            <span>Texto com três parágrafos ou mais</span>
                                        </label>
                                        <label class="assessment-check">
                                            <input type="checkbox" name="language[paragraph_text_interprets]" value="1" {{ old('language.paragraph_text_interprets') ? 'checked' : '' }}>
                                            <span>Interpreta texto com três parágrafos ou mais</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 rounded-xl border border-[#E1E7EC] bg-white p-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Níveis de escrita</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach ([
                                        'pre_syllabic' => 'Pré-silábico',
                                        'syllabic' => 'Silábico',
                                        'syllabic_alphabetic' => 'Silábico-alfabético',
                                        'alphabetic' => 'Alfabético'
                                    ] as $key => $label)
                                        <label class="assessment-radio">
                                            <input type="radio" name="language[writing_level]" value="{{ $key }}" {{ old('language.writing_level') === $key ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] mb-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">3. Lógico Matemático</h2>
                            </div>

                            <div class="rounded-xl bg-[#EDF5F0] border border-[#DCEBE2] px-5 py-4 mb-5">
                                <p class="text-sm font-bold text-[#2F684A] mb-2">Jogos / materiais para avaliação</p>
                                <p class="text-sm text-[#66788A]">Número e quantidade, relógio, calculadora, placa de carro, ábaco, jogo bloco lógico, dominó da adição, dominó da multiplicação, adição e subtração, material dourado e dinheiro.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                                @php
                                    $mathItems = [
                                        'identifies_numbers_contexts' => 'Identifica números nos diferentes contextos em que se encontram (relógio, placa de carro, calculadora)',
                                        'identifies_number_position' => 'Identifica posição do número',
                                        'associates_number_name_symbol' => 'Associa a denominação do número à sua respectiva representação simbólica',
                                        'relates_numbers_quantities' => 'Relaciona os números às quantidades correspondentes',
                                        'quantifies' => 'Consegue quantificar',
                                        'understands_tens_units' => 'Compreende dezena e unidade',
                                        'knows_money' => 'Conhece dinheiro',
                                        'differentiates_money_values' => 'Consegue diferenciar valores',
                                        'solves_word_problems' => 'Consegue resolver situações-problemas',
                                    ];
                                @endphp

                                @foreach ($mathItems as $key => $label)
                                    <label class="assessment-check">
                                        <input type="checkbox" name="logical_mathematical[{{ $key }}]" value="1" {{ old("logical_mathematical.$key") ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-6 rounded-xl border border-[#E1E7EC] bg-white p-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Formas geométricas</h3>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach ([
                                        'triangle' => 'Triângulo',
                                        'square' => 'Quadrado',
                                        'circle' => 'Círculo',
                                        'rectangle' => 'Retângulo'
                                    ] as $key => $label)
                                        <label class="assessment-check">
                                            <input type="checkbox" name="logical_mathematical[geometric_shapes][{{ $key }}]" value="1" {{ old("logical_mathematical.geometric_shapes.$key") ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-6 rounded-xl border border-[#E1E7EC] bg-white p-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Consegue fazer operações</h3>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach ([
                                        'addition' => 'Adição',
                                        'multiplication' => 'Multiplicação',
                                        'subtraction' => 'Subtração',
                                        'division' => 'Divisão'
                                    ] as $key => $label)
                                        <label class="assessment-check">
                                            <input type="checkbox" name="logical_mathematical[operations][{{ $key }}]" value="1" {{ old("logical_mathematical.operations.$key") ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-6 rounded-xl border border-[#E1E7EC] bg-white p-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Conhecimento para</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    @foreach ([
                                        'inside_outside' => ['Dentro', 'Fora'],
                                        'behind_front' => ['Atrás', 'Na frente'],
                                        'above_below' => ['Em cima', 'Em baixo'],
                                        'much_little' => ['Muito', 'Pouco']
                                    ] as $key => $options)
                                        <div>
                                            <p class="text-sm font-semibold text-[#334E68] mb-2">{{ $options[0] }} / {{ $options[1] }}</p>
                                            <div class="flex flex-wrap gap-3">
                                                @foreach ($options as $option)
                                                    <label class="assessment-radio">
                                                        <input type="radio" name="logical_mathematical[spatial_knowledge][{{ $key }}]" value="{{ $option }}" {{ old("logical_mathematical.spatial_knowledge.$key") === $option ? 'checked' : '' }}>
                                                        <span>{{ $option }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] mb-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">4. Vida Funcional — AVD's e AVP's</h2>
                            </div>

                            <div class="rounded-xl bg-[#EDF5F0] border border-[#DCEBE2] px-5 py-4 mb-5">
                                <p class="text-sm font-bold text-[#2F684A] mb-2">Jogos para avaliação</p>
                                <p class="text-sm text-[#66788A]">Dado AVD's, banheira infantil e boneco.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                                @foreach ([
                                    'hygiene_objects' => 'Sabe identificar objetos de higiene',
                                    'clothing_types' => 'Identifica os tipos de vestuários',
                                    'tie_knot' => 'Sabe dar laço',
                                    'zipper_close' => 'Sabe fechar zíper',
                                    'zipper_open' => 'Sabe abrir zíper',
                                    'knot' => 'Sabe dar nó',
                                    'buckle_close' => 'Sabe fechar fivela',
                                    'buckle_open' => 'Sabe abrir fivela',
                                    'shoes' => 'Sabe se calçar'
                                ] as $key => $label)
                                    <label class="assessment-check">
                                        <input type="checkbox" name="functional_life[{{ $key }}]" value="1" {{ old("functional_life.$key") ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] mb-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">5. Vivência Corporal</h2>
                            </div>

                            <div class="rounded-xl bg-[#EDF5F0] border border-[#DCEBE2] px-5 py-4 mb-5">
                                <p class="text-sm font-bold text-[#2F684A] mb-2">Jogos para avaliação</p>
                                <p class="text-sm text-[#66788A]">Esquema corporal, expressões faciais e desenho do corpo.</p>
                            </div>

                            <label class="assessment-check mb-5">
                                <input type="checkbox" name="body_experience[body_parts]" value="1" {{ old('body_experience.body_parts') ? 'checked' : '' }}>
                                <span>Identifica as partes do corpo</span>
                            </label>

                            <label class="assessment-check mb-6">
                                <input type="checkbox" name="body_experience[right_left]" value="1" {{ old('body_experience.right_left') ? 'checked' : '' }}>
                                <span>Sabe diferenciar lado direito do lado esquerdo do corpo em si mesmo</span>
                            </label>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5 mb-6">
                                <h3 class="font-semibold text-[#102A43] mb-4">O desenho do corpo está na fase</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    @foreach ([
                                        'garatuja' => 'Garatuja',
                                        'pre_schematic' => 'Pré-esquemático',
                                        'schematic' => 'Esquemático',
                                        'realism' => 'Realismo'
                                    ] as $key => $label)
                                        <label class="assessment-radio">
                                            <input type="radio" name="body_experience[drawing_phase]" value="{{ $key }}" {{ old('body_experience.drawing_phase') === $key ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5 mb-6">
                                <h3 class="font-semibold text-[#102A43] mb-4">Qual o seu lado dominante?</h3>
                                <div class="flex flex-wrap gap-3">
                                    @foreach (['Direita', 'Esquerda'] as $side)
                                        <label class="assessment-radio">
                                            <input type="radio" name="body_experience[dominant_side]" value="{{ $side }}" {{ old('body_experience.dominant_side') === $side ? 'checked' : '' }}>
                                            <span>{{ $side }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Expressão facial</h3>
                                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                                    @foreach ([
                                        'alegre' => 'Alegre',
                                        'triste' => 'Triste',
                                        'raiva' => 'Raiva',
                                        'dor' => 'Dor',
                                        'timido' => 'Tímido'
                                    ] as $key => $label)
                                        <label class="assessment-check">
                                            <input type="checkbox" name="body_experience[facial_expression][{{ $key }}]" value="1" {{ old("body_experience.facial_expression.$key") ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] mb-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">6. Natureza e Sociedade</h2>
                            </div>

                            <div class="rounded-xl bg-[#EDF5F0] border border-[#DCEBE2] px-5 py-4 mb-5">
                                <p class="text-sm font-bold text-[#2F684A] mb-2">Jogos para avaliação</p>
                                <p class="text-sm text-[#66788A]">Semáforo e placas de trânsito, imagens do meio ambiente preservado e destruído, objetos de casa para trabalhar organização e bagunça e objetos pessoais.</p>
                            </div>

                            <label class="assessment-check mb-5">
                                <input type="checkbox" name="nature_society[traffic_light_colors]" value="1" {{ old('nature_society.traffic_light_colors') ? 'checked' : '' }}>
                                <span>Conhece e sabe identificar as cores do semáforo</span>
                            </label>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5 mb-6">
                                <h3 class="font-semibold text-[#102A43] mb-4">Conhece as placas de trânsito</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach ([
                                        'stop' => 'Pare',
                                        'left' => 'À esquerda',
                                        'right' => 'À direita',
                                        'pedestrian_crossing' => 'Faixa de pedestre',
                                        'school' => 'Placa escola',
                                        'hospital' => 'Placa hospital'
                                    ] as $key => $label)
                                        <label class="assessment-check">
                                            <input type="checkbox" name="nature_society[traffic_signs][{{ $key }}]" value="1" {{ old("nature_society.traffic_signs.$key") ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                                @foreach ([
                                    'environment_care' => 'Tem cuidado com o meio ambiente',
                                    'organizes_mess' => 'Ajuda a organizar o que bagunçou',
                                    'personal_objects_care' => 'Tem cuidado com seus objetos pessoais'
                                ] as $key => $label)
                                    <label class="assessment-check">
                                        <input type="checkbox" name="nature_society[{{ $key }}]" value="1" {{ old("nature_society.$key") ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] mb-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">7. Informática Pedagógica</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                                @foreach ([
                                    'computer' => 'Conhece e sabe manusear o computador',
                                    'mouse' => 'Sabe o que é mouse',
                                    'screen' => 'Sabe o que é tela',
                                    'keyboard' => 'Sabe o que é teclado'
                                ] as $key => $label)
                                    <label class="assessment-check">
                                        <input type="checkbox" name="educational_informatics[{{ $key }}]" value="1" {{ old("educational_informatics.$key") ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] mb-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">8. Cognitivo</h2>
                            </div>

                            <div class="rounded-xl bg-[#EDF5F0] border border-[#DCEBE2] px-5 py-4 mb-5">
                                <p class="text-sm font-bold text-[#2F684A] mb-2">Jogos para avaliação</p>
                                <p class="text-sm text-[#66788A]">Calendário, jogo sequência lógica, jogo da memória (usar só as imagens), imagem sombra e jogo das mãos.</p>
                            </div>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5 mb-6">
                                <h3 class="font-semibold text-[#102A43] mb-4">Conhecimento para</h3>
                                <div class="space-y-5">
                                    @foreach ([
                                        'day' => 'Dia',
                                        'month' => 'Mês',
                                        'year' => 'Ano'
                                    ] as $key => $label)
                                        <div>
                                            <p class="text-sm font-semibold text-[#334E68] mb-2">{{ $label }}</p>
                                            <div class="flex flex-wrap gap-3">
                                                @foreach (($key === 'day' ? ['ontem' => 'Ontem', 'hoje' => 'Hoje', 'amanha' => 'Amanhã'] : ['ontem' => 'Passado', 'hoje' => 'Atual', 'amanha' => 'Futuro']) as $value => $option)
                                                    <label class="assessment-radio">
                                                        <input type="radio" name="cognitive[time_knowledge][{{ $key }}]" value="{{ $value }}" {{ old("cognitive.time_knowledge.$key") === $value ? 'checked' : '' }}>
                                                        <span>{{ $option }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                                @foreach ([
                                    'story_sequence' => 'Sabe colocar a história na sequência correta',
                                    'pairs_image_shadow' => 'Sabe parear imagem à sombra',
                                    'sustained_attention' => 'Possui atenção sustentada',
                                    'story_beginning_middle_end' => 'Sabe diferenciar início, meio e fim de uma história',
                                    'repeat_five_words' => 'Consegue repetir uma frase de cinco palavras',
                                    'repeat_three_words' => 'Consegue repetir uma frase de três palavras'
                                ] as $key => $label)
                                    <label class="assessment-check">
                                        <input type="checkbox" name="cognitive[{{ $key }}]" value="1" {{ old("cognitive.$key") ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] my-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">9. Registro e análise do profissional</h2>
                                <p class="mt-1 text-sm text-[#66788A]">Registre as potencialidades, necessidades educacionais e observações identificadas durante a sondagem.</p>
                            </div>

                            <div class="space-y-5">

                                <div class="rounded-xl border border-[#E1E7EC] bg-white p-5">
                                    <label for="professional_potentialities" class="block text-sm font-semibold text-[#334E68] mb-2">Potencialidades do aluno</label>
                                    <textarea id="professional_potentialities" name="cognitive[professional_analysis][potentialities]" rows="4" class="w-full rounded-lg border border-[#D7DEE5] px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none" placeholder="Descreva as habilidades, interesses, facilidades e potencialidades observadas.">{{ old('cognitive.professional_analysis.potentialities') }}</textarea>
                                </div>

                                <div class="rounded-xl border border-[#E1E7EC] bg-white p-5">
                                    <h3 class="font-semibold text-[#102A43] mb-3">Necessidades educacionais específicas</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach ([
                                            'alternative_communication' => 'Comunicação alternativa',
                                            'curricular_adaptations' => 'Adaptações curriculares',
                                            'teaching_conditions' => 'Adaptações nas condições de ensino',
                                            'individual_support' => 'Apoio individualizado',
                                            'accessible_materials' => 'Materiais acessíveis',
                                            'assistive_technology' => 'Tecnologia assistiva'
                                        ] as $key => $label)
                                            <label class="assessment-check">
                                                <input type="checkbox" name="cognitive[professional_analysis][specific_needs][]" value="{{ $key }}" {{ in_array($key, old('cognitive.professional_analysis.specific_needs', [])) ? 'checked' : '' }}>
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="rounded-xl border border-[#E1E7EC] bg-white p-5">
                                    <h3 class="font-semibold text-[#102A43] mb-4">Aspectos observados na avaliação</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach ([
                                            'attention_concentration' => 'Atenção e concentração',
                                            'comprehension' => 'Compreensão',
                                            'memory' => 'Memória',
                                            'reading_writing' => 'Leitura e escrita',
                                            'logical_reasoning' => 'Raciocínio lógico',
                                            'communication' => 'Comunicação',
                                            'motor_coordination' => 'Coordenação motora',
                                            'autonomy' => 'Autonomia',
                                            'social_interaction' => 'Interação social'
                                        ] as $key => $label)
                                            <label class="assessment-check">
                                                <input type="checkbox" name="cognitive[professional_analysis][assessed_aspects][]" value="{{ $key }}" {{ in_array($key, old('cognitive.professional_analysis.assessed_aspects', [])) ? 'checked' : '' }}>
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="rounded-xl border border-[#E1E7EC] bg-white p-5">
                                    <label for="proposed_adaptations" class="block text-sm font-semibold text-[#334E68] mb-2">Adaptações e estratégias propostas pelo profissional</label>
                                    <textarea id="proposed_adaptations" name="cognitive[professional_analysis][proposed_adaptations]" rows="5" class="w-full rounded-lg border border-[#D7DEE5] px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none" placeholder="Descreva as adaptações, estratégias e recursos indicados.">{{ old('cognitive.professional_analysis.proposed_adaptations') }}</textarea>
                                </div>

                            </div>
                        </section>

                        <div class="h-px bg-[#DCE7E1] my-8"></div>

                        <section class="mb-8">
                            <div class="mb-5">
                                <h2 class="text-lg md:text-xl font-bold text-[#102A43]">10. Avaliação — Registro individual dos avanços e das necessidades de apoio</h2>
                                <p class="mt-1 text-sm text-[#66788A]">Registre as adequações realizadas e as áreas em que o aluno necessita de apoio.</p>
                            </div>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5 mb-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Tipos de adequação</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach ([
                                        'curriculum' => 'Adequação curricular',
                                        'objectives' => 'Adequação dos objetivos',
                                        'contents' => 'Adequação dos conteúdos',
                                        'activities' => 'Adequação das atividades',
                                        'time' => 'Adequação do tempo',
                                        'methodology' => 'Adequação da metodologia',
                                        'materials' => 'Adequação dos materiais',
                                        'communication' => 'Adequação da comunicação',
                                        'space' => 'Adequação do espaço',
                                        'evaluation' => 'Adequação da avaliação'
                                    ] as $key => $label)
                                        <label class="assessment-check">
                                            <input type="checkbox" name="cognitive[professional_analysis][adjustment_types][]" value="{{ $key }}" {{ in_array($key, old('cognitive.professional_analysis.adjustment_types', [])) ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5 mb-5">
                                <h3 class="font-semibold text-[#102A43] mb-4">Áreas que necessitam de apoio</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach ([
                                        'communication_support' => 'Comunicação',
                                        'learning_support' => 'Aprendizagem',
                                        'cognitive_support' => 'Desenvolvimento cognitivo',
                                        'motor_support' => 'Desenvolvimento motor',
                                        'social_support' => 'Interação social',
                                        'emotional_support' => 'Aspectos emocionais',
                                        'autonomy_support' => 'Autonomia e vida diária',
                                        'accessibility_support' => 'Acessibilidade e participação'
                                    ] as $key => $label)
                                        <label class="assessment-check">
                                            <input type="checkbox" name="cognitive[professional_analysis][support_areas][]" value="{{ $key }}" {{ in_array($key, old('cognitive.professional_analysis.support_areas', [])) ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5 mb-5">
                                <label for="individual_progress" class="block text-sm font-semibold text-[#334E68] mb-2">Registro dos avanços e das necessidades de apoio</label>
                                <textarea id="individual_progress" name="cognitive[professional_analysis][individual_progress]" rows="5" class="w-full rounded-lg border border-[#D7DEE5] px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none" placeholder="Registre os avanços observados, as dificuldades e os apoios necessários.">{{ old('cognitive.professional_analysis.individual_progress') }}</textarea>
                            </div>

                            <div class="rounded-xl border border-[#E1E7EC] bg-white p-5">
                                <h3 class="font-semibold text-[#102A43] mb-3">Declaração</h3>
                                <p class="text-sm text-[#66788A] mb-4">Declaro que as informações registradas correspondem às observações realizadas durante o processo de sondagem diagnóstica.</p>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label for="professional_name" class="block text-sm font-semibold text-[#334E68] mb-2">Profissional responsável</label>
                                        <input type="text" id="professional_name" name="cognitive[professional_analysis][professional_name]" value="{{ old('cognitive.professional_analysis.professional_name') }}" maxlength="255" class="w-full rounded-lg border border-[#D7DEE5] px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                    </div>

                                    <div>
                                        <label for="professional_role" class="block text-sm font-semibold text-[#334E68] mb-2">Cargo/Função</label>
                                        <input type="text" id="professional_role" name="cognitive[professional_analysis][professional_role]" value="{{ old('cognitive.professional_analysis.professional_role') }}" maxlength="255" class="w-full rounded-lg border border-[#D7DEE5] px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                    </div>

                                    <div>
                                        <label for="responsible_name" class="block text-sm font-semibold text-[#334E68] mb-2">Responsável pelo aluno</label>
                                        <input type="text" id="responsible_name" name="cognitive[professional_analysis][responsible_name]" value="{{ old('cognitive.professional_analysis.responsible_name') }}" maxlength="255" class="w-full rounded-lg border border-[#D7DEE5] px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                    </div>

                                    <div>
                                        <label for="signature_date" class="block text-sm font-semibold text-[#334E68] mb-2">Data</label>
                                        <input type="text" id="signature_date" name="cognitive[professional_analysis][signature_date]" value="{{ old('cognitive.professional_analysis.signature_date') }}" placeholder="dd/mm/aaaa" maxlength="10" inputmode="numeric" oninput="formatarData(this)" class="w-full rounded-lg border border-[#D7DEE5] px-3 py-2.5 text-[#243B53] focus:border-[#3B7D5A] focus:ring-2 focus:ring-[#3B7D5A]/10 outline-none">
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t border-[#DCE7E1]">
                            <a href="{{ route('diagnostic-assessments.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#D7DEE5] bg-white px-6 py-2.5 font-semibold text-[#334E68] hover:bg-[#F4F6F8] transition">
                                Cancelar
                            </a>

                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#3B7D5A] px-7 py-2.5 font-semibold text-white hover:bg-[#2F684A] transition shadow-sm">
                                Adicionar Sondagem
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        body {
            background-color: #EAF3ED !important;
        }

        .assessment-check,
        .assessment-radio {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            color: #334E68;
            font-size: 14px;
            line-height: 1.5;
            cursor: pointer;
            transition: background-color .2s ease, border-color .2s ease;
        }

        .assessment-check:hover,
        .assessment-radio:hover {
            background-color: #F8FAFB;
            border-color: #DCE7E1;
        }

        .assessment-check input,
        .assessment-radio input {
            margin-top: 3px;
            flex-shrink: 0;
            accent-color: #3B7D5A;
            width: 16px;
            height: 16px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            border-color: #3B7D5A !important;
            box-shadow: 0 0 0 3px rgba(59, 125, 90, 0.10) !important;
        }

        .assessment-check:has(input:checked),
        .assessment-radio:has(input:checked) {
            background-color: #EDF5F0;
            border-color: #CFE1D6;
            color: #2F684A;
        }

        .assessment-check:has(input:checked) span,
        .assessment-radio:has(input:checked) span {
            color: #2F684A;
            font-weight: 600;
        }

        button[type="submit"] {
            background-color: #3B7D5A !important;
            border-color: #3B7D5A !important;
            color: #FFFFFF !important;
        }

        button[type="submit"]:hover {
            background-color: #2F684A !important;
            border-color: #2F684A !important;
        }

        a[href*="diagnostic-assessments.index"] {
            background-color: #FFFFFF;
            border-color: #D7DEE5;
        }

        @media (max-width: 640px) {
            .assessment-check,
            .assessment-radio {
                padding: 9px 10px;
            }
        }

        .dark .diagnostic-create-page {
            background: #0F2018 !important;
            color: #D1DBD3 !important;
        }

        .dark .diagnostic-create-page .bg-white {
            background: #14271E !important;
            border-color: #294236 !important;
        }

        .dark .diagnostic-create-page h1,
        .dark .diagnostic-create-page h2,
        .dark .diagnostic-create-page h3,
        .dark .diagnostic-create-page label,
        .dark .diagnostic-create-page p {
            color: #D1DBD3 !important;
        }

        .dark .diagnostic-create-page input,
        .dark .diagnostic-create-page textarea,
        .dark .diagnostic-create-page select {
            background: #0F2018 !important;
            color: #D1DBD3 !important;
            border-color: #294236 !important;
        }

        .dark .diagnostic-create-page input::placeholder,
        .dark .diagnostic-create-page textarea::placeholder {
            color: #91A197 !important;
        }

        .dark .diagnostic-create-page input:focus,
        .dark .diagnostic-create-page textarea:focus,
        .dark .diagnostic-create-page select:focus {
            border-color: #76B58F !important;
            box-shadow: 0 0 0 3px rgba(118,181,143,.16) !important;
        }

        .dark .diagnostic-create-page .bg-\[\#EDF5F0\] {
            background: #1A3025 !important;
        }

        .dark .diagnostic-create-page .border-\[\#E1E7EC\],
        .dark .diagnostic-create-page .border-\[\#DCE7E1\] {
            border-color: #294236 !important;
        }

        .dark .diagnostic-create-page .assessment-check:has(input:checked),
        .dark .diagnostic-create-page .assessment-radio:has(input:checked) {
            background: #20392C !important;
            border-color: #3A8060 !important;
        }

        .dark .diagnostic-create-page a[href*="diagnostic-assessments.index"] {
            background: #1A3025 !important;
            border-color: #294236 !important;
            color: #D1DBD3 !important;
        }

        .dark .diagnostic-create-page button[type="submit"] {
            background: #3A8060 !important;
            border-color: #3A8060 !important;
        }

        .dark .diagnostic-create-page button[type="submit"]:hover {
            background: #4A9A75 !important;
            border-color: #4A9A75 !important;
        }
    </style>

    <script>
        function formatarData(input) {
            if (!input) {
                return;
            }

            let valor = input.value.replace(/\D/g, '');
            valor = valor.substring(0, 8);

            if (valor.length >= 5) {
                input.value = valor.substring(0, 2) + '/' + valor.substring(2, 4) + '/' + valor.substring(4);
            } else if (valor.length >= 3) {
                input.value = valor.substring(0, 2) + '/' + valor.substring(2);
            } else {
                input.value = valor;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const dateInput = document.getElementById('date');

            if (dateInput && dateInput.value) {
                formatarData(dateInput);
            }

            const signatureDate = document.getElementById('signature_date');

            if (signatureDate && signatureDate.value) {
                formatarData(signatureDate);
            }
        });
    </script>

</x-app-layout>