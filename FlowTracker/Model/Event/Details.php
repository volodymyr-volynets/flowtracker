<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model\Event;

use Object\Table;

class Details extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Event Details';
    public $name = 'ft_event_details';
    public $pk = ['ft_evtdetail_tenant_id', 'ft_evtdetail_ft_event_uuid', 'ft_evtdetail_name'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_evtdetail_';
    public $columns = [
        'ft_evtdetail_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_evtdetail_ft_event_uuid' => ['name' => 'Event UUID', 'domain' => 'uuid'],
        'ft_evtdetail_name' => ['name' => 'Name', 'domain' => 'name'],
        'ft_evtdetail_value_json' => ['name' => 'Value', 'type' => 'json'],
    ];
    public $constraints = [
        'ft_event_details_pk' => ['type' => 'pk', 'columns' => ['ft_evtdetail_tenant_id', 'ft_evtdetail_ft_event_uuid', 'ft_evtdetail_name']],
        'ft_evtdetail_ft_event_uuid_fk' => [
            'type' => 'fk',
            'columns' => ['ft_evtdetail_tenant_id', 'ft_evtdetail_ft_event_uuid'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Events',
            'foreign_columns' => ['ft_event_tenant_id', 'ft_event_uuid']
        ],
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
