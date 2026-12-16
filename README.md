# Information Centre

**Information Centre** is a local plugin for Moodle that enables the management and display of information within
the Moodle platform. It offers functions for creating, updating and deleting messages, as well as for defining
message categories and visibility options based on user roles.

## Features

- APIs for creating, updating and deleting messages
- Definition of message categories
- Control of message visibility based on user roles
- Clean-up of old messages via cron job
- Provision of web service functions for external message management

## Installation

1. Clone the repository into the `/local/information_center` directory of the Moodle installation.
2. Go to **Site administration → Notifications** to start the installation or run
   `admin/cli/upgrade.php`.

### Requirements

None

## Configuration

The plugin adds its own category **Information Center** to the site administration with a switch to enable or
disable all notifications.

## Usage

- Users see their messages at `/r.php/local_information_center/inbox`.
- Administrators manage messages at `/r.php/local_information_center/notifications`.
- On sites with the Moodle router configured, the `/r.php` prefix can be omitted.
- Messages can be made visible to different user roles (e.g. students, teachers, managers, administrators).
- The plugin enables administrators to communicate important information to specific user groups in a targeted manner.

## Rights

This plugin defines the following rights:

| Name                                                      | Description                                          | Standard role           |
|-----------------------------------------------------------|------------------------------------------------------|-------------------------|
| `local/information_center:read_student_messages`          | Allows the user to read messages for students        | Authenticated users     |
| `local/information_center:read_teacher_messages`          | Allows the user to read messages for teachers        | Editingteacher, Teacher |
| `local/information_center:read_manager_messages`          | Allows the user to read messages for managers        | Manager                 |
| `local/information_center:read_admin_messages`            | Allows the user to read messages for administrators  |                         |
| `local/information_center:update_or_create_messages`      | Allows the user to create and update messages        |                         |
| `local/information_center:delete_messages`                | Allows the user to delete messages                   |                         |
| `local/information_center:can_view_message_control_board` | Allows the user to open the message management page  |                         |

## Cron jobs

This plugin defines the following cron jobs:

| Task class                                            | Description                     | Default schedule     |
|-------------------------------------------------------|---------------------------------|----------------------|
| `local_information_center\tasks\notification_cleanup` | Clears old and expired messages | Daily (at 2:00 a.m.) |

## Web Services

This plugin provides the web service function `local_information_center_create_message` (service
`local_information_center_write_api`) to send a notification to specified users.

It also provides the following REST routes (`POST`, below `/r.php/api/rest/v2/local_information_center`):

| Route                        | Description                                 |
|------------------------------|---------------------------------------------|
| `/messages/{uuid}/renotify`  | Reset the read status of a notification.    |
| `/notifications/{uuid}`      | Create or update a notification.            |

## License

This plugin is licensed under [GNU General Public License v3.0](https://www.gnu.org/licenses/gpl-3.0.en.html).

## Credits

Author:

- Konrad Ebel ([konrad.ebel@oncampus.de](mailto:konrad.ebel@oncampus.de))
- Jonas Reuter ([jonas.reuter@oncampus.de](mailto:jonas.reuter@oncampus.de))
