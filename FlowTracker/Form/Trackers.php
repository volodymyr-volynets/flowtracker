<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Form;

use Object\Form\Wrapper\Base;
use Numbers\FlowTracker\FlowTracker\Model\Profiles;

class Trackers extends Base
{
    public $form_link = 'ft_trackers';
    public $module_code = 'FT';
    public $title = 'F/T Trackers Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'code' => ['order' => 200, 'label_name' => 'Tracking Codes'],
        ]
    ];
    public $elements = [
        'top' => [
            'ft_tracker_id' => [
                'ft_tracker_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group #', 'domain' => 'group_id_sequence', 'percent' => 50, 'navigation' => true],
                'ft_tracker_uuid' => ['order' => 2, 'label_name' => 'UUID', 'domain' => 'uuid', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'ft_tracker_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ft_tracker_name' => [
                'ft_tracker_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'code' => [
                'code' => ['container' => 'code_container', 'order' => 100],
                'track' => ['container' => 'track_container', 'order' => 200],
                'pixel' => ['container' => 'pixel_container', 'order' => 300],
            ],
        ],
        'general_container' => [
            'ft_tracker_ft_project_id' => [
                'ft_tracker_ft_project_id' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Project #', 'domain' => 'project_id', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Projects'],
                'ft_tracker_ft_campaign_id' => ['order' => 2, 'label_name' => 'Campaign #', 'domain' => 'campaign_id', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Campaigns'],
            ],
            'ft_tracker_ft_conversion_code' => [
                'ft_tracker_ft_conversion_code' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Conversion', 'domain' => 'group_code', 'null' => true, 'method' => 'select', 'tree' => true, 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversions'],
                'ft_tracker_ft_profile_id' => ['order' => 2, 'label_name' => 'Profile #', 'domain' => 'profile_id', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Profiles'],
            ],
            'ft_tracker_tm_applaytype_code' => [
                'ft_tracker_tm_applaytype_code' => ['order' => 1, 'row_order' => 500, 'label_name' => 'Application Layer Type', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Tenants\Tenants\Model\ApplicationLayerTypes', 'options_params' => ['tm_applaytype_module_code' => 'FT']],
                'ft_tracker_tm_environment_code' => ['order' => 2, 'label_name' => 'Environment', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Tenants\Tenants\Model\Environments', 'options_params' => ['tm_environment_module_code' => 'FT']],
            ]
        ],
        'code_container' => [
            'init' => [
                'init' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Initialization Code', 'type' => 'text', 'null' => true, 'percent' => 100, 'custom_renderer' => 'self::renderInitializationCode'],
            ]
        ],
        'track_container' => [
            'track' => [
                'track' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Tracking Code', 'type' => 'text', 'null' => true, 'percent' => 100, 'custom_renderer' => 'self::renderTrackingCode'],
            ]
        ],
        'pixel_container' => [
            'pixel' => [
                'pixel' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Pixel Code', 'type' => 'text', 'null' => true, 'percent' => 100, 'custom_renderer' => 'self::renderPixelCode'],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP + [
                self::BUTTON_ACTIONS_SUBMIT => self::BUTTON_ACTIONS_SUBMIT_DATA + [
                    'options_menu_down' => [
                        self::BUTTON_SUBMIT_DUPLICATE => self::BUTTON_SUBMIT_DUPLICATE_DATA,
                    ]
                ],
                self::BUTTON_SUBMIT_DUPLICATE => self::BUTTON_SUBMIT_DUPLICATE_DATA + ['style' => 'display: none;'],
            ]
        ]
    ];
    public $collection = [
        'name' => 'FT Trackers',
        'model' => '\Numbers\FlowTracker\FlowTracker\Model\Trackers'
    ];

    public function validate(& $form)
    {
        // duplicate
        if (!empty($form->process_submit[$form::BUTTON_SUBMIT_DUPLICATE])) {
            $model = new \Numbers\FlowTracker\FlowTracker\Model\Trackers();
            $form->values['ft_tracker_id'] = $model->sequence('ft_tracker_id', 'nextval', \Tenant::id());
            $form->values['ft_tracker_uuid'] = \Db::uuidTenanted();
            $model->rollback();
            $model->collection()->merge($form->values, ['skip_optimistic_lock' => true]);
            $form->redirect('/Numbers/FlowTracker/FlowTracker/Controller/Trackers/_Edit', [
                'ft_tracker_id' => $form->values['ft_tracker_id'],
            ]);
        }
        // generate new sequence
        if (empty($form->values['ft_tracker_uuid'])) {
            $form->values['ft_tracker_uuid'] = \Db::uuidTenanted();
        }
    }

    public function renderInitializationCode(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($form->hasErrors()) {
            return '';
        }
        $profile = Profiles::getStatic([
            'where' => [
                'ft_profile_tenant_id' => \Tenant::id(),
                'ft_profile_id' => $form->values['ft_tracker_ft_profile_id'],
            ],
            'pk' => null,
            'single_row' => true,
        ]);
        $host = $profile['ft_profile_tracking_host'];
        $uuid = $form->values['ft_tracker_uuid'];
        $code = <<<CODE
&lt;script type="text/javascript"&gt;
//&lt;![CDATA[
(function(host, uuid) {
	let _script = document.createElement('script'); _script.type = 'text/javascript'; _script.async = true;
	_script.src = host + 'PublicHTML/FlowTracker/NFTrack.js';
    _script.addEventListener('load', () => {
        nf_ft_event('init', uuid, {"ft_profile_tracking_host": host});
    });
	let _script_first = document.getElementsByTagName('script')[0]; _script_first.parentNode.insertBefore(_script, _script_first);
}('$host', '$uuid'));
//]]&gt;
&lt;/script&gt;
CODE;
        return \HTML::ace(['id' => 'id_render_initialization_code_id', 'mode' => 'html', 'value' => $code]);
    }

    public function renderTrackingCode(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($form->hasErrors()) {
            return '';
        }
        $code = <<<CODE
&lt;script type="text/javascript"&gt;
nf_ft_event('track', 'Conversion Name', {"test_field_one_key": "test_field_one_value"});
&lt;/script&gt;
CODE;
        return \HTML::ace(['id' => 'id_render_tracking_code_id', 'mode' => 'html', 'value' => $code]);
    }

    public function renderPixelCode(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($form->hasErrors()) {
            return '';
        }
        $profile = Profiles::getStatic([
            'where' => [
                'ft_profile_tenant_id' => \Tenant::id(),
                'ft_profile_id' => $form->values['ft_tracker_ft_profile_id'],
            ],
            'pk' => null,
            'single_row' => true,
        ]);
        $host = $profile['ft_profile_tracking_host'];
        $uuid = $form->values['ft_tracker_uuid'];
        $url = $host . 'nf_ft_pixel_tracking?ft_tracker_uuid=' . $uuid . '&ft_event_name=Pixel';
        $img = <<<IMG
&lt;img src="$url" width="1" height="1" /&gt;
IMG;
        return \HTML::ace(['id' => 'id_render_pixel_code_id', 'mode' => 'html', 'value' => $img]);
    }
}
