/**
 * MovingImage video player initializer module.
 *
 * @module     filter_movingimageembed/player_initializer
 * @copyright  2019 Rainer Möller
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([], function() {
    'use strict';

    /**
     * Initialize movingimage video players.
     */
    var initializePlayers = function() {
        if (typeof window.mi24 !== "undefined" && typeof window.mi24.initializePlayers === "function") {
            window.mi24.initializePlayers();
        }
    };

    return {
        init: function() {
            // Initialize players when DOM is ready.
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializePlayers);
            } else {
                // DOM is already ready.
                initializePlayers();
            }
        }
    };
});
