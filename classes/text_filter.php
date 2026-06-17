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
 * @copyright  2019 Rainer Möller
 * @copyright  2025 lern.link GmbH, Vadym Nersesov
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace filter_movingimageembed;

defined('MOODLE_INTERNAL') || die();

/**
 * Text filter for movingimage video embedding.
 */
class text_filter extends \moodle_text_filter {

    /** @var int Lifetime of video player token in seconds */
    const TOKEN_LIFETIME = 30;

    /**
     * Helper function to route option requests to the correct repository.
     *
     * @param string $config Configuration key
     * @return string Configuration value
     */
    public function get_movingimage_option(string $config): string {
        return trim(get_config('filter_movingimageembed', $config));
    }

    /**
     * Configure filter parameters for movingimage video URL.
     *
     * @param string $text Text to filter
     * @param array $options Filter options
     * @return string Filtered text
     */
    public function filter($text, array $options = []) {
        global $PAGE;

        $baseurl = $this->get_movingimage_option('movingimageURL');
        $quotedbase = preg_quote($baseurl, '#');

        // Pattern 1: Standard link format <a href="..."> (non-greedy, supports ' or ")
        $search1 = '#<a[^>]*href=["\']' . $quotedbase . '\?([^"\']*)["\'][^>]*>.*?</a>#is';
        $newtext = preg_replace_callback($search1, [$this, 'callback'], $text);

        // Pattern 2: <video><source src="..."></video> (non-greedy)
        $search2 = '#<video[^>]*>.*?<source[^>]*src=["\']' . $quotedbase . '\?([^"\']*)["\'][^>]*>.*?</video>#is';
        $newtext = preg_replace_callback($search2, [$this, 'video_callback'], $newtext);

        // Pattern 3: <video src="..."></video> (non-greedy)
        $search3 = '#<video[^>]*src=["\']' . $quotedbase . '\?([^"\']*)["\'][^>]*>.*?</video>#is';
        $newtext = preg_replace_callback($search3, [$this, 'video_callback'], $newtext);

        // Pattern 4: Self-closing <video ... />
        $search4 = '#<video[^>]*src=["\']' . $quotedbase . '\?([^"\']*)["\'][^>]*/\s*>#is';
        $newtext = preg_replace_callback($search4, [$this, 'video_callback'], $newtext);

        // No search pattern hit, return original text.
        if (is_null($newtext) or $newtext === $text) {
            return $text;
        }

        // For iframe-only embedding no extra JS is required.

        // Return substituted text.
        return $newtext;
    }

    /**
     * Helper function to generate a valid video player token based on shared secret in config options.
     *
     * @param string $videoid Video ID
     * @param int $exptime Expiration time
     * @param string $sharedsecret Shared secret
     * @return string Generated token
     */
    private function generate_token(string $videoid, int $exptime, string $sharedsecret): string {
        // Generate JSON string.
        $data = sprintf('{"video-id":"%s", "exp-time": %s}', $videoid, $exptime);

        // Calculate hash code.
        $hash = hash_hmac("sha256", $data, hex2bin($sharedsecret));

        // Combine timestamp and hash code.
        return sprintf("%s~%s", $exptime, $hash);
    }

    /**
     * Callback function for video tags: Replace movingimage video tag by movingimage video embed code.
     *
     * @param array $matches Regex matches
     * @return string HTML embed code
     */
    private function video_callback(array $matches): string {
        // Parse the URL parameters from the video source.
        $settings = [];
        $urldecoded = urldecode($matches[1]);
        $entitydecoded = html_entity_decode($urldecoded);
        parse_str($entitydecoded, $settings);

        // Call the main callback with the parsed settings.
        return $this->process_video_embed($settings);
    }

    /**
     * Callback function on search pattern match: Replace movingimage video URL by movingimage video embed code.
     *
     * @param array $matches Regex matches
     * @return string HTML embed code
     */
    private function callback(array $matches): string {
        // Decode URL and store video URL parameters to settings array.
        $settings = [];
        $urldecoded = urldecode($matches[1]);
        $entitydecoded = html_entity_decode($urldecoded);
        parse_str($entitydecoded, $settings);

        return $this->process_video_embed($settings);
    }

    /**
     * Process video embedding with given settings.
     *
     * @param array $settings Video URL parameters
     * @return string HTML embed code
     */
    private function process_video_embed(array $settings): string {
        global $OUTPUT;

        // Validate required parameters.
        if (empty($settings['video-id']) || empty($settings['player-id'])) {
            return '';
        }

        // Get the configured player dimensions, falling back to sensible defaults.
        $width = (int) $this->get_movingimage_option('playerwidth');
        $height = (int) $this->get_movingimage_option('playerheight');
        $actualwidth = ($width > 0) ? $width : 640;

        // Build a responsive aspect ratio for the container. When no explicit
        // height is configured, default to 16:9 so the player keeps the most
        // common video proportions without letterboxing.
        if ($height > 0) {
            $aspectratio = $actualwidth . ' / ' . $height;
        } else {
            $aspectratio = '16 / 9';
        }

        // Get shared secret for token generation.
        $sharedsecret = $this->get_movingimage_option('secret');
        $token = '';
        if (!empty($sharedsecret)) {
            $exptime = time() + self::TOKEN_LIFETIME;
            $token = $this->generate_token($settings['video-id'], $exptime, $sharedsecret);
        }

        // Always use iframe embedding.
        $iframeurl = $this->get_movingimage_option('movingimageURL') . '?video-id=' . urlencode($settings['video-id'])
            . '&player-id=' . urlencode($settings['player-id']);
        if (!empty($token)) {
            $iframeurl .= '&token=' . urlencode($token);
        }

        $context = [
            'src' => $iframeurl,
            'videoid' => $settings['video-id'],
            'maxwidth' => (string) $actualwidth,
            'aspectratio' => $aspectratio,
        ];

        return $OUTPUT->render_from_template('filter_movingimageembed/video_iframe', $context);
    }
}
