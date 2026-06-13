<?php
/**
 * Этот файл является частью виджета веб-приложения RosGear.
 * 
 * Файл конфигурации установки виджета.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

return [
    'use'         => FRONTEND,
    'id'          => 'rg.wd.tagcloud',
    'category'    => 'tag',
    'name'        => 'Tag cloud',
    'description' => 'Display tags as a cloud',
    'namespace'   => 'Rg\Widget\TagCloud',
    'path'        => '/rg/rg.wd.tagcloud',
    'locales'     => ['ru_RU', 'en_GB'],
    'events'      => [],
    'required'    => [
        ['php', 'version' => '8.2'],
        ['app', 'code' => 'RG CMS']
    ]
];
