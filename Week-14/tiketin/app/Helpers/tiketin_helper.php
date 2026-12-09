<?php

function rupiah($amount): string
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

function tgl(?string $date, bool $withTime = false): string
{
    return $date ? date($withTime ? 'd M Y H:i' : 'd M Y', strtotime($date)) : '-';
}

function status_badge(?string $status): string
{
    $color = [
        'paid' => 'success', 'valid' => 'success', 'active' => 'success', 'published' => 'success', 'success' => 'success',
        'pending' => 'warning', 'draft' => 'secondary', 'used' => 'info',
        'expired' => 'secondary', 'archived' => 'secondary', 'inactive' => 'secondary',
    ][$status] ?? 'danger';

    return '<span class="badge text-bg-' . $color . ' text-capitalize">' . esc($status) . '</span>';
}

function poster_url(?string $poster): string
{
    return $poster ? base_url('uploads/posters/' . $poster) : base_url('assets/poster-placeholder.svg');
}

/** Available = quota - reserved - sold (PRD 8.4). */
function available(array $ticketCategory): int
{
    return max(0, $ticketCategory['quota'] - $ticketCategory['reserved_qty'] - $ticketCategory['sold_qty']);
}
