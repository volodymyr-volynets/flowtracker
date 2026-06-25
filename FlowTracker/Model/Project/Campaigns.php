<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model\Project;

use Object\Table;

class Campaigns extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Project Campaigns';
    public $name = 'ft_project_campaigns';
    public $pk = ['ft_prjcamgn_tenant_id', 'ft_prjcamgn_ft_project_id', 'ft_prjcamgn_ft_campaign_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_prjcamgn_';
    public $columns = [
        'ft_prjcamgn_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_prjcamgn_ft_project_id' => ['name' => 'Project #', 'domain' => 'project_id'],
        'ft_prjcamgn_ft_campaign_id' => ['name' => 'Campaign #', 'domain' => 'campaign_id'],
        'ft_prjcamgn_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'ft_project_campaigns_pk' => ['type' => 'pk', 'columns' => ['ft_prjcamgn_tenant_id', 'ft_prjcamgn_ft_project_id', 'ft_prjcamgn_ft_campaign_id']],
        'ft_prjcamgn_ft_campaign_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_prjcamgn_tenant_id', 'ft_prjcamgn_ft_campaign_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Campaigns',
            'foreign_columns' => ['ft_campaign_tenant_id', 'ft_campaign_id']
        ],
        'ft_prjcamgn_ft_project_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_prjcamgn_tenant_id', 'ft_prjcamgn_ft_project_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Projects',
            'foreign_columns' => ['ft_project_tenant_id', 'ft_project_id']
        ]
    ];
    public $history = false;
    public $audit = false;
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
