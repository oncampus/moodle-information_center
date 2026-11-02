<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_information_center\local;

use context_system;
use core\clock;
use core\di;
use core\hook\di_configuration;
use core\hook\navigation\primary_extend;
use local_information_center\notification\contracts\NotificationCategory;
use local_information_center\notification\contracts\NotificationManager;
use local_information_center\notification\contracts\NotificationsRead;
use local_information_center\notification\notification_category_manager;
use local_information_center\notification\notification_manager;
use local_information_center\notification\notifications_read;
use local_information_center\route\controller\paths;
use moodle_database;
use moodle_url;
use navigation_node;

/**
 * Hook callbacks for the plugin local_information_center
 *
 * @author     Konrad Ebel <konrad.ebel@oncampus.de>
 * @copyright  2025, onCampus GmbH <support@oncampus.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Defined DI Configurations
     *
     * @param di_configuration $config DI Hook
     * @return void
     */
    public static function di_configuration(di_configuration $config): void {
        $config->add_definition(
            id: NotificationsRead::class,
            definition: function (
                moodle_database $db,
                clock $clock,
            ): NotificationsRead {
                return new notifications_read($db, $clock);
            }
        );

        $config->add_definition(
            id: NotificationCategory::class,
            definition: function (
                moodle_database $db,
            ): NotificationCategory {
                return new notification_category_manager($db);
            }
        );

        $config->add_definition(
            id: NotificationManager::class,
            definition: function (
                clock $clock,
                moodle_database $db,
            ): NotificationManager {
                return new notification_manager($clock, $db);
            }
        );
    }

    /**
     * Adds a tab to the main navigation to come to the information center
     *
     * @param primary_extend $hook the primary_extend hook object
     */
    public static function extend_primary_navigation(primary_extend $hook): void {
        global $PAGE, $USER;

        if (
            !has_any_capability([
                'local/information_center:read_student_messages',
                'local/information_center:read_teacher_messages',
                'local/information_center:read_manager_messages',
                'local/information_center:read_admin_messages',
            ], context_system::instance())
        ) {
            return;
        }

        // Data: unread count for current user.
        $readmng = di::get(NotificationsRead::class);
        $unread = $readmng->count_unread($USER->id);

        // Plain text label, since Moodle 5.3 renders top-level nav labels as text (bell and badge are in styles.css).
        $node = navigation_node::create(
            get_string('overview:title', 'local_information_center'),
            paths::user_dashboard(),
            navigation_node::TYPE_CUSTOM,
            null,
            'local_information_center'
        );

        // Badge only when there are unread items, its text is handed to styles.css as a custom property.
        if ($unread > 0) {
            $node->title = get_string('navigationnode:unreadcount', 'local_information_center', $unread);
            $PAGE->requires->js_init_code(
                "document.documentElement.style.setProperty('--infocenter-unread', " .
                json_encode('"' . ($unread > 99 ? '99+' : $unread) . '"') . ");"
            );
        }

        $hook->get_primaryview()->add_node($node);
    }
}
