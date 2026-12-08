# Family media server

A simple web app for sharing your videos and photos with your family.

- **Video player** that remembers which videos have been watched, so each time you open a playlist it continues from the next unwatched video.
- **Photo gallery** with a slideshow and thumbnails.
- **Albums**: videos and photos are organized into albums, and each album is simply a folder on the server.

| Video player | Photo gallery |
| --- | --- |
| ![Video player](docs/screenshots/video.png) | ![Photo gallery](docs/screenshots/photo.png) |

## Features

### Videos

- Each folder inside `video/` is a playlist. Supported format: `.mp4`.
- The app remembers the last watched video in every playlist and starts from the next one. The title shows your position, for example `2025-04-01.mp4 (2 of 3)`.
- **Next** skips to the next video. **I didn't watch it** marks the current video as not watched, so it is offered again next time.
- When the last video of a playlist is reached, a notification email is sent (see `public/scripts/playlistFinished.php`), so you know it's time to upload new episodes.
- **Random playlists**: put an empty file named `options-random` into a playlist folder, and its videos are played in random order. Random playlists never send the "finished" email.

The watch history is stored in a browser cookie, so it is kept separately for every device and browser.

### Photos

- Each folder inside `photo/` is an album. Supported formats: `.jpg`, `.jpeg`, `.png`.
- Photos are shown in a slideshow with arrows, dots and a strip of thumbnails.

## Installation

You need a web server with PHP (for example Apache or Nginx with PHP-FPM). The PHP scripts in `scripts/` list the albums and send the notification email.

1. Build the app:

   ```bash
   npm install
   npm run build
   ```

2. Copy the contents of the `build/` folder to any folder on your web server. It doesn't have to be the site root: all paths are relative, so `https://your-domain.com/media/` works as well as `https://your-domain.com/`.

3. Next to `index.html`, create the `video/` and `photo/` folders and put your albums into them:

   ```text
   media/
   ├── index.html
   ├── static/
   ├── scripts/
   │   ├── photoalbumData.php
   │   ├── playlistData.php
   │   └── playlistFinished.php
   ├── video/
   │   ├── Cartoons/
   │   │   ├── 2025-03-15.mp4
   │   │   └── 2025-04-01.mp4
   │   └── Music/
   │       ├── options-random
   │       └── song1.mp4
   │       └── song2.mp4
   │       └── song3.mp4
   └── photo/
       ├── Summer-2025/
       │   ├── IMG_0001.jpg
       │   └── IMG_0002.jpg
       └── Birthday/
           ├── pie.jpg
           └── cake.jpg
   ```

4. To receive "playlist finished" emails, set your address in `scripts/playlistFinished.php` (`$email = ...`). The server must be able to send mail with PHP's `mail()` function.

To add new videos or photos later, just copy them into the right folder on the server. No rebuild is needed.

## Development

| Command | Description |
| --- | --- |
| `npm start` | Runs the app in development mode at [http://localhost:3000](http://localhost:3000). |
| `npm test` | Runs the Jest tests. |
| `npm run build` | Builds the app for production into the `build/` folder. |

The app is written in TypeScript with React, and uses [Video.js](https://videojs.com/) for playback and [react-responsive-carousel](https://github.com/leandrowd/react-responsive-carousel) for the photo gallery. It was created with [Create React App](https://create-react-app.dev/); see `install-from-scratch.txt` for the exact setup steps.
