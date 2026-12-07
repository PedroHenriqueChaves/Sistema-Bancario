<?php declare(strict_types=1); ?>
@php
    $texto = substr($valor->formatar(), 3);
    $matriz = [
        '0' => ['01110', '10001', '10011', '10101', '11001', '10001', '01110'],
        '1' => ['00100', '01100', '00100', '00100', '00100', '00100', '01110'],
        '2' => ['01110', '10001', '00001', '00010', '00100', '01000', '11111'],
        '3' => ['11110', '00001', '00001', '01110', '00001', '00001', '11110'],
        '4' => ['00010', '00110', '01010', '10010', '11111', '00010', '00010'],
        '5' => ['11111', '10000', '10000', '11110', '00001', '00001', '11110'],
        '6' => ['01110', '10000', '10000', '11110', '10001', '10001', '01110'],
        '7' => ['11111', '00001', '00010', '00100', '01000', '01000', '01000'],
        '8' => ['01110', '10001', '10001', '01110', '10001', '10001', '01110'],
        '9' => ['01110', '10001', '10001', '01111', '00001', '00001', '01110'],
    ];
@endphp
<div class="block-amount" role="img" aria-label="{{ $valor->formatar() }}">
    <span class="block-currency" aria-hidden="true">R$</span>
    @foreach (str_split($texto) as $caractere)
        @if (isset($matriz[$caractere]))
            <svg class="block-digit" viewBox="0 0 36 48" aria-hidden="true" focusable="false">
                @foreach ($matriz[$caractere] as $linha => $pixels)
                    @foreach (str_split($pixels) as $coluna => $pixel)
                        @if ($pixel === '1')
                            <rect x="{{ 3 + $coluna * 6 }}" y="{{ 3 + $linha * 6 }}" width="4" height="4"></rect>
                        @endif
                    @endforeach
                @endforeach
            </svg>
        @else
            <span class="block-punctuation" aria-hidden="true">{{ $caractere }}</span>
        @endif
    @endforeach
</div>
