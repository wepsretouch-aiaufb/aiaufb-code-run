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
 * Library functions for the AIAUFB 4D Ultra Theme.
 *
 * @package   theme_aiaufb4d
 * @copyright 2024
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Loads the main SCSS content for the theme.
 *
 * @param theme_config $theme Theme config.
 * @return string
 */
function theme_aiaufb4d_get_main_scss_content($theme): string {
    global $CFG;

    $scss = '';

    // Load the preset file first.
    $presetfile = isset($theme->settings->preset) ? $theme->settings->preset : 'aiaufb4d.scss';
    $presetfilepath = $CFG->dirroot . '/theme/aiaufb4d/scss/preset/' . $presetfile;
    if (file_exists($presetfilepath)) {
        $scss .= file_get_contents($presetfilepath);
    }

    // Append the custom theme styling.
    $custompath = $CFG->dirroot . '/theme/aiaufb4d/scss/aiaufb4d.scss';
    if (file_exists($custompath)) {
        $scss .= "\n" . file_get_contents($custompath);
    }

    return $scss;
}

/**
 * Provides SCSS to be included before the main SCSS compilation.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_aiaufb4d_get_pre_scss($theme): string {
    $scssoverride = '';
    if (!empty($theme->settings->brandcolor)) {
        $scssoverride .= '$brand-primary: ' . $theme->settings->brandcolor . "!default;\n";
    }
    return $scssoverride;
}

/**
 * Provides SCSS to be included after the main SCSS compilation.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_aiaufb4d_get_extra_scss($theme): string {
    return '';
}

/**
 * Injects additional data into the frontpage template context.
 *
 * @param renderer_base $output
 * @param moodle_page $page
 * @return array
 */
function theme_aiaufb4d_get_frontpage_context(renderer_base $output, moodle_page $page): array {
    global $SITE, $USER;

    $isloggedin = isloggedin() && !isguestuser();
    $welcomeuser = $isloggedin ? fullname($USER) : get_string('welcomevisitor', 'theme_aiaufb4d');

    return [
        'sitename' => format_string($SITE->fullname, true, ['context' => context_course::instance(SITEID)]),
        'welcomeuser' => $welcomeuser,
        'isloggedin' => $isloggedin,
        'hero' => [
            'title' => get_string('herotitle', 'theme_aiaufb4d'),
            'subtitle' => get_string('herosubtitle', 'theme_aiaufb4d'),
            'media' => [
                'webm' => 'https://cdn.coverr.co/videos/coverr-electric-blue-1080p?download=1',
                'mp4' => 'https://cdn.coverr.co/videos/coverr-electric-blue-1080p?download=1',
            ],
            'primarycta' => [
                'text' => get_string('heroprimarycta', 'theme_aiaufb4d'),
                'url' => new moodle_url('/course/index.php'),
            ],
            'secondarycta' => [
                'text' => get_string('herosecondarycta', 'theme_aiaufb4d'),
                'url' => new moodle_url('/course/view.php?id=1'),
            ],
        ],
        'sections' => [
            'featured' => [
                'title' => get_string('featuredcourses', 'theme_aiaufb4d'),
                'subtitle' => get_string('featuredcoursessub', 'theme_aiaufb4d'),
            ],
            'about' => [
                'title' => get_string('abouttitle', 'theme_aiaufb4d'),
                'body' => get_string('aboutbody', 'theme_aiaufb4d'),
            ],
            'testimonials' => [
                'title' => get_string('testimonialstitle', 'theme_aiaufb4d'),
                'items' => theme_aiaufb4d_get_testimonials(),
            ],
            'cta' => [
                'title' => get_string('ctatitle', 'theme_aiaufb4d'),
                'body' => get_string('ctabody', 'theme_aiaufb4d'),
                'button' => [
                    'text' => get_string('ctabutton', 'theme_aiaufb4d'),
                    'url' => new moodle_url('/enrol/index.php?id=1'),
                ],
            ],
        ],
    ];
}

/**
 * Provides placeholder testimonial content.
 *
 * @return array[]
 */
function theme_aiaufb4d_get_testimonials(): array {
    return [
        [
            'quote' => get_string('testimonial1', 'theme_aiaufb4d'),
            'name' => get_string('testimonial1name', 'theme_aiaufb4d'),
            'title' => get_string('testimonial1title', 'theme_aiaufb4d'),
        ],
        [
            'quote' => get_string('testimonial2', 'theme_aiaufb4d'),
            'name' => get_string('testimonial2name', 'theme_aiaufb4d'),
            'title' => get_string('testimonial2title', 'theme_aiaufb4d'),
        ],
        [
            'quote' => get_string('testimonial3', 'theme_aiaufb4d'),
            'name' => get_string('testimonial3name', 'theme_aiaufb4d'),
            'title' => get_string('testimonial3title', 'theme_aiaufb4d'),
        ],
    ];
}

/**
 * Adds JS requirements for the frontpage experience.
 *
 * @param moodle_page $page
 */
function theme_aiaufb4d_page_init(moodle_page $page): void {
    if ($page->pagetype !== 'site-index') {
        return;
    }

    $page->requires->js_call_amd('theme_aiaufb4d/frontpage', 'init');
    $page->requires->js(new moodle_url('https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js'));
    $page->requires->css(new moodle_url('https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css'));
    $page->requires->js(new moodle_url('https://cdn.jsdelivr.net/npm/scrollreveal'));
}
