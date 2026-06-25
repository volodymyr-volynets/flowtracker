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

class Events extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Events';
    public $name = 'ft_events';
    public $pk = ['ft_event_tenant_id', 'ft_event_uuid'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_event_';
    public $columns = [
        'ft_event_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_event_uuid' => ['name' => 'Event UUID', 'domain' => 'uuid'],
        'ft_event_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'ft_event_name' => ['name' => 'Name', 'domain' => 'name'],
        'ft_event_ft_flow_uuid' => ['name' => 'Flow UUID', 'domain' => 'uuid'],
        'ft_event_ft_project_id' => ['name' => 'Project #', 'domain' => 'project_id', 'null' => true],
        'ft_event_ft_campaign_id' => ['name' => 'Campaign #', 'domain' => 'campaign_id', 'null' => true],
        'ft_event_tm_applaytype_code' => ['name' => 'Application Layer Type Code', 'domain' => 'code'],
        'ft_event_tm_environment_code' => ['name' => 'Environment Code', 'domain' => 'code'],
        'ft_event_ft_conversion_code' => ['name' => 'Conversion Code', 'domain' => 'group_code'],
        //'ft_event_app_tm_tenant_id' => ['name' => 'Application Tenant #', 'domain' => 'tenant_id', 'null' => true],
        'ft_event_um_user_id' => ['name' => 'User #', 'domain' => 'user_id', 'null' => true],
        'ft_event_um_user_ip' => ['name' => 'User IP', 'domain' => 'ip', 'null' => true],
        'ft_event_host' => ['name' => 'Host', 'domain' => 'host', 'null' => true],
        'ft_event_url' => ['name' => 'URL', 'domain' => 'url', 'null' => true],
        'ft_event_user_agent' => ['name' => 'User Agent', 'domain' => 'user_agent', 'null' => true],
        //'ft_event_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_events_pk' => ['type' => 'pk', 'columns' => ['ft_event_tenant_id', 'ft_event_uuid']],
        'ft_event_ft_flow_uuid_fk' => [
            'type' => 'fk',
            'columns' => ['ft_event_tenant_id', 'ft_event_ft_flow_uuid'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Flows',
            'foreign_columns' => ['ft_flow_tenant_id', 'ft_flow_uuid']
        ],
        'ft_event_ft_project_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_event_tenant_id', 'ft_event_ft_project_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Projects',
            'foreign_columns' => ['ft_project_tenant_id', 'ft_project_id']
        ],
        'ft_event_ft_campaign_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_event_tenant_id', 'ft_event_ft_campaign_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Campaigns',
            'foreign_columns' => ['ft_campaign_tenant_id', 'ft_campaign_id']
        ],
        'ft_event_tm_environment_code_fk' => [
            'type' => 'fk',
            'columns' => ['ft_event_tenant_id', 'ft_event_tm_environment_code'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\Environments',
            'foreign_columns' => ['tm_environment_tenant_id', 'tm_environment_code']
        ],
        'ft_event_tm_applaytype_code_fk' => [
            'type' => 'fk',
            'columns' => ['ft_event_tenant_id', 'ft_event_tm_applaytype_code'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\ApplicationLayerTypes',
            'foreign_columns' => ['tm_applaytype_tenant_id', 'tm_applaytype_code']
        ]
    ];
    public $indexes = [];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
