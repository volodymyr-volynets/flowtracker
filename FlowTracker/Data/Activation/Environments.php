<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Data\Activation;

use Object\Import;

class Environments extends Import
{
    public $data = [
        'tm_environments' => [
            'options' => [
                'pk' => ['tm_environment_tenant_id', 'tm_environment_code'],
                'model' => '\Numbers\Tenants\Tenants\Model\Environments',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'tm_environment_tenant_id' => null,
                    'tm_environment_code' => 'FT::DEVELOPMENT',
                    'tm_environment_name' => 'F/T Development',
                    'tm_environment_module_code' => 'FT',
                    'tm_environment_order' => 1000,
                    'tm_environment_development' => 1,
                    'tm_environment_testing' => 0,
                    'tm_environment_production' => 0,
                    'tm_environment_inactive' => 0,
                ],
                [
                    'tm_environment_tenant_id' => null,
                    'tm_environment_code' => 'FT::TESTING',
                    'tm_environment_name' => 'F/T Testing',
                    'tm_environment_module_code' => 'FT',
                    'tm_environment_order' => 2000,
                    'tm_environment_development' => 0,
                    'tm_environment_testing' => 1,
                    'tm_environment_production' => 0,
                    'tm_environment_inactive' => 0,
                ],
                [
                    'tm_environment_tenant_id' => null,
                    'tm_environment_code' => 'FT::DEMO',
                    'tm_environment_name' => 'F/T Demo',
                    'tm_environment_module_code' => 'FT',
                    'tm_environment_order' => 3000,
                    'tm_environment_development' => 0,
                    'tm_environment_testing' => 1,
                    'tm_environment_production' => 0,
                    'tm_environment_inactive' => 0,
                ],
                [
                    'tm_environment_tenant_id' => null,
                    'tm_environment_code' => 'FT::PRODUCTION',
                    'tm_environment_name' => 'F/T Production',
                    'tm_environment_module_code' => 'FT',
                    'tm_environment_order' => 4000,
                    'tm_environment_development' => 0,
                    'tm_environment_testing' => 0,
                    'tm_environment_production' => 1,
                    'tm_environment_inactive' => 0,
                ],
            ]
        ],
        'tm_application_layer_types' => [
            'options' => [
                'pk' => ['tm_applaytype_tenant_id', 'tm_applaytype_code'],
                'model' => '\Numbers\Tenants\Tenants\Model\ApplicationLayerTypes',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::BACKEND',
                    'tm_applaytype_name' => 'F/T Backend',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 1000,
                    'tm_applaytype_inactive' => 0
                ],
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::FRONTEND',
                    'tm_applaytype_name' => 'F/T Frontend',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 2000,
                    'tm_applaytype_inactive' => 0
                ],
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::CONSOLE',
                    'tm_applaytype_name' => 'F/T Console (Make)',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 3000,
                    'tm_applaytype_inactive' => 0
                ],
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::MVC',
                    'tm_applaytype_name' => 'F/T MVC',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 4000,
                    'tm_applaytype_inactive' => 0
                ],
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::SITES',
                    'tm_applaytype_name' => 'F/T Sites',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 5000,
                    'tm_applaytype_inactive' => 0
                ],
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::AI',
                    'tm_applaytype_name' => 'F/T Artificial Intelligence',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 6000,
                    'tm_applaytype_inactive' => 0
                ],
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::OFFLINE',
                    'tm_applaytype_name' => 'F/T Offline',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 7000,
                    'tm_applaytype_inactive' => 0
                ],
                [
                    'tm_applaytype_tenant_id' => null,
                    'tm_applaytype_code' => 'FT::CHAT',
                    'tm_applaytype_name' => 'F/T Chat',
                    'tm_applaytype_module_code' => 'FT',
                    'tm_applaytype_order' => 8000,
                    'tm_applaytype_inactive' => 0
                ],
            ]
        ],
        'ft_conversions' => [
            'options' => [
                'pk' => ['ft_conversion_tenant_id', 'ft_conversion_code'],
                'model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversions',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'ft_conversion_tenant_id' => null,
                    'ft_conversion_code' => 'FT::INIT',
                    'ft_conversion_parent_ft_conversion_code' => null,
                    'ft_conversion_name' => 'Initialize',
                    'ft_conversion_order' => -32000,
                    'ft_conversion_ft_convtype_code' => 'FT::INIT',
                    'ft_conversion_inactive' => 0
                ],
                [
                    'ft_conversion_tenant_id' => null,
                    'ft_conversion_code' => 'FT::VIEWS',
                    'ft_conversion_parent_ft_conversion_code' => null,
                    'ft_conversion_name' => 'Views',
                    'ft_conversion_order' => 1000,
                    'ft_conversion_ft_convtype_code' => 'FT::WEBSITE_VIEWS',
                    'ft_conversion_inactive' => 0
                ],
                [
                    'ft_conversion_tenant_id' => null,
                    'ft_conversion_code' => 'FT::WEBSITE_VIEWS',
                    'ft_conversion_parent_ft_conversion_code' => 'FT::VIEWS',
                    'ft_conversion_name' => 'Website Views',
                    'ft_conversion_order' => 2000,
                    'ft_conversion_ft_convtype_code' => 'FT::WEBSITE_VIEWS',
                    'ft_conversion_inactive' => 0
                ],
                [
                    'ft_conversion_tenant_id' => null,
                    'ft_conversion_code' => 'FT::MOBILE_VIEWS',
                    'ft_conversion_parent_ft_conversion_code' => 'FT::VIEWS',
                    'ft_conversion_name' => 'Mobile Views',
                    'ft_conversion_order' => 3000,
                    'ft_conversion_ft_convtype_code' => 'FT::WEBSITE_VIEWS',
                    'ft_conversion_inactive' => 0
                ],
                [
                    'ft_conversion_tenant_id' => null,
                    'ft_conversion_code' => 'FT::PIXEL',
                    'ft_conversion_parent_ft_conversion_code' => null,
                    'ft_conversion_name' => 'Pixel',
                    'ft_conversion_order' => 99_000,
                    'ft_conversion_ft_convtype_code' => 'FT::PIXEL',
                    'ft_conversion_inactive' => 0
                ],
                [
                    'ft_conversion_tenant_id' => null,
                    'ft_conversion_code' => 'FT::OTHER',
                    'ft_conversion_parent_ft_conversion_code' => null,
                    'ft_conversion_name' => 'Other',
                    'ft_conversion_order' => 100_000,
                    'ft_conversion_ft_convtype_code' => 'FT::OTHER',
                    'ft_conversion_inactive' => 0
                ],
            ]
        ]
    ];
}
