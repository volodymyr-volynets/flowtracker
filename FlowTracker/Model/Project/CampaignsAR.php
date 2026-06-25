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

use Object\ActiveRecord;

class CampaignsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Campaigns::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_prjcamgn_tenant_id','ft_prjcamgn_ft_project_id','ft_prjcamgn_ft_campaign_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_prjcamgn_tenant_id = null {
        get => $this->ft_prjcamgn_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_prjcamgn_tenant_id', $value);
            $this->ft_prjcamgn_tenant_id = $value;
        }
    }

    /**
     * Project #
     *
     *
     *
     * {domain{project_id}}
     *
     * @var int|null Domain: project_id Type: bigint
     */
    public int|null $ft_prjcamgn_ft_project_id = null {
        get => $this->ft_prjcamgn_ft_project_id;
        set {
            $this->setFullPkAndFilledColumn('ft_prjcamgn_ft_project_id', $value);
            $this->ft_prjcamgn_ft_project_id = $value;
        }
    }

    /**
     * Campaign #
     *
     *
     *
     * {domain{campaign_id}}
     *
     * @var int|null Domain: campaign_id Type: integer
     */
    public int|null $ft_prjcamgn_ft_campaign_id = null {
        get => $this->ft_prjcamgn_ft_campaign_id;
        set {
            $this->setFullPkAndFilledColumn('ft_prjcamgn_ft_campaign_id', $value);
            $this->ft_prjcamgn_ft_campaign_id = $value;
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
    public int|null $ft_prjcamgn_inactive = 0 {
        get => $this->ft_prjcamgn_inactive;
        set {
            $this->setFullPkAndFilledColumn('ft_prjcamgn_inactive', $value);
            $this->ft_prjcamgn_inactive = $value;
        }
    }
}
