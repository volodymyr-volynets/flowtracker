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

class Conversions extends Base
{
    public $form_link = 'ft_conversions';
    public $module_code = 'FT';
    public $title = 'F/T Conversions Form';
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
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'ft_conversion_id' => [
                'ft_conversion_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 95, 'navigation' => true],
                'ft_conversion_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ft_conversion_name' => [
                'ft_conversion_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'ft_conversion_parent_ft_conversion_code' => [
                'ft_conversion_parent_ft_conversion_code' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Parent', 'domain' => 'group_code', 'null' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversions', 'options_options' => ['i18n' => 'skip_sorting']],
                'ft_conversion_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 15],
                'ft_conversion_ft_convtype_code' => ['order' => 3, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 35, 'method' => 'select', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversion\ConversionTypes', 'options_options' => ['i18n' => 'skip_sorting']],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'FT Conversions',
        'model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversions'
    ];

    public function validate(& $form)
    {

    }
}
