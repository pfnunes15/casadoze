<?php
declare(strict_types=1);

/**
 * The stylesheets the backoffice loads when it draws a block.
 *
 * The same list as views/layouts/public.php, and it has to stay the same
 * list: the page editor is only worth having because what it shows is what
 * the site shows, and a stylesheet missing here is a block the editor draws
 * unstyled. Without this file the package would load its own default three —
 * brand.css, main.css and site.css — two of which this site does not have.
 */
return [
    'stylesheets' => [
        'css/main.css',
    ],
    /* E os guiões que animam o conteúdo. Sem eles o editor mostrava o estado
       de recurso: os diapositivos em fila, os separadores todos abertos, o
       menu todo empilhado. Os dois que o site carrega: nenhum deles é moldura. */
    'scripts' => [
        'js/arte-produtos.js',
        'js/site.js',
    ],
];
