<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'bmkg' => [
        'api_key' => env('BMKG_API_KEY'),
        'base_url' => env('BMKG_API_URL', 'https://api.bmkg.go.id'),
        // Kode wilayah adm4 default: Kel. Mauliru, Kec. Kambera, Kab. Sumba Timur, NTT
        // (lokasi Stasiun Meteorologi Umbu Mehang Kunda, Waingapu)
        'default_adm4' => env('BMKG_DEFAULT_ADM4', '53.11.16.1004'),
        // Kabupaten yang wilayahnya bisa dipilih pengunjung (bmkg:sync-wilayah):
        // Sumba Timur, Sumba Barat, Sumba Tengah, Sumba Barat Daya
        'wilayah_adm2' => ['53.11', '53.12', '53.17', '53.18'],
        // Bandara yang ditampilkan di widget cuaca bandara (urutan = urutan tab)
        'bandara' => [
            'WATU' => 'Umbu Mehang Kunda, Waingapu',
            'WATK' => 'Tambolaka',
        ],
        // Peringatan dini (nowcasting): provinsi dicocokkan dari judul, lalu isinya harus menyebut kata ini
        'provinsi' => 'Nusa Tenggara Timur',
        'kata_kunci_wilayah' => 'Sumba',
    ],

];
