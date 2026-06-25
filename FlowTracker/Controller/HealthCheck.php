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

class HealthCheck extends Controller
{
    public $title = 'Health Check';

    public function actionIndex()
    {
        \Layout::renderAs('OK - F/T Flow Tracker', 'text/plain', ['status' => 200]);
    }
}
