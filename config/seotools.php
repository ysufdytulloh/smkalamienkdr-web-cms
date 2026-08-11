<?php

/**
 * @see https://github.com/artesaos/seotools
 */

return [
    'inertia' => env('SEO_TOOLS_INERTIA', false),
    'meta' => [
        /*
         * The default configurations to be used by the meta generator.
         */
        'defaults' => [
            'title' => 'SMK Al-Amien Kediri',
            'titleBefore' => false,
            'description' => 'Sekolah menengah kejuruan dengan enam kompetensi keahlian, kelas industri, dan bimbingan sampai terserap kerja.',
            'separator' => ' | ',
            'keywords' => ['SMK Al-Amien', 'SMK Kediri', 'sekolah kejuruan', 'SPMB', 'PPDB Kediri'],
            'canonical' => 'current',
            'robots' => 'all',
        ],
        /*
         * Webmaster tags are always added.
         */
        'webmaster_tags' => [
            'google' => null,
            'bing' => null,
            'alexa' => null,
            'pinterest' => null,
            'yandex' => null,
            'norton' => null,
        ],

        'add_notranslate_class' => false,
    ],
    'opengraph' => [
        /*
         * The default configurations to be used by the opengraph generator.
         */
        'defaults' => [
            'title' => 'SMK Al-Amien Kediri',
            'description' => 'Sekolah menengah kejuruan dengan enam kompetensi keahlian, kelas industri, dan bimbingan sampai terserap kerja.',
            'url' => null,
            'type' => 'website',
            'site_name' => 'SMK Al-Amien Kediri',
            'images' => [],
        ],
    ],
    'twitter' => [
        /*
         * The default values to be used by the twitter cards generator.
         */
        'defaults' => [
            // 'card'        => 'summary',
            // 'site'        => '@LuizVinicius73',
        ],
    ],
    'json-ld' => [
        /*
         * The default configurations to be used by the json-ld generator.
         */
        'defaults' => [
            'title' => 'SMK Al-Amien Kediri',
            'description' => 'Sekolah menengah kejuruan dengan enam kompetensi keahlian, kelas industri, dan bimbingan sampai terserap kerja.',
            'url' => 'current',
            'type' => 'WebPage',
            'images' => [],
        ],
    ],
];
