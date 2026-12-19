<?php

/**
 * Old keystone_core_* names, kept so a child theme or snippet that called them still works.
 * They were renamed to the plugin's own acreline_core_ prefix in 1.0.2.
 */
defined('ABSPATH') || exit;

/**
 * @deprecated 1.0.2 Use acreline_core_register_post_types().
 */
function keystone_core_register_post_types(): void
{
    _deprecated_function(__FUNCTION__, '1.0.2', 'acreline_core_register_post_types');
    acreline_core_register_post_types();
}

/**
 * @deprecated 1.0.2 Use acreline_core_create_booking_request().
 *
 * @return WP_REST_Response|WP_Error
 */
function keystone_core_create_booking_request(WP_REST_Request $request)
{
    _deprecated_function(__FUNCTION__, '1.0.2', 'acreline_core_create_booking_request');

    return acreline_core_create_booking_request($request);
}
