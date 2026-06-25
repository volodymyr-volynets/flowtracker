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

class Flows extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Flows';
    public $name = 'ft_flows';
    public $pk = ['ft_flow_tenant_id', 'ft_flow_uuid'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_flow_';
    public $columns = [
        'ft_flow_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_flow_uuid' => ['name' => 'Flow UUID', 'domain' => 'uuid'],
        'ft_flow_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'ft_flow_ft_project_id' => ['name' => 'Project #', 'domain' => 'project_id', 'null' => true],
        'ft_flow_ft_campaign_id' => ['name' => 'Campaign #', 'domain' => 'campaign_id', 'null' => true],
        'ft_flow_tm_environment_code' => ['name' => 'Code', 'domain' => 'code'],
        'ft_flow_name' => ['name' => 'Name', 'domain' => 'name', 'null' => true],
        //'ft_flow_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_flows_pk' => ['type' => 'pk', 'columns' => ['ft_flow_tenant_id', 'ft_flow_uuid']],
        'ft_flow_ft_project_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_flow_tenant_id', 'ft_flow_ft_project_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Projects',
            'foreign_columns' => ['ft_project_tenant_id', 'ft_project_id']
        ],
        'ft_flow_ft_campaign_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_flow_tenant_id', 'ft_flow_ft_campaign_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Campaigns',
            'foreign_columns' => ['ft_campaign_tenant_id', 'ft_campaign_id']
        ],
        'ft_flow_tm_environment_code_fk' => [
            'type' => 'fk',
            'columns' => ['ft_flow_tenant_id', 'ft_flow_tm_environment_code'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\Environments',
            'foreign_columns' => ['tm_environment_tenant_id', 'tm_environment_code']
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
