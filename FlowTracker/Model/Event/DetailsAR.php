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

use Object\ActiveRecord;

class DetailsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Details::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_evtdetail_tenant_id','ft_evtdetail_ft_event_uuid','ft_evtdetail_name'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_evtdetail_tenant_id = null {
        get => $this->ft_evtdetail_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_evtdetail_tenant_id', $value);
            $this->ft_evtdetail_tenant_id = $value;
        }
    }

    /**
     * Event UUID
     *
     *
     *
     * {domain{uuid}}
     *
     * @var string|null Domain: uuid Type: char
     */
    public string|null $ft_evtdetail_ft_event_uuid = null {
        get => $this->ft_evtdetail_ft_event_uuid;
        set {
            $this->setFullPkAndFilledColumn('ft_evtdetail_ft_event_uuid', $value);
            $this->ft_evtdetail_ft_event_uuid = $value;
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
    public string|null $ft_evtdetail_name = null {
        get => $this->ft_evtdetail_name;
        set {
            $this->setFullPkAndFilledColumn('ft_evtdetail_name', $value);
            $this->ft_evtdetail_name = $value;
        }
    }

    /**
     * Value
     *
     *
     *
     *
     *
     * @var mixed Type: json
     */
    public mixed $ft_evtdetail_value_json = null {
        get => $this->ft_evtdetail_value_json;
        set {
            $this->setFullPkAndFilledColumn('ft_evtdetail_value_json', $value);
            $this->ft_evtdetail_value_json = $value;
        }
    }
}
