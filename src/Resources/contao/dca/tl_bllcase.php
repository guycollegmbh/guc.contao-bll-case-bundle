<?php
$this->import('BackendUser', 'User');
$userBE = $this->User->name;
//ID USER FOLDER
$idusrfolder = \Input::get('id');
$casePath= 'files/assets/cases/'.$idusrfolder;

/**
 * Table tl_bllcase
 */
$GLOBALS['TL_DCA']['tl_bllcase'] = array
(
	// Config
	'config'   => array
	(
		'dataContainer'    => 'Table',
		'enableVersioning' => true,
		'onload_callback' => array(
			array('tl_bllcase_functions', 'mkdirectory')
        ),
		'sql'              => array
		(
			'keys' => array
			(
				'id' => 'primary',
				'reference_nr' => 'unique'
			)
		),
	),
	// List
	'list'     => array
	(
		'sorting'           => array
			(
				'mode'        => 1,
				'fields'      => array('reference_nr'),
				'panelLayout' => 'filter;sort,search',
				'flag'		=> '12',
			),
		'label'             => array
			(
				'fields' 		=> array('application_status:tl_bllapplicationstatus.applicationstatus','reference_nr','personal_nr','first_name','last_name','client_name','location_canton:tl_bllcanton.canton','permit_type:tl_bllpermittype.permittype','service_to_be_provided:tl_bllservicetobeprovided.servicetobeprovided','permit_valid_until','assignee_status:tl_bllassigneestatus.assigneestatus'),
				'showColumns'	=> true,
			),
		'global_operations' => array
		(
			'all' => array
			(
				'label'      => $GLOBALS['TL_LANG']['MSC']['all'],
				'href'       => 'act=select',
				'class'      => 'header_edit_all',
				'attributes' => 'onclick="Backend.getScrollOffset()" accesskey="e"'
			)
		),
		'operations'        => array
		(
			'edit'   => array
			(
				'label' => $GLOBALS['TL_LANG']['tl_bllcase']['edit'],
				'href'  => 'act=edit',
				'icon'  => 'edit.gif',
			),
			'copy' => array
			(
				'href'	=> 'act=copy',
				'icon'	=> 'copy.svg'
			),
			'delete' => array
			(
				'label'      => $GLOBALS['TL_LANG']['tl_bllcase']['delete'],
				'href'       => 'act=delete',
				'icon'       => 'delete.gif',
				'attributes' => 'onclick="if(!confirm(\'' . $GLOBALS['TL_LANG']['MSC']['deleteConfirm'] . '\'))return false;Backend.getScrollOffset()"',
			),
			'show'   => array
			(
				'label'      => $GLOBALS['TL_LANG']['tl_bllcase']['show'],
				'href'       => 'act=show',
				'icon'       => 'show.gif',
				'attributes' => 'style="margin-right:3px"'
			),
		)
	),
	// Palettes
	'palettes' => array
	(
		'__selector__'  => array('checkbox_salary_request'),
		'default'       => '{legend_personal_data},personal_nr,zemis_no,first_name,middle_name,last_name,date_of_birth,email_adresse,martial_status,nationality,religion,eu,country_of_residence,parent_information;{legend_request_data},reference_nr,checkbox_salary_request,initiator_name,location_country,location_canton,employment_ch,permit_type,service_to_be_provided,request,contact_person,expected_star_date,declared_gross_salary;{legend_comments},accenture_actions,comment_sp,comment_ac,internal_comments;{legend_application_data},application_status,assignee_status,send_sp,case_complete,send_awa,awa_approval,bfm_approval,migrationsamt_approval,relevant_approval_date,cancelled_rejected_date,visa_received,permit_received,immirgation_completed,permit_valid_until,followup_date,registered_switzerland,roll_of_date;{legend_files},upload_degree,upload_cv;{legend_employment_data},company,employment_eu,employment_branch,date_of_hire,online_days;{legend_internal_data},original_request,comment_sla,invoice_month,last_update_user;{legend_project_data},client_name,client_group_name,project_name,project_group_name,project_address,wbs,billing_entity'
	),
	// Subpalettes
	'subpalettes' => array
	(
		'checkbox_salary_request'	=> 'salary_request',
	),
	// Fields
	'fields'   => array
	(
		'id'     => array
		(
			'sql' => "int(10) unsigned NOT NULL auto_increment"
		),
		'sorting'     => array
		(
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'tstamp' => array
		(
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'initial_save' => array
		(
			'sql' => "int(10) unsigned NOT NULL default '0'"
		), 
		'reference_nr'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['reference_nr'],
			'filter'          => false,
			'exclude'         => true,
			'search'          => true,
			'sorting'         => true,
			'inputType' 	  => 'text',
			'flag'      	  => 1,
			'eval'            => array('unique'=>true,'tl_class'=>'w50 reference_nr clr'),
			'load_callback'	  => array
			(
				array('tl_bllcase_functions', 'generateReference_nr')
			),
			'save_callback'   => array
			(
				array('tl_bllcase_notifications', 'newCase'),
				array('tl_bllcase_functions', 'saveReference_nr')
			),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'salary_request'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['salary_request'],
			'filter'          => false,
			'exclude'   	  => true,
			'search'          => false,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getSalary_request'),
			'eval'            => array('mandatory'=>true,'tl_class'=>'w50'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'checkbox_salary_request'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['salary_request'],
			'filter'          => false,
			'exclude'   	  => true,
			'search'          => false,
			'sorting'         => false,
			'inputType'       => 'checkbox',
			'eval'            => array('submitOnChange'=>true, 'doNotCopy'=>true,'tl_class'=>'clr checkbox_salary_request', 'style'=>'height:auto;'),
			'sql'             => "char(1) NOT NULL default ''"
		),
		'application_status'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['application_status'],
			'filter'          => true,
			'search'    	  => true,
			'exclude'         => true,
			'sorting'         => true,
			'inputType'       => 'select',
			'eval'            => array('mandatory'=>false,'tl_class'=>'w50'),
			'options_callback'=> array('tl_bllcase_functions','getApplication_status'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'assignee_status'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['assignee_status'],
			'filter'          => false,
			'search'    	  => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getAssignee_status'),
			'eval'            => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'initiator_name'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['initiator_name'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'text',
			'default'         => $userBE,
			'eval'            => array('tl_class'=>'w50','readonly'=> true),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'personal_nr'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['personal_nr'],
			'filter'          => true,
			'search'          => true,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'text',
			'eval'            => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'zemis_no'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['zemis_no'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'text',
			'eval'            => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'first_name'  => array
		(
			'label'     		=> $GLOBALS['TL_LANG']['tl_bllcase']['first_name'],
			'filter'          => true,
			'search'          => true,
			'exclude'         => true,
			'sorting'         => true,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'middle_name'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['middle_name'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'last_name'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['last_name'],
			'filter'          => true,
			'search'          => true,
			'exclude'         => true,
			'sorting'         => true,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'date_of_birth'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['date_of_birth'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'email_adresse'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['email_adresse'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'martial_status'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['martial_status'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'select',
			'options_callback'=> array('tl_bllcase_functions','getMartialstatus'),
			'eval'            => array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'company'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['company'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'select',
			'options_callback'=> array('tl_bllcase_functions','getCompany'),
			'eval'            => array('mandatory'=>false,'tl_class'=>'w50 clr'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'nationality'  => array
		(
			'label'     		=> $GLOBALS['TL_LANG']['tl_bllcase']['nationality'],
			'filter'          	=> false,
			'search'          	=> false,
			'exclude'         => true,
			'sorting'         	=> false,
			'inputType' 		=> 'select',
			'options_callback'	=> function() {
				return \System::getCountries();
			},
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 clr'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'religion'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['religion'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'select',
			'options_callback'=> array('tl_bllcase_functions','getReligion'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'parent_information'  => array
		(
			'label'     	 	=> $GLOBALS['TL_LANG']['tl_bllcase']['parent_information'],
			'filter'          	=> false,
			'search'          	=> false,
			'exclude'         => true,
			'sorting'         	=> false,
			'inputType' 		=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'sql'             => "mediumtext NULL",
		),
		'eu'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['eu'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getEu'),
			'eval'            => array('mandatory'=>false,'tl_class'=>'w50 clr'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'country_of_residence'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['country_of_residence'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'select',
			'options_callback'        => function() {
				return \System::getCountries();
			},
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'employment_eu'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['employment_eu'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getEmployment_eu'),
			'eval'            => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'employment_branch'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['employment_branch'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'date_of_hire'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['date_of_hire'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'client_name'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['client_name'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => true,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'client_group_name'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['client_group_name'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getClientgroupname'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'project_name'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['project_name'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'project_group_name'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['project_group_name'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getProjectgroupname'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'project_address'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['project_address'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 		=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'sql'             => "mediumtext NULL",
		),
		'wbs'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['wbs'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'billing_entity'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['billing_entity'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getBillingentity'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'location_country'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['location_country'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getLocationcountry'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'location_canton'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['location_canton'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getLocationcanton'),
			//20241009
			//'save_callback'   => array('tl_bllcase_functions', 'meineSaveCallbackMethode'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'employment_ch'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['employment_ch'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getEmploymentch'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'permit_type'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['permit_type'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getPermittype'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'service_to_be_provided'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['service_to_be_provided'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getServicetobeprovided'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'request'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['request'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getRequest'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'permit_received'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['permit_received'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'online_days'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['online_days'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'contact_person'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['contact_person'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getContactperson'),
			'eval'          	=> array('includeBlankOption' => true,'mandatory'=>false,'tl_class'=>'w50'),
			'sql'                   => "int(10) NOT NULL default '0'"
		),
		'business_visa'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['business_visa'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'original_request'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['original_request'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'select',
			'options_callback'=> array('tl_bllcase_functions','getOriginalrequest'),
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		),
		'expected_star_date'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['expected_star_date'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'roll_off'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['roll_off'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'roll_of_date'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['roll_of_date'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'send_sp'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['send_sp'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50','rgxp' => 'date','readonly'=> true),
			'sql'             => "varchar(255) NOT NULL default ''",
			'load_callback'	  => array
			(
				array('tl_bllcase_functions', 'generateReference_nr')
			),
		),
		'case_complete'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['case_complete'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'send_awa'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['send_awa'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'awa_approval'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['awa_approval'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'bfm_approval'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['bfm_approval'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'migrationsamt_approval'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['migrationsamt_approval'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'relevant_approval_date'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['relevant_approval_date'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'cancelled_rejected_date'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['cancelled_rejected_date'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'accenture_actions'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['accenture_actions'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'save_callback' => array
			(
				array('tl_bllcase_notifications', 'newComment_accenture_actions'),
				array('tl_bllcase_functions', 'accenture_actions')
			),
			'sql'             => "mediumtext NULL",
		),
		'comment_sp'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['comment_sp'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'sql'             => "mediumtext NULL",
		),
		'comment_ac'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['comment_ac'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'save_callback' => array
			(
				array('tl_bllcase_notifications', 'newComment_comment_ac'),
				array('tl_bllcase_functions', 'comment_ac')
			),
			'sql'             => "mediumtext NULL",
		),
		'internal_comments'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['internal_comments'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'sql'             => "mediumtext NULL",
		),
		'visa_received'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['visa_received'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'registered_switzerland'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['registered_switzerland'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'sql'             => "mediumtext NULL",
		),
		'declared_gross_salary'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['declared_gross_salary'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'immirgation_completed'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['immirgation_completed'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'permit_valid_until'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['permit_valid_until'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'flag'  			=> 6,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'followup_date'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['followup_date'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'invoice_month'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['invoice_month'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'text',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'w50 wizard','rgxp' => 'date','datepicker' => $this->getDatePickerString()),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'comment_sla'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['comment_sla'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 			=> 'textarea',
			'eval'          	=> array('mandatory'=>false,'tl_class'=>'clr'),
			'sql'             => "mediumtext NULL",
		),
		'last_update_user'  => array
		(
			'label'     			=> $GLOBALS['TL_LANG']['tl_bllcase']['last_update_user'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'text',
			'save_callback' => array
			(
				array('tl_bllupdateuser', 'getLastupdateuser')
			),
			'eval'          	=> array('tl_class'=>'w50','alwaysSave' => true),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'target_net_days' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['target_net_days'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_clm' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_clm'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_sem' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_sem'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_cmo' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_cmo'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_subtotal' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_subtotal'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_vat' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_vat'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_total_expenses' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_total_expenses'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_bll_fees' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_bll_fees'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => ['maxlength'=>10, 'rgxp'=>'digit','tl_class'=>'w50'],
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'invoice_currency' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['invoice_currency'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => array('tl_class'=>'w50'),
			'sql' => "varchar(10) NOT NULL default ''",
		),
		'import_flag' => array
		(
			'label' => $GLOBALS['TL_LANG']['tl_bllcase']['import_flag'],
			'filter' => false,
			'search' => false,
			'exclude'         => true,
			'sorting' => true,
			'inputType' => 'text',
			'eval' => array('tl_class'=>'w50'),
			'sql' => "varchar(3) NOT NULL default ''",
		),
		'other_fee'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['other_fee'],
			'filter'        => false,
			'search'        => false,
			'exclude'         => true,
			'sorting'       => false,
			'inputType' 	=> 'text',
			'eval'          => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'           => "varchar(255) NOT NULL default ''",
		),
		'cmo_fee'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['cmo_fee'],
			'filter'        => false,
			'search'        => false,
			'exclude'         => true,
			'sorting'       => false,
			'inputType' 	=> 'text',
			'eval'          => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'           => "varchar(255) NOT NULL default ''",
		),
		'sem_fee'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['sem_fee'],
			'filter'        => false,
			'search'        => false,
			'exclude'         => true,
			'sorting'       => false,
			'inputType' 	=> 'text',
			'eval'          => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'           => "varchar(255) NOT NULL default ''",
		),
		'clm_fee'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['clm_fee'],
			'filter'        => false,
			'search'        => false,
			'exclude'         => true,
			'sorting'       => false,
			'inputType' 	=> 'text',
			'eval'          => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'           => "varchar(255) NOT NULL default ''",
		),
		'service_fee'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['service_fee'],
			'filter'        => false,
			'search'        => false,
			'exclude'         => true,
			'sorting'       => false,
			'inputType' 	=> 'text',
			'eval'          => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'           => "varchar(255) NOT NULL default ''",
		),
		'employment_type'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['employment_type'],
			'filter'        => false,
			'search'        => false,
			'exclude'         => true,
			'sorting'       => false,
			'inputType' 	=> 'text',
			'eval'          => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'           => "varchar(255) NOT NULL default ''",
		),
		'home_adress'  => array
		(
			'label'     	=> $GLOBALS['TL_LANG']['tl_bllcase']['home_adress'],
			'filter'        => false,
			'search'        => false,
			'exclude'         => true,
			'sorting'       => false,
			'inputType' 	=> 'text',
			'eval'          => array('mandatory'=>false,'tl_class'=>'w50'),
			'sql'           => "varchar(255) NOT NULL default ''",
		),
		'upload_passport_id' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('multiple'=>true,'fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_0' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_0'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_1' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_1'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_2' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_2'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_3' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_3'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_4' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_4'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_5' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_5'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_6' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_6'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_7' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_7'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_8' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_8'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_passport_id_9' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_passport_id_9'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree' => array
		(
			'label'           	=> $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree'],
			'filter'          	=> false,
			'search'          	=> false,
			'exclude'         	=> true,
			'sorting'         	=> false,
			'inputType' 	  	=> 'fineUploader',
			'eval'      		=> [
				'multiple'          => true,		// Allow multiple files to be uploaded
				'storeFile'         => true,		// Store the files on the server
				'uploadFolder'      => $casePath,	// Upload target directory (can also be a Contao file system UUID)
				'maxConnections'    => 3,			// Maximum allowable concurrent requests
				'addToDbafs'        => true,		// Add files to the database assisted file system
				'doNotOverwrite'    => true,		// Do not overwrite files in destination folder
				'debug'             => true,
				'isDownloads'       => true,		// Display the widget as file list
				'uploaderLimit'     => 40,          // Maximum files that can be uploaded
				'maxlength'         => 2048000000     // Maximum file size (ignored if you use chunking!
			],
			// Notification Fileupload
			/*'save_callback'   => array
			(
				array('tl_bllcase_notifications', 'newUpload_degree')
			),*/
			'sql' => "blob NULL"
		),
		'upload_degree_0' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_0'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_1' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_1'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_2' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_2'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_3' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_3'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_4' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_4'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_5' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_5'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_6' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_6'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_7' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_7'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_8' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_8'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_degree_9' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_degree_9'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		/*'upload_cv' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'filelink',
			'save_callback' => array
			(
				array('tl_bllcase_getOldFilePaths', 'getCv')
			),
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_0' => array(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_0'],
			'exclude'         => true,
			'label_callback'  => function($row, $label, DataContainer $dc) {
				$file = $row['upload_cv_0'];
				if (!$file || !file_exists(TL_ROOT . '/' . $file)) {
					return $label;
				}
				
				// Debug-Ausgabe
				echo "Kompletter Pfad: " . $file . "<br>";
				echo "Basename: " . basename($file) . "<br>";
				
				return sprintf(
					'<div><a href="%s" target="_blank">%s</a></div>',
					$file,
					pathinfo($file, PATHINFO_BASENAME)  // Alternative zu basename()
				);
			},
			'sql'            => "blob NULL"
		),
		'upload_cv_1' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_1'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_2' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_2'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_3' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_3'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_4' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_4'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_5' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_5'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_6' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_6'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_7' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_7'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_8' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_8'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_cv_9' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_9'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),*/
		'upload_employment_contract' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('multiple'=>true,'fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_0' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_0'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_1' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_1'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_2' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_2'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_3' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_3'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_4' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_4'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_5' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_5'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_6' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_6'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_7' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_7'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_8' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_8'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_employment_contract_9' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_employment_contract_9'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','multiple'=>true,'filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_0' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_0'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_1' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_1'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_2' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_2'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_3' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_3'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_4' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_4'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_5' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_5'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_6' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_6'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_7' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_7'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_8' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_8'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'upload_others_9' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_others_9'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('multiple'=>true,'fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_0' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_0'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_1' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_1'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_2' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_2'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_3' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_3'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_4' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_4'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_5' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_5'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_6' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_6'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_7' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_7'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_8' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_8'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
		'additional_files_9' => array
		(
			'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['additional_files_9'],
			'filter'          => false,
			'search'          => false,
			'exclude'         => true,
			'sorting'         => false,
			'inputType' 	  => 'fileTree',
			'eval' 			  => array('fieldType' => 'checkbox','filesOnly' => true,'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'),
			'sql'             => "blob NULL"
		),
	)
);

//NOTIFICATIONS
class tl_bllcase_notifications extends Backend
{
	public function newCase($varValue, DataContainer $dc)
    {
		if (!$dc->activeRecord->tstamp)
		{
			//Referenznummer als Datum ausgeben
			$RefNr = \Input::post('reference_nr');
			$timestamp = date('Y-m-d H:i:s', $RefNr);

			//Expected Start Date als Datum ausgeben
			$expectedstardate = \Input::post('expected_star_date');

			//Kanton aus Hilfstabelle tl_bllcanton auslesen
			$cantonId = \Input::post('location_canton');
			$cantonName = '';

			if ($cantonId)
			{
				$cantonObj = \Database::getInstance()->prepare("SELECT canton FROM tl_bllcanton WHERE id=?")->execute($cantonId);
				if ($cantonObj->numRows)
				{
					$cantonName = $cantonObj->canton;
				}
			}

			//permittype aus Hilfstabelle tl_bllpermittype auslesen
			$permit_typeId = \Input::post('permit_type');
			$permit_typeName = '';
			
			if ($permit_typeId)
			{
				$permit_typeObj = \Database::getInstance()->prepare("SELECT permittype FROM tl_bllpermittype WHERE id=?")->execute($permit_typeId);
				if ($permit_typeObj->numRows)
				{
					$permit_typeName = $permit_typeObj->permittype;
				}
			}

			//service_to_be_provided aus Hilfstabelle tl_bllpermittype auslesen
			$service_to_be_providedId = \Input::post('service_to_be_provided');
			$service_to_be_providedName = '';
			
			if ($service_to_be_providedId)
			{
				$service_to_be_providedObj = \Database::getInstance()->prepare("SELECT servicetobeprovided FROM tl_bllservicetobeprovided WHERE id=?")->execute($service_to_be_providedId);
				if ($service_to_be_providedObj->numRows)
				{
					$service_to_be_providedName = $service_to_be_providedObj->servicetobeprovided;
				}
			}

			$objEmail = new Email();
			$objEmail->subject = 'PAZPERTOUT: NEW CASE';
			$objEmail->from = 'dev@guycolle.com';
			$objEmail->fromName = 'PazPerTout';
			$objEmail->text = 'Case ID: '.$RefNr."\n"
			.'Timestamp: '.$timestamp."\n"
			.'Initiator: '.$dc->activeRecord->initiator_name."\n"
			.'First Name: '.$dc->activeRecord->first_name."\n"
			.'Last Name: '.$dc->activeRecord->last_name."\n"
			.'Employee ID: '.$dc->activeRecord->personal_nr."\n"
			.'Employer Request: '.$permit_typeName."\n"
			.'Request Type: '.$service_to_be_providedName."\n"
			.'Client name: '.$dc->activeRecord->client_name."\n"
			.'Project name: '.$dc->activeRecord->project_name."\n"
			.'Canton: '.$cantonName."\n"
			.'Expected start date: '.$expectedstardate;
			$objEmail->sendTo('dev@guycolle.com');
		}
    }
	
	public function newComment_accenture_actions($varValue, DataContainer $dc)
    {
		if ($dc->activeRecord->accenture_actions != \Input::post('accenture_actions'))
		{
			$OLDaccenture_actions = $dc->activeRecord->accenture_actions;
			$NEWaccenture_actions = \Input::post('accenture_actions');

			$objEmail = new Email();
			$objEmail->subject = 'Case ID:'.$dc->activeRecord->reference_nr.' New Comment (Client Actions)';
			$objEmail->from = 'dev@guycolle.com';
			$objEmail->fromName = 'PazPerTout';
			$objEmail->text = 'Case ID: '.$dc->activeRecord->reference_nr."\n"
			.'New Comment: '.$NEWaccenture_actions."\n"
			.'Old Comment: '.$OLDaccenture_actions;
			$objEmail->sendTo('dev@guycolle.com');
		}
    }

	public function newComment_comment_ac($varValue, DataContainer $dc)
    {
		if ($dc->activeRecord->comment_ac != \Input::post('comment_ac'))
		{
			$OLDcomment_ac = $dc->activeRecord->comment_ac;
			$NEWcomment_ac = \Input::post('comment_ac');

			$objEmail = new Email();
			$objEmail->subject = 'Case ID:'.$dc->activeRecord->reference_nr.' New Comment (Employer Comments)';
			$objEmail->from = 'dev@guycolle.com';
			$objEmail->fromName = 'PazPerTout';
			$objEmail->text = 'Case ID: '.$dc->activeRecord->reference_nr."\n"
			.'New Comment: '.$NEWcomment_ac."\n"
			.'Old Comment: '.$OLDcomment_ac;			$objEmail->sendTo('dev@guycolle.com');

		}
    }

	// Notification Fileupload
	public function newUpload_degree($varValue, DataContainer $dc)
    {
		if ($dc->activeRecord->upload_degree != \Input::post('upload_degree'))
		{
			$objEmail = new Email();
			$objEmail->subject = 'Case ID:'.$dc->activeRecord->reference_nr.' New files have been uploaded (newUpload_degree)';
			$objEmail->from = 'dev@guycolle.com';
			$objEmail->fromName = 'PazPerTout';
			$objEmail->text = 'Case ID: '.$dc->activeRecord->reference_nr."\n".'New files have been uploaded';
			$objEmail->sendTo('dev@guycolle.com');

		}
    }
}

//FUNCTIONS
class tl_bllcase_functions extends Backend
{
	public function __construct()
	{
		parent::__construct();
		$this->import('Contao\BackendUser', 'User');
	}

	public function getAssignee_status($dc)
	{
		$return = array();
		$objAssignee_status = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllassigneestatus');

		if ($objAssignee_status->numRows < 1)
		{
			return array();
		}
		while ($objAssignee_status->next())
		{
			$return[$objAssignee_status->id] = $objAssignee_status->assigneestatus;
		}
		return $return;
	}

	public function getApplication_status($dc)
	{
		$return = array();
		$objApplication_status = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllapplicationstatus');

		if ($objApplication_status->numRows < 1)
		{
			return array();
		}
		while ($objApplication_status->next())
		{
			$return[$objApplication_status->id] = $objApplication_status->applicationstatus;
		}
		return $return;
	}

	public function getCompany($dc)
	{
		$return = array();
		$objCompany = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllcompany');

		if ($objCompany->numRows < 1)
		{
			return array();
		}
		while ($objCompany->next())
		{
			$return[$objCompany->id] = $objCompany->company;
		}
		return $return;
	}

	public function getSalary_request($dc)
	{
		$return = array();
		$objSalary_request = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllyesno');

		if ($objSalary_request->numRows < 1)
		{
			return array();
		}
		while ($objSalary_request->next())
		{
			$return[$objSalary_request->id] = $objSalary_request->status;
		}
		return $return;
	}

	public function getReligion($dc)
	{
		$return = array();
		$objReligion = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllreligion');

		if ($objReligion->numRows < 1)
		{
			return array();
		}
		while ($objReligion->next())
		{
			$return[$objReligion->id] = $objReligion->religion;
		}
		return $return;
	}

	public function getEu($dc)
	{
		$return = array();
		$objEu = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllyesno');

		if ($objEu->numRows < 1)
		{
			return array();
		}
		while ($objEu->next())
		{
			$return[$objEu->id] = $objEu->status;
		}
		return $return;
	}

	public function getEmployment_eu($dc)
	{
		$return = array();
		$objEmployment_eu = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllyesno');

		if ($objEmployment_eu->numRows < 1)
		{
			return array();
		}
		while ($objEmployment_eu->next())
		{
			$return[$objEmployment_eu->id] = $objEmployment_eu->status;
		}
		return $return;
	}

	public function getMartialstatus($dc)
	{
		$return = array();
		$objMartialstatus = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllmartialstatus');

		if ($objMartialstatus->numRows < 1)
		{
			return array();
		}
		while ($objMartialstatus->next())
		{
			$return[$objMartialstatus->id] = $objMartialstatus->status;
		}
		return $return;
	}

	public function getOriginalrequest($dc)
	{
		$return = array();
		$objOriginalrequest = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllyesno');

		if ($objOriginalrequest->numRows < 1)
		{
			return array();
		}
		while ($objOriginalrequest->next())
		{
			$return[$objOriginalrequest->id] = $objOriginalrequest->status;
		}
		return $return;
	}

	public function getLocationcanton($dc)
	{
		$return = array();
		$objLocationcanton = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllcanton');

		if ($objLocationcanton->numRows < 1)
		{
			return array();
		}
		while ($objLocationcanton->next())
		{
			$return[$objLocationcanton->id] = $objLocationcanton->canton;
		}
		return $return;
	}

	public function getClientgroupname($dc)
	{
		$return = array();
		$objClientgroupname = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllclientgroupname');

		if ($objClientgroupname->numRows < 1)
		{
			return array();
		}
		while ($objClientgroupname->next())
		{
			$return[$objClientgroupname->id] = $objClientgroupname->clientgroupname;
		}
		return $return;
	}

	public function getProjectgroupname($dc)
	{
		$return = array();
		$objProjectgroupname = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllprojectgroupname');

		if ($objProjectgroupname->numRows < 1)
		{
			return array();
		}
		while ($objProjectgroupname->next())
		{
			$return[$objProjectgroupname->id] = $objProjectgroupname->projectgroupname;
		}
		return $return;
	}

	public function getBillingentity($dc)
	{
		$return = array();
		$objBillingentity = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllbillingentity');

		if ($objBillingentity->numRows < 1)
		{
			return array();
		}
		while ($objBillingentity->next())
		{
			$return[$objBillingentity->id] = $objBillingentity->billingentity;
		}
		return $return;
	}

	public function getLocationcountry($dc)
	{
		$return = array();
		$objLocationcountry = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_blllocationcountry');

		if ($objLocationcountry->numRows < 1)
		{
			return array();
		}
		while ($objLocationcountry->next())
		{
			$return[$objLocationcountry->id] = $objLocationcountry->locationcountry;
		}
		return $return;
	}

	public function getEmploymentch($dc)
	{
		$return = array();
		$objEmploymentch = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllemploymentch');

		if ($objEmploymentch->numRows < 1)
		{
			return array();
		}
		while ($objEmploymentch->next())
		{
			$return[$objEmploymentch->id] = $objEmploymentch->employmentch;
		}
		return $return;
	}

	public function getPermittype($dc)
	{
		$return = array();
		$objPermittype = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllpermittype');

		if ($objPermittype->numRows < 1)
		{
			return array();
		}
		while ($objPermittype->next())
		{
			$return[$objPermittype->id] = $objPermittype->permittype;
		}
		return $return;
	}

	public function getServicetobeprovided($dc)
	{
		$return = array();
		$objServicetobeprovided = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllservicetobeprovided');

		if ($objServicetobeprovided->numRows < 1)
		{
			return array();
		}
		while ($objServicetobeprovided->next())
		{
			$return[$objServicetobeprovided->id] = $objServicetobeprovided->servicetobeprovided;
		}
		return $return;
	}

	public function getRequest($dc)
	{
		$return = array();
		$objRequest = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllrequest');

		if ($objRequest->numRows < 1)
		{
			return array();
		}
		while ($objRequest->next())
		{
			$return[$objRequest->id] = $objRequest->request;
		}
		return $return;
	}

	public function getContactperson($dc)
	{
		$return = array();
		$objContactperson = Database::getInstance()->execute('SELECT DISTINCT * FROM tl_bllcontactperson');

		if ($objContactperson->numRows < 1)
		{
			return array();
		}
		while ($objContactperson->next())
		{
			$return[$objContactperson->id] = $objContactperson->contactperson;
		}
		return $return;
	}

	public function mkdirectory($dc)
	{
		$id = $dc->id;
		$folder = 'files/assets/cases/'.$id;
		$objFiles = Files::getInstance();
		$objFiles->mkdir($folder);
	}

	public function generateReference_nr($varValue, DataContainer $dc)
	{
		if ($dc->activeRecord->reference_nr)
		{
			return $dc->activeRecord->reference_nr;
		}
		if (!$dc->activeRecord->reference_nr)
		{
			return date("U");
		}
	}

	public function generateSend_sp($varValue, DataContainer $dc)
	{
		if ($dc->activeRecord->send_sp)
		{
			return $dc->activeRecord->send_sp;
		}
		if (!$dc->activeRecord->send_sp)
		{
			return date("Y-m-d");
		}
	}

	public function saveReference_nr($varValue, DataContainer $dc)
	{
		return \Input::post('reference_nr');
	}

	public function accenture_actions($varValue, DataContainer $dc)
	{
		if (\Input::post('accenture_actions'))
		{
			return \Input::post('accenture_actions');
		}
		else
		{
			return $dc->activeRecord->accenture_actions;
		}
	}

	public function comment_ac($varValue, DataContainer $dc)
	{
		if (\Input::post('comment_ac'))
		{
			return \Input::post('comment_ac');
		}
		else
		{
			return $dc->activeRecord->comment_ac;
		}
	}

	/*public function saveupload_degree($varValue, DataContainer $dc)
	{
		$idusrfolder = \Input::get('id');
		$casePath = 'files/assets/cases/'.$idusrfolder;
		
		$uploadedFiles = \Input::post('upload_degree');
		if (!$uploadedFiles) {
			return '';
		}

		if (is_array($uploadedFiles)) {
			$uploadedFiles = serialize($uploadedFiles);
		}

		$uploadedFiles = str_replace(
			'system/tmp/',
			$casePath . '/',
			$uploadedFiles
		);

		return $uploadedFiles;
	}*/
}

//UPDATE LATEST USER
class tl_bllupdateuser extends Backend
{
	public function __construct()
	{
		parent::__construct();
		$this->import('Contao\BackendUser', 'User');
	}

	/**
	 * Auto-generate the event alias if it has not been set yet
	 *
	 * @param mixed         $varValue
	 * @param DataContainer $dc
	 *
	 * @return mixed
	 *
	 * @throws Exception
	 */

	public function getLastupdateuser($varValue, DataContainer $dc)
	{
		return $this->User->name;
	}
}

//Alle Dateien
class tl_bllcase_getOldFilePaths extends Backend
{
	//Speichern der bestehenden Files (Pfade) in den Datenbanktabellen
	public function getCv($varValue, DataContainer $dc)
	{
		return $dc->activeRecord->upload_cv;
	}
}

class CheckPermissionCallback extends Backend
{

    // ID der eingeschränkten Benutzergruppe
	const RESTRICTED_GROUP_ID = 5;
    
	public function __construct()
    {
        parent::__construct();
        $this->import('BackendUser', 'User');
    }

    public function checkPermission()
    {
        // Wenn der Benutzer nicht zur eingeschränkten Gruppe gehört, keine Einschränkungen
        if (!in_array(self::RESTRICTED_GROUP_ID, array_map('intval', $this->User->groups))) {
            return;
        }

        $act = Input::get('act');
        $id = Input::get('id');
        $mode = Input::get('mode');

        // Grundeinstellungen
        $GLOBALS['TL_DCA']['tl_bllcase']['config'] = array_merge(
            $GLOBALS['TL_DCA']['tl_bllcase']['config'],
            [
                'notDeletable' => true,
                'notCopyable' => false,
                'notSortable' => true,
                'closed' => false,
                'notEditable' => false
            ]
        );

        // Prüfe ob es ein bestehender Eintrag ist
        $isExisting = false;
        if ($id && $act === 'edit') {
            $result = $this->Database->prepare("SELECT initial_save FROM tl_bllcase WHERE id=?")->execute($id);
            if ($result->numRows) {
                $record = $result->row();
                // Stelle sicher, dass initial_save als Integer verglichen wird
                $isExisting = !empty($record['initial_save']) && intval($record['initial_save']) > 0;
            }
        }

        // Setze Feldberechtigungen
        if (is_array($GLOBALS['TL_DCA']['tl_bllcase']['fields'])) {
            foreach ($GLOBALS['TL_DCA']['tl_bllcase']['fields'] as $fieldName => &$field) {
                if (!isset($field['eval'])) {
                    $field['eval'] = [];
                }

                // Nur bei bestehenden Einträgen readonly setzen
                if ($isExisting) {
                    $field['eval']['readonly'] = true;
                } else {
                    $field['eval']['readonly'] = false;
                }
                unset($field['eval']['disabled']);
            }
        }
    }

    /**
     * Wird nach dem Kopieren eines Datensatzes aufgerufen
     */
    public function oncopy_callback($insertId, $dc)
    {
        // Stelle sicher, dass insertId ein Integer ist
        $insertId = intval($insertId);
        
        // Setze initial_save auf 0 für den neuen (kopierten) Datensatz
        $this->Database->prepare("UPDATE tl_bllcase SET initial_save=0 WHERE id=?")->execute($insertId);
    }

    public function onsubmit_callback(DataContainer $dc)
    {
        if (!in_array(self::RESTRICTED_GROUP_ID, array_map('intval', $this->User->groups))) {
            return;
        }

        $id = Input::get('id');
        
        // Stelle sicher, dass id ein Integer ist
        if ($id) {
            $id = intval($id);
            
            $result = $this->Database->prepare("SELECT initial_save FROM tl_bllcase WHERE id=?")->execute($id);
            
            if ($result->numRows) {
                $record = $result->row();
                // Stelle sicher, dass initial_save als Integer verglichen wird
                if (!empty($record['initial_save']) && intval($record['initial_save']) > 0) {
                    throw new Exception('Sie haben keine Berechtigung, bestehende Einträge zu bearbeiten.');
                }
            }
            
            // Setze initial_save nach dem ersten Speichern
            // Stelle sicher, dass time() als Integer übergeben wird
            $currentTime = intval(time());
            $this->Database->prepare("UPDATE tl_bllcase SET initial_save=? WHERE id=?")->execute($currentTime, $id);
        }
    }
}


// Registriere die Callbacks
$GLOBALS['TL_DCA']['tl_bllcase']['config']['onload_callback'][] = ['CheckPermissionCallback', 'checkPermission'];
$GLOBALS['TL_DCA']['tl_bllcase']['config']['oncopy_callback'][] = ['CheckPermissionCallback', 'oncopy_callback'];
$GLOBALS['TL_DCA']['tl_bllcase']['config']['onsubmit_callback'][] = ['CheckPermissionCallback', 'onsubmit_callback'];



// Die Felder müssen zuerst definiert werden, bevor sie ergänzt werden
$cvFields = ['upload_cv', 'upload_cv_0', 'upload_cv_1', 'upload_cv_2', 'upload_cv_3'];

// Bestehende Felder der DCA 
$GLOBALS['TL_DCA']['tl_bllcase']['fields']['upload_cv_0'] = array(
   'label'           => $GLOBALS['TL_LANG']['tl_bllcase']['upload_cv_0'],
   'exclude'         => true,
   'label_callback'  => function($row, $label, DataContainer $dc) {
       $file = $row['upload_cv_0'];
       if (!$file || !file_exists(TL_ROOT . '/' . $file)) {
           return $label;
       }
       
       return sprintf(
           '<div><a href="%s" target="_blank">%s</a></div>',
           $file,
           pathinfo($file, PATHINFO_BASENAME)
       );
   },
   'sql'            => "blob NULL"
);

// Loop für die restlichen Felder
foreach ($cvFields as $field) {
   if ($field !== 'upload_cv_0') { // upload_cv_0 überspringen, da bereits definiert
       $GLOBALS['TL_DCA']['tl_bllcase']['fields'][$field] = array(
           'label'           => $GLOBALS['TL_LANG']['tl_bllcase'][$field],
           'exclude'         => true,
           'label_callback'  => function($row, $label, DataContainer $dc) use ($field) {
               $file = $row[$field];
               if (!$file || !file_exists(TL_ROOT . '/' . $file)) {
                   return $label;
               }
               
               return sprintf(
                   '<div><a href="%s" target="_blank">%s</a></div>',
                   $file,
                   pathinfo($file, PATHINFO_BASENAME)
               );
           },
           'sql'            => "blob NULL"
       );
   }
}