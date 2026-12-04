@php
    /*
     * TIMBRE POR IMAGENS (somente PDF da ata)
     * Quando a view envia o atributo "ata", usa as imagens de public/img
     * (cabeçalho e rodapé da APAE) em TODAS as páginas.
     * Os demais PDFs continuam com o cabeçalho antigo, sem alteração.
     */
    $usaTimbreImagens = isset($ata) || isset($timbreImagens);

    if ($usaTimbreImagens) {
        $arquivosCabecalho = glob(public_path('img/apae-cabecalh*')) ?: [];
        $arquivosRodape = glob(public_path('img/apae-rodape*')) ?: [];

        $caminhoCabecalho = !empty($arquivosCabecalho) ? $arquivosCabecalho[0] : null;
        $caminhoRodape = !empty($arquivosRodape) ? $arquivosRodape[0] : null;

        // Paisagem: atributo "landscape" ou "withFooterLandscape" enviado pela view
        $paisagem = isset($landscape) || isset($withFooterLandscape);

        // Medidas em pt (A4 retrato = 595.28 x 841.89; paisagem = 841.89 x 595.28)
        $larguraPagina = $paisagem ? 841.89 : 595.28;
        $margemLateral = 28;
        $larguraUtil = $larguraPagina - (2 * $margemLateral);
        $folgaBorda = $paisagem ? 10 : 14;
        $folgaConteudo = $paisagem ? 6 : 8;

        $dimCabecalho = $caminhoCabecalho ? @getimagesize($caminhoCabecalho) : false;
        $dimRodape = $caminhoRodape ? @getimagesize($caminhoRodape) : false;

        // Altura proporcional à largura útil (sem distorcer)
        $alturaCabecalho = ($dimCabecalho && $dimCabecalho[0] > 0)
            ? round($larguraUtil * $dimCabecalho[1] / $dimCabecalho[0], 2)
            : 0;

        $alturaRodape = ($dimRodape && $dimRodape[0] > 0)
            ? round($larguraUtil * $dimRodape[1] / $dimRodape[0], 2)
            : 0;

        $larguraCabecalho = $larguraUtil;
        $larguraRodape = $larguraUtil;

        // Em paisagem a altura da página é pequena: limita a altura das imagens
        // (a largura diminui na mesma proporção, sem distorcer).
        $alturaMaxCabecalho = 72;
        $alturaMaxRodape = 28;

        // true  = imagens ocupam toda a largura útil (ficam mais altas em paisagem)
        // false = imagens limitadas em altura (ficam menores e centralizadas)
        $larguraTotalPaisagem = true;

        if ($paisagem && !$larguraTotalPaisagem && $alturaCabecalho > $alturaMaxCabecalho) {
            $larguraCabecalho = round($larguraUtil * $alturaMaxCabecalho / $alturaCabecalho, 2);
            $alturaCabecalho = $alturaMaxCabecalho;
        }

        if ($paisagem && !$larguraTotalPaisagem && $alturaRodape > $alturaMaxRodape) {
            $larguraRodape = round($larguraUtil * $alturaMaxRodape / $alturaRodape, 2);
            $alturaRodape = $alturaMaxRodape;
        }

        $margemSuperior = $folgaBorda + $alturaCabecalho + $folgaConteudo;
        $margemInferior = $folgaBorda + $alturaRodape + $folgaConteudo;

        $fmt = function ($valor) {
            return number_format($valor, 2, '.', '');
        };
    }
@endphp
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{$title ?? 'PDF'}}</title>
    
    {{-- 
    O css externo não funciona, apenas o inline ou o interno. É preciso adicionar pelo controller caso queira usar o externo.
    CSS usado: <link rel="stylesheet" href="{{asset('css/export.css')}}">
    --}}
</head>

<body>

