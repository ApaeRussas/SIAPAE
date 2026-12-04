<x-app-layout>

    @php
        $headerFiles = glob(public_path('img/apae-cabecalh*')) ?: [];
        $footerFiles = glob(public_path('img/apae-rodape*')) ?: [];

        $headerImage = !empty($headerFiles)
            ? asset('img/' . basename($headerFiles[0]))
            : null;

        $footerImage = !empty($footerFiles)
            ? asset('img/' . basename($footerFiles[0]))
            : null;

        $tagCabecalho = $headerImage
            ? '<img class="print-img" src="' . e($headerImage) . '" alt="Cabeçalho APAE Russas" loading="eager">'
            : '';

        $tagRodape = $footerImage
            ? '<img class="print-img" src="' . e($footerImage) . '" alt="Rodapé APAE Russas" loading="eager">'
            : '';

        $tagEspacoCabecalho = $headerImage
            ? '<img class="print-spacer-img" src="' . e($headerImage) . '" alt="" aria-hidden="true" loading="eager">'
            : '';

        $tagEspacoRodape = $footerImage
            ? '<img class="print-spacer-img" src="' . e($footerImage) . '" alt="" aria-hidden="true" loading="eager">'
            : '';
    @endphp

    <div id="print-root">

        <div class="print-header">{!! $tagCabecalho !!}</div>

        <div class="print-footer">{!! $tagRodape !!}</div>

        <table class="print-layout">
            <thead>
                <tr>
                    <td class="print-spacer-top">{!! $tagEspacoCabecalho !!}</td>
                </tr>
            </thead>

            <tfoot>
                <tr>
                    <td class="print-spacer-bottom">{!! $tagEspacoRodape !!}</td>
                </tr>
            </tfoot>

            <tbody>
                <tr>
                    <td>

    <div id="ata-print">

    <div
        class="
            [&_.bg-blue-50]:!bg-[#E7F0E9]
            [&_.bg-blue-100]:!bg-[#E7F0E9]
            [&_.bg-blue-200]:!bg-[#D5E5D9]
            [&_.bg-blue-300]:!bg-[#B8CCBD]
            [&_.bg-blue-400]:!bg-[#6F9B80]
            [&_.bg-blue-500]:!bg-[#2F6B4F]
            [&_.bg-blue-600]:!bg-[#2F6B4F]
            [&_.bg-blue-700]:!bg-[#23543E]
            [&_.text-blue-400]:!text-[#6F9B80]
            [&_.text-blue-500]:!text-[#2F6B4F]
            [&_.text-blue-600]:!text-[#2F6B4F]
            [&_.text-blue-700]:!text-[#23543E]
            [&_.border-blue-400]:!border-[#6F9B80]
            [&_.border-blue-500]:!border-[#2F6B4F]
            [&_.border-blue-600]:!border-[#2F6B4F]
            [&_.border-blue-700]:!border-[#23543E]
            [&_.hover\:bg-blue-500:hover]:!bg-[#2F6B4F]
            [&_.hover\:bg-blue-600:hover]:!bg-[#23543E]
            [&_.hover\:bg-blue-700:hover]:!bg-[#23543E]
            [&_.hover\:text-blue-500:hover]:!text-[#2F6B4F]
            [&_.hover\:text-blue-600:hover]:!text-[#2F6B4F]
        "
    >

        <x-table-show
            :title="'Ata de Reunião'"
            :elementShow="$record"
            :labelsVariables="[
                ['Cabeçalho da Ata', 'title_header', 'text'],
                ['Data da Ata', 'date', 'date'],
                ['Redação da Reunião', 'text', 'textarea'],
                ['Tipo de Ata', 'type_ata', 'text'],
                ['Assinaturas Especiais', 'special_signatures', 'textarea'],
                ['Número de Assinaturas Comuns', 'number_signatures', 'number'],
                ['Cabeçalho da Frequência da Reunião', 'title_frequency', 'text'],
                ['Frequência dos Pais', 'relatives_frequencies', 'textarea'],
            ]"
            exportPdf
            filePath="file/record/"
            actionRoute="record"
        >

        </x-table-show>

    </div>

    </div>

                    </td>
                </tr>
            </tbody>
        </table>

    </div>

    <style>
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
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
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

            #ata-print {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
            }

            #ata-print * {
                box-shadow: none !important;
                overflow: visible !important;
                overflow-wrap: anywhere;
            }

            #ata-print [class*="min-h-"] {
                min-height: 0 !important;
            }

            #ata-print [class*="max-w-"] {
                max-width: none !important;
            }

            #ata-print .sticky {
                position: static !important;
            }

            #ata-print textarea {
                field-sizing: content;
                height: auto !important;
                resize: none !important;
            }

            #ata-print h1,
            #ata-print h2,
            #ata-print h3,
            #ata-print h4 {
                break-after: avoid;
                page-break-after: avoid;
            }

            #ata-print tr,
            #ata-print img {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            #ata-print a,
            #ata-print button,
            #ata-print [type="button"],
            #ata-print [type="submit"] {
                display: none !important;
            }
        }
    </style>

    <script>
        function prepararImpressaoAta() {
            var raiz = document.getElementById('print-root');

            if (!raiz || document.documentElement.classList.contains('imprimindo-ata')) {
                return;
            }

            document.documentElement.classList.add('imprimindo-ata');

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

        function restaurarImpressaoAta() {
            document.querySelectorAll('.print-ancestor').forEach(function (el) {
                el.classList.remove('print-ancestor');
            });

            document.querySelectorAll('.print-hide').forEach(function (el) {
                el.classList.remove('print-hide');
            });

            document.documentElement.classList.remove('imprimindo-ata');
        }

        window.addEventListener('beforeprint', prepararImpressaoAta);
        window.addEventListener('afterprint', restaurarImpressaoAta);

        function imprimirAta() {
            var imagens = Array.prototype.slice.call(
                document.querySelectorAll('#print-root .print-header img, #print-root .print-footer img, #print-root .print-spacer-img')
            );

            if (!document.querySelector('.print-header img') || !document.querySelector('.print-footer img')) {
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