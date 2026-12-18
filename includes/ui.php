<?php
function status_badge(string $status): string
{
    $map = [
        'ABERTA' => ['success', 'Aberta'],
        'LOTADA' => ['warning', 'Lotada'],
        'CANCELADA' => ['danger', 'Cancelada'],
        'FINALIZADA' => ['muted', 'Finalizada'],
        'PRE_RESERVA' => ['warning', 'Pré-reserva'],
        'CONFIRMADA' => ['info', 'Confirmada'],
        'PAGA' => ['success', 'Paga'],
        'NOVO' => ['warning', 'Novo'],
        'EM_ATENDIMENTO' => ['info', 'Em atendimento'],
        'CONVERTIDO' => ['success', 'Convertido'],
        'PERDIDO' => ['danger', 'Perdido'],
    ];
    [$class, $label] = $map[$status] ?? ['muted', $status];
    return '<span class="badge ' . e($class) . '">' . e($label) . '</span>';
}

function money_to_float($value): float
{
    if (is_float($value) || is_int($value)) {
        return (float) $value;
    }
    $value = trim((string) $value);
    if ($value === '') {
        return 0.0;
    }
    $value = str_replace(['R$', ' ', '.'], '', $value);
    $value = str_replace(',', '.', $value);
    return (float) $value;
}
