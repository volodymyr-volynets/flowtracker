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
use Numbers\Tenants\Tenants\Helper\Sequence;
use Helper\HTTPRequest;

class Profiles extends Base
{
    public $form_link = 'ft_profiles';
    public $module_code = 'FT';
    public $title = 'F/T Profiles Form';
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
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'ft_profile_id' => [
                'ft_profile_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group #', 'domain' => 'group_id_sequence', 'percent' => 50, 'navigation' => true],
                'ft_profile_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'ft_profile_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ft_profile_name' => [
                'ft_profile_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'ft_profile_access_id' => [
                'ft_profile_access_id' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Access ID', 'domain' => 'access_key', 'null' => true, 'required' => true, 'method' => 'password', 'method_renderer' => 'self::renderFieldValueMethodRenderer'],
                'ft_profile_access_key' => ['order' => 2, 'label_name' => 'Access Key', 'domain' => 'access_key', 'null' => true, 'required' => true, 'method' => 'password', 'method_renderer' => 'self::renderFieldValueMethodRenderer'],
            ],
            'ft_profile_tracking_host' => [
                'ft_profile_tracking_host' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Tracking Host', 'domain' => 'host', 'null' => true, 'required' => true],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'FT Profiles',
        'model' => '\Numbers\FlowTracker\FlowTracker\Model\Profiles'
    ];

    public $loc = [
        'NF.Form.UnableToGatherHealthCheck' => 'Unable to gather health check!',
    ];

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['ft_profile_code'])) {
            $form->values['ft_profile_code'] = Sequence::nextval('DEFAULT', 'PRF', 'FT', \Tenant::id(), true);
        }
        // generate keys
        if (empty($form->values['ft_profile_access_id'])) {
            $temp = [
                'tenant_id' => \Tenant::id(),
                'code' => $form->values['ft_profile_code'],
            ];
            $form->values['ft_profile_access_id'] = sha1(serialize($temp));
        }
        // generate keys
        if (empty($form->values['ft_profile_access_key'])) {
            $crypt = new \Crypt();
            $form->values['ft_profile_access_key'] = $crypt->passwordStringGenerate(40);
        }
        // check host
        if (!empty($form->values['ft_profile_tracking_host']) && !$form->hasErrors()) {
            $result = HTTPRequest::createStatic()
                ->url($form->values['ft_profile_tracking_host'] . 'Numbers/FlowTracker/FlowTracker/Controller/HealthCheck')
                ->acceptable(HTTPRequest::Status200OK)
                ->get()
                ->result();
            if ($result['status'] != HTTPRequest::Status200OK) {
                $form->error(DANGER, ['NF.Form.UnableToGatherHealthCheck' => 'Unable to gather health check!'], 'ft_profile_tracking_host');
            }
            if ($result['data'] != 'OK - F/T Flow Tracker') {
                $form->error(DANGER, ['NF.Form.UnableToGatherHealthCheck' => 'Unable to gather health check!'], 'ft_profile_tracking_host');
            }
        }
    }

    public function renderFieldValueMethodRenderer(& $form, & $options, & $value, & $neighbouring_values)
    {
        $id = $options['options']['id'];
        $result = [
            'left' => loc('NF.Form.Key', 'Key'),
            'value' => $value,
            'right' => [],
        ];
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.View', 'View'), 'onclick' => "$('#" . $id . "').attr('type', 'input');"]);
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Copy', 'Copy'), 'onclick' => "Numbers.Form.copyToClipboard($('#" . $id . "').val());"]);
        return \HTML::inputGroup($result);
    }
}
