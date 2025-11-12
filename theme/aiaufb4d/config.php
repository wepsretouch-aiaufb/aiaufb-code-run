<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Theme configuration for the AIAUFB 4D Ultra Theme.
 *
 * @package   theme_aiaufb4d
 * @copyright 2024
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$THEME->name = 'aiaufb4d';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->enable_dock = false;
$THEME->yuicssmodules = [];
$THEME->supportscssoptimisation = false;
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->csstreepostprocessors = [];
$THEME->javascripts_footer = [];
$THEME->rarrow = '\u25b6';
$THEME->larrow = '\u25c0';

$THEME->layouts = [
    'frontpage' => [
        'file' => 'frontpage',
        'regions' => ['content'],
        'defaultregion' => 'content',
        'options' => ['nonavbar' => true],
    ],
    'course' => [
        'file' => 'columns2',
        'regions' => ['side-pre', 'side-post'],
        'defaultregion' => 'side-pre',
    ],
    'coursecategory' => [
        'file' => 'columns2',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ],
    'incourse' => [
        'file' => 'columns2',
        'regions' => ['side-pre', 'side-post'],
        'defaultregion' => 'side-pre',
    ],
    'admin' => [
        'file' => 'columns2',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ],
    'mydashboard' => [
        'file' => 'columns2',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ],
    'login' => [
        'file' => 'login',
        'regions' => [],
        'options' => ['nonavbar' => true],
    ],
];

$THEME->scss = function($theme) {
    return theme_aiaufb4d_get_main_scss_content($theme);
};

$THEME->prescsscallback = 'theme_aiaufb4d_get_pre_scss';
$THEME->extrascsscallback = 'theme_aiaufb4d_get_extra_scss';
$THEME->preventscache = false;
