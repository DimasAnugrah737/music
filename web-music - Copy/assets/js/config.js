// Configuration
const CONFIG = {
    YOUTUBE_API_KEY: 'AIzaSyB7zO0XRNdVahHK-kb8UyFLyDCBQMINDdI',
    API_BASE_URL: '/web-music/app/api/api'
};

// Global variables
let currentVideoId = '';
let currentVideoData = null;
let isPlaying = false;
let ytPlayer = null;
let currentVolume = 70;
let isMuted = false;

// Storage
let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
let playlists = JSON.parse(localStorage.getItem('playlists')) || [];
let history = JSON.parse(localStorage.getItem('history')) || [];
