<?php

declare(strict_types=1);

namespace guycollegmbh\ContaoBllCaseBundle\EventListener;

class BackendAssetsListener
{
    public function __invoke(string $buffer, string $template): string
    {
        // CSS aus Bundle laden (bundles/contaobllcase/css/backend.css)
        $cssPath = 'bundles/contaobllcase/css/backend.css';

        if (strpos($buffer, $cssPath) === false) {
            $css = '<link rel="stylesheet" href="' . $cssPath . '">';
            $buffer = str_replace('</head>', $css . "\n</head>", $buffer);
        }

        return $buffer;
    }
}
