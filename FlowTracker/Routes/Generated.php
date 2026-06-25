<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

use Numbers\FlowTracker\FlowTracker\Controller\Pixel;

Route::uri('F/T Pixel Tracking', '/nf_ft_pixel_tracking', 'Index', Route::HTTP_REQUEST_METHOD_ALL, [Pixel::class, 'Index'])
->acl('Public')
->acl('Not Authorized')
->acl('Authorized')
->acl('Route Alias:ft.pixel.tracking');
