# Blog

A simple blog application built with PHP and SQLite.

## Requirements

- PHP 8.0+
- SQLite 3

## Setup

This project uses a dev container. The environment is configured in `.devcontainer/`:
- `Dockerfile` - Alpine Linux with PHP and SQLite support
- `devcontainer.json` - Dev container configuration with PHP dev server on port 8000

### Quick Start

1. Open the project in a dev container (VS Code)
2. The PHP dev server will start automatically on `http://localhost:8000`
3. Access the blog application at `http://localhost:8000`

## Database

The database is initialized with SQLite using migration files in the `migrations/` folder.

- `migrations/1.sql` - Creates the `posts` table with columns: id, title, content, created, updated

Database file: `blog.db`

## Project Structure

```
blog/
├── index.php         # Post list page
├── create.php        # Create new post
├── edit.php          # Edit existing post
├── delete.php        # Delete post confirmation
├── style.css         # Styling
├── blog.db           # SQLite database
├── migrations/       # Database migrations
├── .devcontainer/    # Dev container configuration
└── steps/            # Setup steps documentation
```

## Features

- **View Posts** - Display all posts in a table with created/updated timestamps
- **Create Post** - Add new posts with title and content
- **Edit Post** - Update existing posts
- **Delete Post** - Remove posts with confirmation

## Usage

### View Posts
Visit `http://localhost:8000` to see all posts.

### Create Post
Click "Create Post" button and fill in the title and content, then submit.

### Edit Post
Click "Edit" on any post to modify its title and content.

### Delete Post
Click "Delete" on any post, confirm the deletion on the confirmation page.

## Development

All database connections use PDO with SQLite and relative paths using `__DIR__`.

### Regenerate Steps Documentation

Run the print steps script to regenerate `steps.md`:

```bash
php print_steps.php
```

This combines all markdown files from the `steps/` directory into a single `steps.md` file.

## Notes

- All posts are stored with timestamps for creation and update
- Post IDs are generated using PHP's `uniqid()` function
- Form inputs are sanitized with `htmlspecialchars()` to prevent XSS attacks
