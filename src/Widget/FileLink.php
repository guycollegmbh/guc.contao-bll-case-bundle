<?php

/**
 * FileLink backend widget.
 *
 * @package    GUYCOLLE GmbH
 * @author     Patrick Grob <admin@guycolle.com>
 * @copyright  2021 GUYCOLLE gmbH. All rights reserved.
 * @license    LGPL-3.0 https://git.codehub.zone/guycolle.admin/contao-bll-case-bundle
 * @filesource
 */

namespace guycollegmbh\ContaoBllCaseBundle\Widget;

use Contao\StringUtil;
use Contao\Widget;

class FileLink extends Widget
{
    protected $blnSubmitInput = true;
    protected $blnForAttribute = true;
    protected $strTemplate = 'be_widget';

    public function generate(): string
    {
        return sprintf(
            '<a target="_blank" id="ctrl_%s" class="fileLink" href="%s">%s</a>',
            $this->id,
            StringUtil::specialchars($this->value),
            StringUtil::specialchars($this->value)
        );
    }
}