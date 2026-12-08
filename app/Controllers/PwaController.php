<?php

namespace App\Controllers;

class PwaController extends BaseController
{
    public function manifest()
    {
        $baseUrl = rtrim(base_url(), '/') . '/';

        $manifest = [
            'name'             => 'Pembukuan Agen BRILink',
            'short_name'       => 'BRILink Kas',
            'description'      => 'Sistem Pembukuan Harian, Kas Laci, Rekening & Piutang Agen BRILink',
            'start_url'        => $baseUrl,
            'scope'            => $baseUrl,
            'display'          => 'standalone',
            'orientation'      => 'portrait',
            'background_color' => '#172554',
            'theme_color'      => '#1e3a8a',
            'icons'            => [
                [
                    'src'     => $baseUrl . 'icons/icon-192.png',
                    'sizes'   => '192x192',
                    'type'    => 'image/png',
                    'purpose' => 'any maskable',
                ],
                [
                    'src'     => $baseUrl . 'icons/icon-512.png',
                    'sizes'   => '512x512',
                    'type'    => 'image/png',
                    'purpose' => 'any maskable',
                ],
            ],
            'shortcuts'        => [
                [
                    'name'       => 'Input Transaksi',
                    'short_name' => 'Input',
                    'url'        => $baseUrl . 'transaksi/input',
                    'icons'      => [['src' => $baseUrl . 'icons/icon-192.png', 'sizes' => '192x192']],
                ],
                [
                    'name'       => 'Catatan Piutang',
                    'short_name' => 'Piutang',
                    'url'        => $baseUrl . 'piutang',
                    'icons'      => [['src' => $baseUrl . 'icons/icon-192.png', 'sizes' => '192x192']],
                ],
                [
                    'name'       => 'Laporan',
                    'short_name' => 'Laporan',
                    'url'        => $baseUrl . 'laporan',
                    'icons'      => [['src' => $baseUrl . 'icons/icon-192.png', 'sizes' => '192x192']],
                ],
            ],
        ];

        return $this->response
            ->setHeader('Content-Type', 'application/manifest+json')
            ->setJSON($manifest);
    }
}
