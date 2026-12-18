# TeamUp

TeamUp is a responsive web application that helps people find teammates and opponents, organize local sports games, and coordinate with the players who are joining.

## The Problem

Finding enough players for a sports game can be difficult. For example, if eight people want to play a five-a-side football match, they still need two more players. TeamUp lets the organizer publish those open spots so nearby players can find the game and join.

## How It Works

1. **Organize a game.** Choose the sport, date and time, venue or area, and number of open spots. TeamUp can generate the title automatically. Add a custom title, an exact location, a cost, a skill level, a friendly or competitive format, tags, or notes as needed.
2. **Find a game.** Browse upcoming games with open spots for today or tomorrow. Search by keyword, sport, area, day, or earliest start time. Switch to **All games** to see additional listings.
3. **Join from the card.** Select **I want to play** to request a spot. The organizer confirms the request by default. If **Instant booking** is enabled, an available spot is confirmed immediately. A pending or confirmed player can cancel their participation.
4. **Get ready to play.** **My games** groups games under **Playing**, **Waiting**, and **Organizing**. From a confirmed game, players can open directions, download a calendar event, or open the game chat while it is active.

## Key Features

### Games

* Organize, edit, cancel, and bookmark sports games.
* See the sport, start time, venue, and remaining spots on game cards.
* Review pending requests from the organizer's card and approve players from the game page.
* Use **Organize it again** to copy a previous game's details to a new date and time.
* Receive notifications when an organizer confirms a spot, changes the schedule or venue, or cancels an active game. Schedule changes and cancellations are sent to confirmed players.

### Teams and Chat

* Create a team, choose its sport and location, and set an optional member limit.
* Request to join a team. Team owners can approve or decline requests and remove members.
* Send direct messages, chat with active members of a team, or use a shared conversation between two teams. A team owner can start an inter-team conversation.
* Chat with the organizer and confirmed players in a scheduled game's group conversation. It closes two hours after the scheduled start, and the scheduler deletes its messages on the next cleanup run.
* Search and filter conversations, load earlier messages, and see read receipts in direct messages.

### Notifications and Account Settings

* Receive live updates through Laravel Reverb and revisit notifications in the notification center, where they can be marked as read or deleted.
* Register with email and password or sign in with Google when configured.
* Update your name, avatar, and location, confirm a new email address, change your password, or delete your account after confirmation.
* Switch between English and Greek in Settings. The language preference is saved to your account.
* Use the responsive green-and-black interface in Light, Dark, or System mode. The floating navigation has a central **+** button for creating a game or team.

## Goal

TeamUp makes it easier to go from finding an open spot to showing up at the right place and time. It gives individual players, organizers, and sports teams one place to plan games and stay in touch.

## Technologies

### Backend

* **Laravel 12** and **PHP 8.2+**
* **PostgreSQL** for local application data and **SQLite** for the test suite
* **Laravel Reverb**, broadcasting, notifications, queues, and scheduling
* **Laravel Socialite** for Google sign-in

### Frontend

* **Blade**, **Livewire 4**, and **Alpine.js**
* **Tailwind CSS 4**, **JavaScript**, and **Vite**
* **Laravel Echo** for live subscriptions

### Maps

* **Mapbox** for place lookup and game maps

## Local Development

Install PHP with the PostgreSQL PDO driver, Composer, PostgreSQL, and a Node.js version supported by the locked Vite release (20.19+ in the 20.x series or 22.12+).

### Setup

1. Run `composer install` and `npm ci`.
2. Copy `.env.example` to `.env` and run `php artisan key:generate` on a fresh setup.
3. Start PostgreSQL and create an empty database. Set `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. Set `APP_URL=http://127.0.0.1:8000` for the local server.
4. Run `php artisan migrate` and `php artisan storage:link` to make public uploads available.

### Optional Services

* **Google sign-in.** Set `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GOOGLE_REDIRECT`. The redirect URL should match the registered callback, such as `http://127.0.0.1:8000/auth/google/callback`.
* **Maps and place lookup.** Set `MAPBOX_API_KEY` to your Mapbox access token.
* **Email confirmation.** The example configuration uses `MAIL_MAILER=log`, which writes messages to the application log. Configure your mail transport to deliver confirmation links to inboxes.
* **Live updates.** Set `BROADCAST_CONNECTION=reverb` and configure the server and browser to use the same Reverb app key. Keep the app secret on the server.

```dotenv
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=teamup-local
REVERB_APP_KEY=replace-with-a-local-app-key
REVERB_APP_SECRET=replace-with-a-local-secret
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### Run the App

Start these commands in separate terminals from the project root.

```sh
php artisan serve
npm run dev
php artisan queue:listen --tries=1 --timeout=0
php artisan reverb:start
php artisan schedule:work
```

Open [TeamUp locally](http://127.0.0.1:8000). The queue worker processes queued jobs, Reverb serves WebSocket connections, and the scheduler runs the expired game chat cleanup every minute. A deployed environment can run `php artisan schedule:run` once per minute instead of using `schedule:work`.

Run `php artisan test` to run the test suite and `npm run build` to build production frontend assets.

## Development Status

TeamUp is under active development. See [LICENSE](LICENSE) for the repository's license terms.
