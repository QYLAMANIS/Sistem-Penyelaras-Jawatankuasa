<?php
// app/Helpers/helpers.php

use Carbon\Carbon;

if (!function_exists('formatAgendaDate')) {
    function formatAgendaDate($date)
    {
        if (!$date) return '-';
        return Carbon::parse($date)->format('d F Y');
    }
}

if (!function_exists('statusBadge')) {
    function statusBadge($status)
    {
        $colors = [
            'draft' => 'warning',
            'published' => 'success',
            'archived' => 'secondary'
        ];
        
        $color = $colors[$status] ?? 'secondary';
        return "<span class='badge bg-{$color}'>" . ucfirst($status) . "</span>";
    }
}

if (!function_exists('getStatuses')) {
    function getStatuses()
    {
        return ['draft', 'published', 'archived'];
    }
}

if (!function_exists('getDepartments')) {
    function getDepartments()
    {
        return [
            'JKP' => 'Jabatan Kejuruteraan Perisian',
            'JMM' => 'Jabatan Multimedia',
            'JKM&TW' => 'Jabatan Keselamatan Maklumat & Teknologi Web'
        ];
    }
}