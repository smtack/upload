# Upload

<img src="Screenshot.png" alt="Screenshot">

Upload is a video and image sharing application.

## Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/smtack/upload.git
   cd upload
   ```

2. Install PHP dependencies:

   ```bash
   cd app
   composer install
   cd ..
   ```

3. Copy the example environment file:

   ```bash
   cp .env.example .env
   ```

4. Configure your database credentials in `.env` and ensure they match those in `app/src/config.php`.

5. Build and start the Docker containers:

   ```bash
   docker compose up -d --build
   ```

6. Open Upload in your browser:

   http://localhost:8080

## Database

MySQL is configured automatically when the containers are first started. The database and tables are created using `docker/mysql/init.sql`.

## Storage

Uploaded images, videos and generated thumbnails are stored in persistent Docker volumes.

Your uploaded files and database are retained when containers are stopped or restarted.

To stop the application:

```bash
docker compose down
```

To start it again:

```bash
docker compose up -d
```

**Note:** Removing Docker volumes with `docker compose down -v` will permanently delete the stored database and uploaded files.