@if ($usaTimbreImagens)

    <style>
        @page {
            {!! $paisagem ? 'size: A4 landscape;' : '' !!}
            margin: {{ $fmt($margemSuperior) }}pt {{ $margemLateral }}pt {{ $fmt($margemInferior) }}pt {{ $margemLateral }}pt;
        }

        body {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .apae-doc-header {
            position: fixed;
            top: -{{ $fmt($alturaCabecalho + $folgaConteudo) }}pt;
            left: 0;
            right: 0;
            width: {{ $fmt($larguraUtil) }}pt;
            height: {{ $fmt($alturaCabecalho) }}pt;
        }

        .apae-doc-footer {
            position: fixed;
            bottom: -{{ $fmt($alturaRodape + $folgaConteudo) }}pt;
            left: 0;
            right: 0;
            width: {{ $fmt($larguraUtil) }}pt;
            height: {{ $fmt($alturaRodape) }}pt;
        }

        .apae-doc-header img {
            display: block;
            margin: 0 0 0 {{ $fmt(($larguraUtil - $larguraCabecalho) / 2) }}pt;
            width: {{ $fmt($larguraCabecalho) }}pt;
            height: {{ $fmt($alturaCabecalho) }}pt;
        }

        .apae-doc-footer img {
            display: block;
            margin: 0 0 0 {{ $fmt(($larguraUtil - $larguraRodape) / 2) }}pt;
            width: {{ $fmt($larguraRodape) }}pt;
            height: {{ $fmt($alturaRodape) }}pt;
        }

        .apae-tipo-ata {
            text-align: right;
            margin: 0 0 8px 0;
        }

        .apae-tipo-fixo {
            position: fixed;
            top: -{{ $fmt($alturaCabecalho + $folgaConteudo) }}pt;
            right: 0;
            margin: 0;
        }

        .apae-tipo-ata span {
            display: inline-block;
            border: 1px solid #000;
            padding: 4px 14px;
            font-size: 12px;
            font-family: Arial, sans-serif;
            text-align: center;
        }
    </style>

    <div class="apae-doc-header">
        @if ($caminhoCabecalho)
            <img src="{{ $caminhoCabecalho }}" alt="Cabeçalho APAE Russas">
        @endif
    </div>

    <div class="apae-doc-footer">
        @if ($caminhoRodape)
            <img src="{{ $caminhoRodape }}" alt="Rodapé APAE Russas">
        @endif
    </div>

    @php
        $rotuloTipo = '';

        if (isset($ata)) {
            $rotuloTipo = $data->type_ata ?? '';
        } elseif ((isset($headerNew) || isset($headerOld)) && !isset($caeeHeader)) {
            if (isset($donation)) {
                $rotuloTipo = 'CONTRIBUIÇÃO';
            } elseif (isset($scfv)) {
                $rotuloTipo = 'SCFV';
            } else {
                $rotuloTipo = 'RELATÓRIO';
            }
        }
    @endphp

    @if (!empty($rotuloTipo))
        <div class="apae-tipo-ata {{ $paisagem ? 'apae-tipo-fixo' : '' }}">
            <span>{{ $rotuloTipo }}</span>
        </div>
    @endif

@else

<header>
    <style>
        /* ===========================
        TIMBRE APAE — ADAPTADO PARA PDF
        =========================== */

        .header-apae {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: nowrap;
            color: #0b5934;
            font-family: Arial, sans-serif;
            margin-bottom: 20px;
        }

        .logo-area img {
            width: 130px;
        }

        .text-area h1 {
            font-size: 16px;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }

        .text-area h2 {
            font-size: 12px;
            margin: 4px 0 8px;
            text-align: center;
        }

        .divider {
            width: 100%;
            height: 3px;
            background-color: #0b5934;
            border-radius: 4px;
            margin: 8px 0 10px;
        }

        .info-row {
            display: flex;
            gap: 25px;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .info-line {
            display: flex;
            flex: 1;
            gap: 6px;
        }

        .info-icon {
            font-weight: bold;
            font-size: 12px;
            padding-top: 1px;
        }
    </style>
    @if(isset($caeeHeader))
<style>
    header {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        right: auto !important;
        height: auto !important;
        margin-bottom: 20px !important;
    }

    .header-caee {
        display: table !important;
        width: 100% !important;
        table-layout: fixed !important;
        margin-bottom: 15px !important;
    }

    .header-caee .logo-area,
    .header-caee .text-area {
        display: table-cell !important;
        vertical-align: middle !important;
    }

    .header-caee .logo-area {
        width: 115px !important;
    }

    .header-caee .logo-area img {
        width: 105px !important;
    }

    .header-caee .text-area {
        padding-left: 12px !important;
    }

    .header-caee .text-area h1 {
        font-size: 13px !important;
        line-height: 1.3 !important;
    }

    .header-caee .text-area h2 {
        font-size: 10px !important;
        line-height: 1.3 !important;
    }

    .header-caee .info-row {
        display: block !important;
        font-size: 9px !important;
        margin-bottom: 4px !important;
    }

    .header-caee .info-line {
        display: inline-block !important;
        width: 48% !important;
        vertical-align: top !important;
    }

    .header-caee > div:last-child {
        display: none !important;
    }
</style>
@endif
    <div class="header-apae {{ isset($caeeHeader) ? 'header-caee' : '' }}" >

        <div class="logo-area">
            <img src="{{public_path('logo/logoTimbre.png')}}" alt="Logo APAE">
        </div>

        <div class="text-area">

            <h1>ASSOCIAÇÃO DE PAIS E AMIGOS DOS EXCEPCIONAIS DE RUSSAS - APAE RUSSAS</h1>
            <h2>CENTRO DE ATENDIMENTO EDUCACIONAL ESPECIALIZADO JOSÉ ALVES DOS SANTOS</h2>

            <div class="divider"></div>

            <div class="info-row">
                <div class="info-line">
                    <span class="info-icon">●</span>
                    <span><strong>CNPJ:</strong> 08.691.213/0001-19</span>
                </div>

                <div class="info-line">
                    <span class="info-icon">●</span>
                    <span><strong>LOCAL:</strong> Tv. Joaquim Félix, 340 - N. Sra de Fátima, Russas - CE</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-line">
                    <span class="info-icon">●</span>
                    <span><strong>E-MAIL:</strong> russas@apaece.org.br</span>
                </div>

                <div class="info-line">
                    <span class="info-icon">●</span>
                    <span><strong>FONE:</strong> (88) 2145-1829</span>
                </div>
            </div>

        </div>

        @if(isset($headerNew) || isset($headerOld))
        <div style="width:130px; text-align:right;">
            <p style="border:1px solid #000; padding:4px 0; font-size:12px; text-align:center;">
                @if (isset($ata))
                    {{$data->type_ata}}
                @elseif(isset($donation))
                    CONTRIBUIÇÃO
                @elseif(isset($scfv))
                    SCFV
                @else
                    RELATÓRIO
                @endif
            </p>
        </div>
        @endif

    </div>
</header>


    @if (isset($withFooterLandscape))
    <footer>
        <table>
            <tr style="font-size: 13px" class="font-arial">
                <td style="width:10%" class="center-text">
                    <strong>
                        REALIZAÇÃO PARCERIA/APOIO
                    </strong>
                </td>
                <td style="width:16%" class="center-image">
                    <img src="{{public_path('logo/logo-light.png')}}" alt="Logo" style="width: 110px; height: auto; margin-left: 10px">
                </td>
                <td style="width:40%" class="center-text">
                    <strong>
                        SUPERAR BARREIRAS PARA GARANTIR A INCLUSÃO
                    </strong>
                </td>
                <td style="width:5%"></td>
                <td style="width:25%;" class="center-text center-image">
                    <img src="{{public_path('logo/logo-russas.png')}}" alt="Logo" style="width: 130px; height: 50px;">
                    <hr style="margin-top: -3px; height: 1px; background-color: black; border: none;">
                    <p style="font-size: 10px"> Secretária do Trabalho e Assistência Social - SETAS </p>
                </td>
            </tr>
        </table>
    </footer>
    @endif

@endif

    {{$slot}}

</body>

</html>