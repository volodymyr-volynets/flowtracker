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

use Object\ActiveRecord;

class ConversionsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Conversions::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_conversion_tenant_id','ft_conversion_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_conversion_tenant_id = null {
        get => $this->ft_conversion_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_conversion_tenant_id', $value);
            $this->ft_conversion_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $ft_conversion_code = null {
        get => $this->ft_conversion_code;
        set {
            $this->setFullPkAndFilledColumn('ft_conversion_code', $value);
            $this->ft_conversion_code = $value;
        }
    }

    /**
     * Parent Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $ft_conversion_parent_ft_conversion_code = null {
        get => $this->ft_conversion_parent_ft_conversion_code;
        set {
            $this->setFullPkAndFilledColumn('ft_conversion_parent_ft_conversion_code', $value);
            $this->ft_conversion_parent_ft_conversion_code = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $ft_conversion_name = null {
        get => $this->ft_conversion_name;
        set {
            $this->setFullPkAndFilledColumn('ft_conversion_name', $value);
            $this->ft_conversion_name = $value;
        }
    }

    /**
     * Order
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $ft_conversion_order = 0 {
        get => $this->ft_conversion_order;
        set {
            $this->setFullPkAndFilledColumn('ft_conversion_order', $value);
            $this->ft_conversion_order = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\FlowTracker\FlowTracker\Model\Conversion\ConversionTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $ft_conversion_ft_convtype_code = null {
        get => $this->ft_conversion_ft_convtype_code;
        set {
            $this->setFullPkAndFilledColumn('ft_conversion_ft_convtype_code', $value);
            $this->ft_conversion_ft_convtype_code = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ft_conversion_inactive = 0 {
        get => $this->ft_conversion_inactive;
        set {
            $this->setFullPkAndFilledColumn('ft_conversion_inactive', $value);
            $this->ft_conversion_inactive = $value;
        }
    }
}
