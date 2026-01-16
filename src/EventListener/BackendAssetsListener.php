<?php

declare(strict_types=1);

namespace guycollegmbh\ContaoBllCaseBundle\EventListener;

class BackendAssetsListener
{
    public function __invoke(string $buffer, string $template): string
    {
        $css = '<link rel="stylesheet" href="files/assets/css/backend.css">';

        // CSS vor </head> einfügen
        $buffer = str_replace('</head>', $css . "\n</head>", $buffer);

        return $buffer;
    }
}
