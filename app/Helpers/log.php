<?php

if(!function_exists('translate_log_event')) {
    function translate_log_event($event) {
        return match ($event) {
            'created' => 'dibuat',
            'updated' => 'diubah',
            'deleted' => 'dihapus',
            'restored' => 'dikembalikan'
        };
    }
}
