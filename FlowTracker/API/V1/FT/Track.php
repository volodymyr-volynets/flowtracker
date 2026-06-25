<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\API\V1\FT;

use Helper\Constant\HTTPConstants;
use Object\Controller\API;
use Numbers\FlowTracker\FlowTracker\Model\Events;
use Numbers\FlowTracker\FlowTracker\Model\Trackers;
use Numbers\FlowTracker\FlowTracker\Model\Conversions;
use Numbers\FlowTracker\FlowTracker\Model\Event\Details;
use Numbers\FlowTracker\FlowTracker\Model\Flows;

class Track extends API
{
    public $group = ['FT', 'Operations', 'Flow Tracker'];
    public $name = 'F/T Track (API V1)';
    public $version = 'V1';
    public $base_url = '/API/V1/FT/Track';
    public $tenant = true;
    public $module = false;
    public $acl = [
        'public' => true,
        'authorized' => true,
        'permission' => false,
    ];

    public $loc = [];

    /**
     * Routes
     */
    public function routes()
    {
        \Route::api($this->name, $this->base_url, self::class, $this->route_options)
            ->acl('Public,Authorized');
    }

    /**
     * Init Tracker API
     */
    public $postInitTracker_name = 'Init Tracker';
    public $postInitTracker_description = 'Use this API to init tracker.';
    public $postInitTracker_columns = [
        'ft_flow_uuid' => ['sometimes' => true, 'name' => 'Flow UUID', 'domain' => 'uuid', 'null' => true],
        'ft_tracker_uuid' => ['required' => true, 'name' => 'Tracker UUID', 'domain' => 'uuid'],
        'ft_event_url' => ['required' => true, 'name' => 'URL', 'domain' => 'url', 'null' => true],
    ];
    public $postInitTracker_result_danger = \Validator::RESULT_DANGER;
    public $postInitTracker_result_success = RESULT_SUCCESS;
    public function postInitTracker()
    {
        $trucker = Trackers::getStatic([
            'where' => [
                'ft_tracker_uuid' => $this->values['ft_tracker_uuid'],
            ],
            'pk' => null,
            'single_row' => true,
        ]);
        if (!$trucker) {
            return $this->finish(HTTPConstants::Status400BadRequest, [
                'success' => false,
                'error' => ['Tracker not found!'],
            ]);
        }
        // init flow
        $ft_flow_uuid = $this->values['ft_flow_uuid'];
        if (!$ft_flow_uuid) {
            $ft_flow_uuid = \Db::uuidTenanted($trucker['ft_tracker_tenant_id']);
            $flow_result = Flows::collectionStatic()->merge([
                'ft_flow_tenant_id' => $trucker['ft_tracker_tenant_id'],
                'ft_flow_uuid' => $ft_flow_uuid,
                'ft_flow_timestamp' => \Format::now('timestamp'),
                'ft_flow_ft_project_id' => $trucker['ft_tracker_ft_project_id'],
                'ft_flow_ft_campaign_id' => $trucker['ft_tracker_ft_campaign_id'],
                'ft_flow_tm_environment_code' => $trucker['ft_tracker_tm_environment_code'],
                'ft_flow_name' => null,
            ]);
            if (!$flow_result['success']) {
                return $this->finish(HTTPConstants::Status400BadRequest, $flow_result);
            }
        }
        // create event
        $result = Events::collectionStatic()->merge([
            'ft_event_tenant_id' => $trucker['ft_tracker_tenant_id'],
            'ft_event_uuid' => \Db::uuidTenanted($trucker['ft_tracker_tenant_id']),
            'ft_event_timestamp' => \Format::now('timestamp'),
            'ft_event_name' => 'Initialize',
            'ft_event_ft_flow_uuid' => $ft_flow_uuid,
            'ft_event_ft_project_id' => $trucker['ft_tracker_ft_project_id'],
            'ft_event_ft_campaign_id' => $trucker['ft_tracker_ft_campaign_id'],
            'ft_event_tm_applaytype_code' => $trucker['ft_tracker_tm_applaytype_code'],
            'ft_event_tm_environment_code' => $trucker['ft_tracker_tm_environment_code'],
            'ft_event_ft_conversion_code' => 'FT::INIT',
            'ft_event_um_user_id' => null,
            'ft_event_um_user_ip' => \Request::ip(),
            'ft_event_host' => parse_url($this->values['ft_event_url'], PHP_URL_HOST),
            'ft_event_url' => $this->values['ft_event_url'],
            'ft_event_user_agent' => \Request::userAgent(),
        ]);
        return $this->finish(HTTPConstants::Status200OK, $result + [
            'ft_flow_uuid' => $ft_flow_uuid,
        ]);
    }

