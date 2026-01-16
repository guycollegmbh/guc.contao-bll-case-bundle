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

$GLOBALS['BE_MOD']['BLL']['bllcase'] = array(
	'tables' => array('tl_bllcase'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);


$GLOBALS['BE_MOD']['BLL']['bllcomapny'] = array(
	'tables' => array('tl_bllcompany'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['request'] = array(
	'tables' => array('tl_bllrequest'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['permittype'] = array(
	'tables' => array('tl_bllpermittype'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['servicetobeprovided'] = array(
	'tables' => array('tl_bllservicetobeprovided'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['billingentity'] = array(
	'tables' => array('tl_bllbillingentity'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['projectgroupname'] = array(
	'tables' => array('tl_bllprojectgroupname'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

/*
// HILFSTABELLEN
$GLOBALS['BE_MOD']['BLL']['bllapplicationstatus'] = array(
	'tables' => array('tl_bllapplicationstatus'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['bllassigneestatus'] = array(
	'tables' => array('tl_bllassigneestatus'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['bllcomapny'] = array(
	'tables' => array('tl_bllcompany'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['bllreligion'] = array(
	'tables' => array('tl_bllreligion'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['bllyesno'] = array(
	'tables' => array('tl_bllyesno'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['martialstatus'] = array(
	'tables' => array('tl_bllmartialstatus'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['canton'] = array(
	'tables' => array('tl_bllcanton'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['clientgroupname'] = array(
	'tables' => array('tl_bllclientgroupname'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['projectgroupname'] = array(
	'tables' => array('tl_bllprojectgroupname'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['locationcountry'] = array(
	'tables' => array('tl_blllocationcountry'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['employmentch'] = array(
	'tables' => array('tl_bllemploymentch'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);

$GLOBALS['BE_MOD']['BLL']['contactperson'] = array(
	'tables' => array('tl_bllcontactperson'),
	'icon'   => 'system/modules/screencast/assets/images/screencast.png'
);
*/


// CUSTOM CSS BACKEND via Hook
$GLOBALS['TL_HOOKS']['outputBackendTemplate'][] = [
    \guycollegmbh\ContaoBllCaseBundle\EventListener\BackendAssetsListener::class,
    '__invoke'
]; 