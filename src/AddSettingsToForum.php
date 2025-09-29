<?php

/*
 * This file is part of custom/groups-list.
 *
 * Copyright (c) 2024 Custom Developer.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Custom\GroupsList;

use Flarum\Api\Serializer\ForumSerializer;
use Flarum\Extend;

class AddSettingsToForum
{
    public function __invoke(ForumSerializer $serializer, $forum, array $attributes)
    {
        // 将设置添加到论坛API响应中
        $attributes['custom-discussions-item.enable_author_avatar'] = app('flarum.settings')->get('custom-discussions-item.enable_author_avatar', true);
        $attributes['custom-groups-list.enable_groups_list'] = app('flarum.settings')->get('custom-groups-list.enable_groups_list', true);
        $attributes['custom-groups-list.groups_list'] = app('flarum.settings')->get('custom-groups-list.groups_list', true);
        $attributes['custom-groups-list.max_groups_list'] = (int) app('flarum.settings')->get('custom-groups-list.max_groups_list', 5);
        $attributes['custom-discussions-item.avatar_size'] = (int) app('flarum.settings')->get('custom-discussions-item.avatar_size', 24);

        return $attributes;
    }
}
