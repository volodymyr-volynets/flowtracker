<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Controller;

use Object\Controller;
use Numbers\FlowTracker\FlowTracker\Model\Trackers;
use Numbers\FlowTracker\FlowTracker\Model\Flows;
use Numbers\FlowTracker\FlowTracker\Model\Conversions;
use Numbers\FlowTracker\FlowTracker\Model\Events;

class Pixel extends Controller
{
    public $title = 'Pixel';

    #[\Route(array('uri' => '/nf_ft_pixel_tracking', 'name' => 'F/T Pixel Tracking', 'icon' => 'fa-regular fa-file-image', 'group' => array('FT', 'Flow Tracker'), 'route_alias' => 'ft.pixel.tracking', 'acl' => array('public' => 1, 'authorized' => 1)))]
    public function actionIndex()
    {
        $im = @imagecreate(1, 1);
        $color = imagecolorallocate($im, 255, 0, 0);
        do {
            $input = \Request::input();
            if (empty($input['ft_event_name']) || empty($input['ft_tracker_uuid'])) {
                break;
            }
            // load tracker
            $trucker = Trackers::getStatic([
                'where' => [
                    'ft_tracker_uuid' => $input['ft_tracker_uuid'],
                ],
                'pk' => null,
                'single_row' => true,
            ]);
            if (!$trucker) {
                break;
            }
            // create flow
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
                break;
            }
            // decode name
            $conversion = Conversions::getStatic([
                'where' => [
                    'ft_conversion_tenant_id' => $trucker['ft_tracker_tenant_id'],
                    'ft_conversion_name' => trim($input['ft_event_name']),
                ],
                'pk' => null,
                'single_row' => true,
            ]);
            $ft_conversion_code = $conversion['ft_conversion_code'] ?? 'FT::PIXEL';
            // create event
            $ft_event_uuid = \Db::uuidTenanted($trucker['ft_tracker_tenant_id']);
            $event_result = Events::collectionStatic()->merge([
                'ft_event_tenant_id' => $trucker['ft_tracker_tenant_id'],
                'ft_event_uuid' => $ft_event_uuid,
                'ft_event_timestamp' => \Format::now('timestamp'),
                'ft_event_name' => trim($input['ft_event_name']),
                'ft_event_ft_flow_uuid' => $ft_flow_uuid,
                'ft_event_ft_project_id' => $trucker['ft_tracker_ft_project_id'],
                'ft_event_ft_campaign_id' => $trucker['ft_tracker_ft_campaign_id'],
                'ft_event_tm_applaytype_code' => $trucker['ft_tracker_tm_applaytype_code'],
                'ft_event_tm_environment_code' => $trucker['ft_tracker_tm_environment_code'],
                'ft_event_ft_conversion_code' => $ft_conversion_code,
                'ft_event_um_user_id' => $input['um_user_id'] ?? null,
                'ft_event_um_user_ip' => \Request::ip(),
                'ft_event_host' => null,
                'ft_event_url' => null,
                'ft_event_user_agent' => \Request::userAgent(),
            ]);
            if (!$event_result['success']) {
                break;
            }
            // success
            $color = imagecolorallocate($im, 0, 0, 255);
        } while (0);
        // generate image
        header("Content-Type: image/png");
        imagesetpixel($im, 0, 0, $color);
        imagepng($im);
        imagedestroy($im);
        exit;
    }
}
