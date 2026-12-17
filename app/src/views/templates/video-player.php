<?php
$extension = strtolower(pathinfo($upload_data->upload_file, PATHINFO_EXTENSION));

$mimeTypes = [
    'mp4' => 'video/mp4',
    'webm' => 'video/webm',
];

$mimeType = $mimeTypes[$extension] ?? 'video/mp4';
?>

<figure id="video-container">
    <video id="video" preload="metadata">
        <source
            src="<?= BASE_URL ?>/uploads/uploads/<?= escape($upload_data->upload_file) ?>"
            type="<?= $mimeType ?>">
    </video>

    <div
        class="progress"
        id="progress-container"
        role="slider"
        tabindex="0"
        aria-label="Video progress"
        aria-valuemin="0"
        aria-valuemax="100"
        aria-valuenow="0"
        aria-valuetext="0:00"
    >
        <div class="progress-track">
            <div id="progress-bar"></div>
            <div id="progress-handle"></div>
        </div>
    </div>

    <div id="video-controls" class="controls" data-state="hidden">
        <button id="toggle-play" type="button" data-state="play" aria-label="Play"></button>

        <div class="volume-control">
            <button class="mute-button" type="button" data-state="unmuted" aria-label="Mute"></button>
            
            <input
                type="range"
                class="volume-slider"
                min="0"
                max="1"
                step="0.01"
                value="1"
                aria-label="Volume"
            >
        </div>

        <div class="video-time">
            <span id="current-time">0:00</span>/<span id="duration">0:00</span>
        </div>
        
        <button id="fs" type="button" data-state="go-fullscreen" aria-label="Go Fullscreen"></button>
    </div>
</figure>

<link href="<?= asset('css/video-player.css') ?>" rel="stylesheet">
<script src="<?= asset('js/video-player.js') ?>"></script>
