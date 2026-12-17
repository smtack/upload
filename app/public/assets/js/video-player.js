const videoContainer = document.getElementById('video-container');
const video = document.getElementById('video');
const videoControls = document.getElementById('video-controls');
const togglePlayBtn = document.getElementById('toggle-play');
const muteButton = document.querySelector('.mute-button');
const volumeSlider = document.querySelector('.volume-slider');
const progressContainer = document.getElementById('progress-container');
const progressBar = document.getElementById('progress-bar');
const progressHandle = document.getElementById('progress-handle');
const currentTimeDisplay = document.getElementById('current-time');
const durationDisplay = document.getElementById('duration');
const fullscreen = document.getElementById('fs');

video.controls = false;

videoControls.setAttribute("data-state", "visible");

let isSeeking = false;

if (!document?.fullscreenEnabled) {
    fullscreen.style.display = "none";
}

togglePlayBtn.addEventListener('click', (e) => {
    if (video.paused || video.ended) {
        video.play();
    } else {
        video.pause();
    }
})

video.addEventListener('play', () => {
    changeButtonState("play-pause");
})

video.addEventListener('pause', () => {
    changeButtonState("play-pause");
})

muteButton.addEventListener('click', () => {
    video.muted = !video.muted;
});

volumeSlider.addEventListener('input', () => {
    video.volume = Number(volumeSlider.value);
    video.muted = video.volume === 0;
});

video.addEventListener('volumechange', () => {
    muteButton.dataset.state = video.muted ? 'muted' : 'unmuted';
    volumeSlider.value = video.volume;
});

video.addEventListener('loadedmetadata', () => {
    durationDisplay.textContent = formatTime(video.duration);
    updateProgress();
})

video.addEventListener('timeupdate', () => {
    currentTimeDisplay.textContent = formatTime(video.currentTime);
    updateProgress();
})

video.addEventListener('seeking', () => {
    updateProgress();
})

video.addEventListener('seeked', () => {
    updateProgress();
})

progressContainer.addEventListener('pointerdown', (event) => {
    isSeeking = true;

    progressContainer.setPointerCapture(event.pointerId);

    seekVideo(event);
});

progressContainer.addEventListener('pointermove', (event) => {
    if (isSeeking) {
        seekVideo(event);
    }
})

progressContainer.addEventListener('pointerup', () => {
    isSeeking = false;
});

progressContainer.addEventListener('pointercancel', () => {
    isSeeking = false;
});

progressContainer.addEventListener('keydown', (event) => {
    if (!video.duration || !isFinite(video.duration)) return;

    let newTime = video.currentTime;

    switch (event.key) {
        case 'ArrowLeft':
            newTime -= 5;
            break;

        case 'ArrowRight':
            newTime += 5;
            break;

        case 'Home':
            newTime = 0;
            break;

        case 'End':
            newTime = video.duration;
            break;

        default:
            return;
    }

    event.preventDefault();

    video.currentTime = Math.max(0, Math.min(newTime, video.duration));
    updateProgress();
});

fullscreen.addEventListener('click', (e) => {
    if (document.fullscreenElement !== null) {
        document.exitFullscreen();
    } else {
        videoContainer.requestFullscreen();
    }
})

function changeButtonState(type) {
    if (type === "play-pause") {
        if (video.paused || video.ended) {
            togglePlayBtn.setAttribute("data-state", "play");
        } else {
            togglePlayBtn.setAttribute("data-state", "pause");
        }
    }
}

function formatTime(time) {
    if (!Number.isFinite(time)) return '0:00';

    const minutes = Math.floor(time / 60);
    const seconds = Math.floor(time % 60);

    return `${minutes}:${seconds.toString().padStart(2, '0')}`;
}

function updateProgress() {
    if (!video.duration || !isFinite(video.duration)) return;

    const percentage = (video.currentTime / video.duration) * 100;

    progressBar.style.width = `${percentage}%`;
    progressHandle.style.left = `${percentage}%`;

    progressContainer.setAttribute('aria-valuenow', percentage.toFixed(1));
    progressContainer.setAttribute('aria-valuetext', formatTime(video.currentTime));
}

function seekVideo(event) {
    if (!video.duration || !isFinite(video.duration)) return;

    const rect = progressContainer.getBoundingClientRect();

    let position = (event.clientX - rect.left) / rect.width;

    position = Math.max(0, Math.min(1, position));

    const newTime = position * video.duration;

    if (video.seekable.length > 0) {
        const lastRange = video.seekable.length - 1;

        const start = video.seekable.start(lastRange);
        const end = video.seekable.end(lastRange);

        video.currentTime = Math.max(start, Math.min(newTime, end));
    }

    updateProgress();
}

volumeSlider.value = video.volume;
muteButton.dataset.state = video.muted ? 'muted' : 'unmuted';