<x-app-layout>
    <div class="dp-page mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="dp-page-header">
            <div>
                <p class="dp-eyebrow">Atendimento · CAEE</p>
                <h1>Novo registro de desenvolvimento individual</h1>
                <p class="dp-description">Preencha a identificação do estudante e registre os aspectos observados durante a avaliação.</p>
            </div>
            <a href="{{ route('development-processes.index') }}" class="dp-button dp-button-secondary">Voltar para a lista</a>
        </div>

        <form action="{{ route('development-processes.store') }}" method="POST">
            @csrf
            @include('development_processes._form', ['submitLabel' => 'Salvar registro'])
        </form>
    </div>

    <style>
        .dp-page{--dp-green:#2f6b4f;--dp-dark:#23543e;--dp-cream:#f8f7f2;--dp-paper:#fffdf9;--dp-ink:#243129;--dp-muted:#718076;--dp-line:#e4e8e2;color:var(--dp-ink)}
        .dp-page-header{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:24px;padding:23px 25px;border:1px solid var(--dp-line);border-left:5px solid var(--dp-green);border-radius:16px;background:var(--dp-paper)}
        .dp-eyebrow{margin:0 0 7px;color:var(--dp-green);font-size:.73rem;font-weight:800;letter-spacing:.11em;text-transform:uppercase}
        .dp-page-header h1{margin:0;color:var(--dp-dark);font-size:clamp(1.35rem,2.5vw,1.8rem);font-weight:850;line-height:1.25}
        .dp-description{margin:8px 0 0;color:var(--dp-muted);font-size:.9rem;line-height:1.5}
        .dp-button{display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:10px 15px;border:1px solid transparent;border-radius:10px;font-size:.86rem;font-weight:750;text-decoration:none;white-space:nowrap;transition:background .15s,border-color .15s}
        .dp-button-secondary{border-color:#d7e1d8;background:#fff;color:#42564a}
        .dp-button-secondary:hover{background:#f1f5ef;border-color:#b8ccbd}
        @media(max-width:640px){.dp-page-header{align-items:stretch;flex-direction:column;padding:18px}.dp-page-header .dp-button{width:100%}}
    </style>
</x-app-layout>
