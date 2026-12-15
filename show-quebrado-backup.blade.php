            .dp-section-title {
                margin-bottom: 8px;
                border-color: #aaa !important;
                font-size: 10pt;
            }

            .dp-table {
                font-size: 8pt;
            }

            .dp-table th,
            .dp-table td {
                padding: 6px;
                border: 1px solid #888 !important;
            }

            .dp-table th {
                background: #eee !important;
                color: #000 !important;
            }

            .dp-question-column {
                width: 68%;
            }

            .dp-question,
            .dp-answer {
                font-weight: 400 !important;
            }

            .dp-subheading {
                background: #e7f0e9 !important;
                color: #23543e !important;
                font-weight: 700 !important;
            }

            .dp-empty {
                color: #555 !important;
            }

            .dp-signatures {
                margin-top: 20px;
                padding: 20px 10px 10px;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .dp-signature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 45px;
                padding-top: 20px;
            }

            .dp-signature-line {
                background: #000 !important;
            }

            .dp-motto {
                margin-top: 24px;
            }
        }
    </style>

    <script>
        /*
         * Prepara a página para impressão: remove do fluxo tudo que não faz parte
         * do documento (menu lateral, barra do topo etc.) e neutraliza estilos dos
         * ancestrais que quebram "position: fixed" e a paginação.
         * Tudo é revertido após a impressão, então a tela não é alterada.
         */
        function prepararImpressaoDocumento() {
            var raiz = document.getElementById('print-root');

            if (!raiz || document.documentElement.classList.contains('imprimindo-documento')) {
                return;
            }

            document.documentElement.classList.add('imprimindo-documento');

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

        function restaurarImpressaoDocumento() {
            document.querySelectorAll('.print-ancestor').forEach(function (el) {
                el.classList.remove('print-ancestor');
            });

            document.querySelectorAll('.print-hide').forEach(function (el) {
                el.classList.remove('print-hide');
            });

            document.documentElement.classList.remove('imprimindo-documento');
        }

        window.addEventListener('beforeprint', prepararImpressaoDocumento);
        window.addEventListener('afterprint', restaurarImpressaoDocumento);
    </script>
</x-app-layout>