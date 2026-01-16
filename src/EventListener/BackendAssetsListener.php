<?php

declare(strict_types=1);

namespace guycollegmbh\ContaoBllCaseBundle\EventListener;

class BackendAssetsListener
{
    public function __invoke(string $buffer, string $template): string
    {
        // Nur einfügen wenn CSS noch nicht geladen
        if (strpos($buffer, 'files/assets/css/backend.css') === false) {
            $css = '<link rel="stylesheet" href="files/assets/css/backend.css">';
            $buffer = str_replace('</head>', $css . "\n</head>", $buffer);
        }

        return $buffer;
    }
}
