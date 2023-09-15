<?php

declare(strict_types=1);

/*
 * This file is part of [package name].
 *
 * (c) John Doe
 *
 * @license LGPL-3.0-or-later
 */

namespace guycollegmbh\ContaoBllCaseBundle\Tests;

use guycollegmbh\ContaoBllCaseBundle\ContaoBllCaseBundle;
use PHPUnit\Framework\TestCase;

class ContaoBllCaseBundleTest extends TestCase
{
    public function testCanBeInstantiated(): void
    {
        $bundle = new ContaoBllCaseBundle();

        $this->assertInstanceOf('guycollegmbh\ContaoBllCaseBundle\ContaoBllCaseBundle', $bundle);
    }
}
