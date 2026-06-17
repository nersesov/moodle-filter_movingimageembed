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
 * movingimage Video filter plugin.
 *
 * @package    filter_movingimageembed
 * @copyright  2017 Rainer M�ller
 * @copyright  2025 lern.link GmbH, Vadym Nersesov
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['filtername'] = 'movingimage Video Filter';
$string['videoplayer'] = 'movingimage video player';
$string['filtername_help'] = 'Substitute movingimage video URLs to embed video players';
$string['configfilter'] = 'Configuration for movingimage video filter';
$string['playerwidth'] = 'Maximum width';
$string['playerwidth_desc'] = 'Maximum player width in px. The player is responsive and scales down to fit the container; it never grows wider than this value.';
$string['playerheight'] = 'Height';
$string['playerheight_desc'] = 'Reference height in px used together with the width to define the aspect ratio the responsive player keeps. Leave empty or 0 to use the standard 16:9 ratio (recommended for most videos).';
$string['movingimageURL'] = 'URL';
$string['movingimageURL_desc'] = 'Base URL of movingimage video links, e.g. https://e.video-cdn.net/video';
$string['secret'] = 'Shared secret';
$string['secret_desc'] = 'Shared secret for token-protected video delivery (optional).';