    /**
     * Track API
     */
    public $postTrack_name = 'Track';
    public $postTrack_description = 'Use this API to track events.';
    public $postTrack_columns = [
        'ft_flow_uuid' => ['required' => true, 'name' => 'Flow UUID', 'domain' => 'uuid', 'null' => true],
        'ft_tracker_uuid' => ['required' => true, 'name' => 'Tracker UUID', 'domain' => 'uuid'],
        'ft_event_url' => ['required' => true, 'name' => 'URL', 'domain' => 'url', 'null' => true],
        'ft_event_name' => ['required' => true, 'name' => 'Event Name', 'domain' => 'name'],
        'ft_evtdetail_values' => ['sometimes' => true, 'name' => 'Event Details', 'type' => 'mixed', 'null' => true],
    ];
    public $postTrack_result_danger = \Validator::RESULT_DANGER;
    public $postTrack_result_success = RESULT_SUCCESS;
    public function postTrack()
    {
        $trucker = Trackers::getStatic([
            'where' => [
                'ft_tracker_uuid' => $this->values['ft_tracker_uuid'],
            ],
            'pk' => null,
            'single_row' => true,
        ]);
        if (!$trucker) {
            return $this->finish(HTTPConstants::Status400BadRequest, [
                'success' => false,
                'error' => ['Tracker not found!'],
            ]);
        }
        // event id
        $ft_event_uuid = \Db::uuidTenanted($trucker['ft_tracker_tenant_id']);
        // parse fields
        $um_user_id = null;
        $fields = $this->values['ft_evtdetail_values'] ?? [];
        $details = [];
        if (is_json($fields)) {
            $fields = json_decode($fields, true);
        }
        if (isset($fields['um_user_id'])) {
            $um_user_id = (int) $fields['um_user_id'];
        }
        foreach ($fields ?? [] as $k => $v) {
            $details[] = [
                'ft_evtdetail_tenant_id' => $trucker['ft_tracker_tenant_id'],
                'ft_evtdetail_ft_event_uuid' => $ft_event_uuid,
                'ft_evtdetail_name' => trim($k),
                'ft_evtdetail_value_json' => json_encode($v),
            ];
        }
        // decode name
        $conversion = Conversions::getStatic([
            'where' => [
                'ft_conversion_tenant_id' => $trucker['ft_tracker_tenant_id'],
                'ft_conversion_name' => trim($this->values['ft_event_name']),
            ],
            'pk' => null,
            'single_row' => true,
        ]);
        $ft_conversion_code = $conversion['ft_conversion_code'] ?? 'FT::OTHER';
        // create event
        $result = Events::collectionStatic()->merge([
            'ft_event_tenant_id' => $trucker['ft_tracker_tenant_id'],
            'ft_event_uuid' => $ft_event_uuid,
            'ft_event_timestamp' => \Format::now('timestamp'),
            'ft_event_name' => trim($this->values['ft_event_name']),
            'ft_event_ft_flow_uuid' => $this->values['ft_flow_uuid'],
            'ft_event_ft_project_id' => $trucker['ft_tracker_ft_project_id'],
            'ft_event_ft_campaign_id' => $trucker['ft_tracker_ft_campaign_id'],
            'ft_event_tm_applaytype_code' => $trucker['ft_tracker_tm_applaytype_code'],
            'ft_event_tm_environment_code' => $trucker['ft_tracker_tm_environment_code'],
            'ft_event_ft_conversion_code' => $ft_conversion_code,
            'ft_event_um_user_id' => $um_user_id,
            'ft_event_um_user_ip' => \Request::ip(),
            'ft_event_host' => parse_url($this->values['ft_event_url'], PHP_URL_HOST),
            'ft_event_url' => $this->values['ft_event_url'],
            'ft_event_user_agent' => \Request::userAgent(),
        ]);
        if ($result['success'] && count($details) > 0) {
            $result = Details::collectionStatic()->mergeMultiple($details);
        }
        return $this->finish(HTTPConstants::Status200OK, [
            'success' => true,
            'error' => [],
        ]);
    }
}
