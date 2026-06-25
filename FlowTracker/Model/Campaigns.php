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

class Campaigns extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Campaigns';
    public $name = 'ft_campaigns';
    public $pk = ['ft_campaign_tenant_id', 'ft_campaign_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_campaign_';
    public $columns = [
        'ft_campaign_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_campaign_id' => ['name' => 'Campaign #', 'domain' => 'campaign_id_sequence'],
        'ft_campaign_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'ft_campaign_name' => ['name' => 'Name', 'domain' => 'name'],
        'ft_campaign_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_campaigns_pk' => ['type' => 'pk', 'columns' => ['ft_campaign_tenant_id', 'ft_campaign_id']],
        'ft_campaign_code_un' => ['type' => 'unique', 'columns' => ['ft_campaign_tenant_id', 'ft_campaign_code']],
    ];
    public $indexes = [
        'ft_campaigns_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ft_campaign_name', 'ft_campaign_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'ft_campaign_name' => 'name',
        'ft_campaign_code' => 'name',
        'ft_campaign_inactive' => 'inactive',
    ];
    public $options_active = [
        'ft_campaign_inactive' => 0,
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
