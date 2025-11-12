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
 * Frontpage layout.
 *
 * @package   theme_aiaufb4d
 * @copyright 2024
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$PAGE->add_body_class('aiaufb4d');
$bodyattributes = $OUTPUT->body_attributes(['aiaufb4d']);
$templatecontext = theme_aiaufb4d_get_frontpage_context($OUTPUT, $PAGE);
$templatecontext['output'] = $OUTPUT;
$templatecontext['bodyattributes'] = $bodyattributes;
$templatecontext['header'] = $OUTPUT->header();
$templatecontext['footer'] = $OUTPUT->footer();
$templatecontext['standardtopofbodyhtml'] = $OUTPUT->standard_top_of_body_html();
$templatecontext['standardaftermainregionhtml'] = $OUTPUT->standard_after_main_region_html();

// Render using the dedicated frontpage template.
echo $OUTPUT->render_from_template('theme_aiaufb4d/frontpage', $templatecontext);
