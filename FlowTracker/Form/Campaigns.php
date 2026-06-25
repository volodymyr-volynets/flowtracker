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

class Campaigns extends Base
{
    public $form_link = 'ft_campaigns';
    public $module_code = 'FT';
    public $title = 'F/T Campaigns Form';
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
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\FlowTracker\FlowTracker\Model\Campaign\Groups',
            'details_pk' => ['ft_campgrp_ft_group_id'],
            'order' => 35000
        ],
        'projects_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\FlowTracker\FlowTracker\Model\Project\Campaigns',
            'details_pk' => ['ft_prjcamgn_ft_project_id'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'groups' => ['order' => 100, 'label_name' => 'Groups'],
            'projects' => ['order' => 200, 'label_name' => 'Projects'],
        ]
    ];
    public $elements = [
        'top' => [
            'ft_campaign_id' => [
                'ft_campaign_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Campaign #', 'domain' => 'campaign_id_sequence', 'percent' => 50, 'navigation' => true],
                'ft_campaign_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'ft_campaign_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ft_campaign_name' => [
                'ft_campaign_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
            'projects' => [
                'projects' => ['container' => 'projects_container', 'order' => 100],
            ]
        ],
        'groups_container' => [
            'row1' => [
                'ft_campgrp_ft_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group #', 'domain' => 'group_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Groups', 'onchange' => 'this.form.submit();'],
                'ft_campgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'projects_container' => [
            'row1' => [
                'ft_prjcamgn_ft_project_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Project #', 'domain' => 'project_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Projects', 'onchange' => 'this.form.submit();'],
                'ft_prjcamgn_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'FT Campaigns',
        'model' => '\Numbers\FlowTracker\FlowTracker\Model\Campaigns',
        'details' => [
            '\Numbers\FlowTracker\FlowTracker\Model\Campaign\Groups' => [
                'name' => 'FT Campaign Groups',
                'pk' => ['ft_campgrp_tenant_id', 'ft_campgrp_ft_campaign_id', 'ft_campgrp_ft_group_id'],
                'type' => '1M',
                'map' => ['ft_campaign_tenant_id' => 'ft_campgrp_tenant_id', 'ft_campaign_id' => 'ft_campgrp_ft_campaign_id'],
            ],
            '\Numbers\FlowTracker\FlowTracker\Model\Project\Campaigns' => [
                'name' => 'FT Campaign Projects',
                'pk' => ['ft_prjcamgn_tenant_id', 'ft_prjcamgn_ft_campaign_id', 'ft_prjcamgn_ft_project_id'],
                'type' => '1M',
                'map' => ['ft_campaign_tenant_id' => 'ft_prjcamgn_tenant_id', 'ft_campaign_id' => 'ft_prjcamgn_ft_campaign_id'],

            ]
        ]
    ];

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['ft_campaign_code'])) {
            $form->values['ft_campaign_code'] = Sequence::nextval('DEFAULT', 'CMP', 'FT', \Tenant::id(), true);
        }
    }
}
