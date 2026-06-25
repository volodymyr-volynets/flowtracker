<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model;

use Object\Table;

class Trackers extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Trackers';
    public $name = 'ft_tackers';
    public $pk = ['ft_tracker_tenant_id', 'ft_tracker_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_tracker_';
    public $columns = [
        'ft_tracker_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_tracker_id' => ['name' => 'Tracker #', 'domain' => 'tracker_id_sequence'],
        'ft_tracker_uuid' => ['name' => 'Tracker UUID', 'domain' => 'uuid'],
        'ft_tracker_name' => ['name' => 'Name', 'domain' => 'name'],
        // required fields
        'ft_tracker_ft_project_id' => ['name' => 'Project #', 'domain' => 'project_id'],
        'ft_tracker_ft_campaign_id' => ['name' => 'Campaign #', 'domain' => 'campaign_id'],
        'ft_tracker_ft_conversion_code' => ['name' => 'Conversion Code', 'domain' => 'group_code', 'null' => true],
        'ft_tracker_ft_profile_id' => ['name' => 'Profile #', 'domain' => 'profile_id'],
        'ft_tracker_tm_applaytype_code' => ['name' => 'Application Layer Type Code', 'domain' => 'code', 'null' => true],
        'ft_tracker_tm_environment_code' => ['name' => 'Environment Code', 'domain' => 'code', 'null' => true],
        // other
        'ft_tracker_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_tackers_pk' => ['type' => 'pk', 'columns' => ['ft_tracker_tenant_id', 'ft_tracker_id']],
        'ft_tracker_uuid_un' => ['type' => 'unique', 'columns' => ['ft_tracker_uuid']],
        'ft_tracker_ft_campaign_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_tracker_tenant_id', 'ft_tracker_ft_campaign_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Campaigns',
            'foreign_columns' => ['ft_campaign_tenant_id', 'ft_campaign_id']
        ],
        'ft_tracker_ft_project_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_tracker_tenant_id', 'ft_tracker_ft_project_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Projects',
            'foreign_columns' => ['ft_project_tenant_id', 'ft_project_id']
        ],
        'ft_tracker_ft_conversion_code_fk' => [
            'type' => 'fk',
            'columns' => ['ft_tracker_tenant_id', 'ft_tracker_ft_conversion_code'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversions',
            'foreign_columns' => ['ft_conversion_tenant_id', 'ft_conversion_code']
        ],
        'ft_tracker_ft_profile_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_tracker_tenant_id', 'ft_tracker_ft_profile_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Profiles',
            'foreign_columns' => ['ft_profile_tenant_id', 'ft_profile_id']
        ],
        'ft_tracker_tm_environment_code_fk' => [
            'type' => 'fk',
            'columns' => ['ft_tracker_tenant_id', 'ft_tracker_tm_environment_code'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\Environments',
            'foreign_columns' => ['tm_environment_tenant_id', 'tm_environment_code']
        ],
        'ft_tracker_tm_applaytype_code_fk' => [
            'type' => 'fk',
            'columns' => ['ft_tracker_tenant_id', 'ft_tracker_tm_applaytype_code'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\ApplicationLayerTypes',
            'foreign_columns' => ['tm_applaytype_tenant_id', 'tm_applaytype_code']
        ]
    ];
    public $indexes = [
        'ft_tackers_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ft_tracker_name', 'ft_tracker_uuid']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'ft_tracker_name' => 'name',
        'ft_tracker_inactive' => 'inactive',
    ];
    public $options_active = [
        'ft_tracker_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
        'updated' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
