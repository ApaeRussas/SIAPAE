<x-app-layout>
    <div class="dp-index mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="dp-index-header">
            <div>
                <p class="dp-eyebrow">Atendimento · CAEE</p>
                <h1>Processo de Desenvolvimento Individual</h1>
                <p class="dp-description">Consulte, cadastre e acompanhe os registros individuais dos estudantes.</p>
            </div>
            <a href="{{ route('development-processes.create') }}" class="dp-add">+ Novo registro</a>
        </div>

        @if (session('success'))
            <div class="dp-success" role="status">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('development-processes.index') }}" class="dp-filter">
            <div class="dp-search-wrap">
                <label for="dp-search">Buscar estudante</label>
                <input id="dp-search" type="search" name="search" value="{{ $search }}" placeholder="Digite o nome do estudante...">
            </div>
            <button type="submit" class="dp-search-button">Buscar</button>
            @if ($search !== '')
                <a href="{{ route('development-processes.index') }}" class="dp-clear">Limpar busca</a>
            @endif
        </form>
        <section class="dp-table-card">
            <div class="dp-table-heading">
                <div>
                    <h2>Registros cadastrados</h2>
                    <p>Histórico de avaliações do CAEE</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="dp-table">
                    <thead>
                        <tr>
                            <th>Estudante</th>
                            <th>Data da avaliação</th>
                            <th>Responsável pelo registro</th>
                            <th class="dp-actions-heading">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($processes as $item)
                            <tr>
                                <td class="dp-student">{{ $item->student?->name ?? 'Estudante não encontrado' }}</td>
                                <td>{{ $item->evaluation_date?->format('d/m/Y') ?? 'Não informada' }}</td>
                                <td>{{ $item->user?->name ?? '—' }}</td>
                                <td>
                                    <div class="dp-row-actions">
                                        <a class="dp-view" href="{{ route('development-processes.show', $item) }}">Visualizar</a>
                                        <a class="dp-edit" href="{{ route('development-processes.edit', $item) }}">Editar</a>
                                        <form action="{{ route('development-processes.destroy', $item) }}" method="POST" onsubmit="return confirm('Deseja realmente excluir este registro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dp-delete" type="submit">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="dp-empty">Nenhum registro encontrado. Clique em “Novo registro” para começar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="dp-pagination">{{ $processes->links() }}</div>
        </section>
    </div>
    <style>
        .dp-index{--dp-green:#2f6b4f;--dp-dark:#23543e;--dp-green-soft:#e7f0e9;--dp-cream:#f8f7f2;--dp-paper:#fffdf9;--dp-ink:#243129;--dp-muted:#718076;--dp-line:#e4e8e2;color:var(--dp-ink)}
        .dp-index-header{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:22px;padding:24px 26px;border:1px solid var(--dp-line);border-left:5px solid var(--dp-green);border-radius:17px;background:var(--dp-paper)}
        .dp-eyebrow{margin:0 0 7px;color:var(--dp-green);font-size:.73rem;font-weight:850;letter-spacing:.11em;text-transform:uppercase}
        .dp-index-header h1{margin:0;color:var(--dp-dark);font-size:clamp(1.35rem,2.5vw,1.8rem);font-weight:850;line-height:1.25}
        .dp-description{margin:8px 0 0;color:var(--dp-muted);font-size:.9rem}
        .dp-add,.dp-search-button{display:inline-flex;align-items:center;justify-content:center;min-height:43px;padding:10px 16px;border:1px solid var(--dp-green);border-radius:10px;background:var(--dp-green);color:#fff;font-size:.87rem;font-weight:750;text-decoration:none;cursor:pointer;transition:background .15s}
        .dp-add:hover,.dp-search-button:hover{background:var(--dp-dark)}
        .dp-success{margin-bottom:18px;padding:14px 17px;border:1px solid #c9dfce;border-radius:11px;background:#edf6ee;color:#23543e;font-size:.9rem}
        .dp-filter{display:flex;align-items:flex-end;gap:11px;margin-bottom:20px;padding:17px;border:1px solid var(--dp-line);border-radius:14px;background:var(--dp-paper)}
        .dp-search-wrap{display:flex;flex:1;flex-direction:column;gap:6px;min-width:200px}
        .dp-search-wrap label{color:#42564a;font-size:.79rem;font-weight:750}
        .dp-search-wrap input{width:100%;min-height:43px;border:1px solid #d7e1d8;border-radius:9px;padding:9px 12px;background:#fff;color:var(--dp-ink);font:inherit;font-size:.9rem;outline:none}
        .dp-search-wrap input:focus{border-color:var(--dp-green);box-shadow:0 0 0 3px rgba(47,107,79,.1)}
        .dp-clear{padding:11px 8px;color:#52675a;font-size:.85rem;font-weight:700;text-decoration:none}
        .dp-table-card{overflow:hidden;border:1px solid var(--dp-line);border-radius:16px;background:var(--dp-paper);box-shadow:0 3px 14px rgba(36,49,41,.035)}
        .dp-table-heading{padding:19px 21px;border-bottom:1px solid var(--dp-line)}
        .dp-table-heading h2{margin:0;color:var(--dp-dark);font-size:1rem;font-weight:850}
        .dp-table-heading p{margin:4px 0 0;color:var(--dp-muted);font-size:.82rem}
        .dp-table{width:100%;border-collapse:collapse;font-size:.87rem}
        .dp-table th{padding:14px 18px;background:#f1f5ef;color:#42564a;font-size:.72rem;font-weight:850;letter-spacing:.045em;text-align:left;text-transform:uppercase;white-space:nowrap}
        .dp-table td{padding:16px 18px;border-top:1px solid #edf0eb;color:#59685e;vertical-align:middle}
        .dp-table tbody tr:hover{background:#f8faf6}
        .dp-table .dp-student{color:#243129;font-weight:750}
        .dp-actions-heading{text-align:right}
        .dp-row-actions{display:flex;justify-content:flex-end;align-items:center;gap:13px;white-space:nowrap}
        .dp-row-actions a,.dp-delete{padding:0;border:0;background:none;font-size:.82rem;font-weight:750;text-decoration:none;cursor:pointer}
        .dp-view,.dp-edit{color:var(--dp-green)}
        .dp-view:hover,.dp-edit:hover{color:var(--dp-dark);text-decoration:underline}
        .dp-delete{color:#b42318}
        .dp-delete:hover{text-decoration:underline}
        .dp-empty{padding:42px 18px!important;color:var(--dp-muted)!important;text-align:center}
        .dp-pagination{padding:15px 19px;border-top:1px solid var(--dp-line)}
        @media(max-width:700px){.dp-index-header{align-items:stretch;flex-direction:column;padding:19px}.dp-add{width:100%}.dp-filter{align-items:stretch;flex-direction:column}.dp-search-wrap{min-width:0}.dp-row-actions{justify-content:flex-start;gap:10px}.dp-table th,.dp-table td{padding:12px}}
    </style>
</x-app-layout>
