<?php 
/**
 * Backend end modules
 */

// WIDGET "FILELINK"
use guycollegmbh\ContaoBllCaseBundle\Widget\FileLink;
$GLOBALS['BE_FFL']['filelink'] = FileLink::class;

// WIDGET "CUSTOMFILETREE"
use guycollegmbh\ContaoBllCaseBundle\Widget\CustomFileTree;
$GLOBALS['BE_FFL']['customfiletree'] = CustomFileTree::class;






//CUSTOM CSS BACKEND
if (TL_MODE == 'BE')
{
    $GLOBALS['TL_CSS'][] = 'files/assets/css/backend.css';
//    $GLOBALS['TL_JAVASCRIPT'][] = 'files/layout/js/backend.js';
} 