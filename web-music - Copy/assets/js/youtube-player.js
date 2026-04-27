// js/youtube-player.js
class YouTubePlayer {
    constructor() {
        this.player = null;
        this.isReady = false;
        this.currentVideoId = null;
        this.isPlaying = false;
        this.volume = 70;
        this.onStateChangeCallbacks = [];
        
        this.loadYouTubeAPI();
    }
    
    loadYouTubeAPI() {
        if(window.YT && window.YT.Player) {
            this.initPlayer();
            return;
        }
        
        const tag = document.createElement('script');
        tag.src = 'https://www.youtube.com/iframe_api';
        const firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
        
        window.onYouTubeIframeAPIReady = () => {
            this.initPlayer();
        };
    }
    
    initPlayer() {
        this.player = new YT.Player('youtube-player', {
            height: '0',
            width: '0',
            playerVars: {
                'autoplay': 0,
                'controls': 0,
                'disablekb': 1,
                'modestbranding': 1,
                'rel': 0,
                'showinfo': 0
            },
            events: {
                'onReady': () => this.onPlayerReady(),
                'onStateChange': (event) => this.onPlayerStateChange(event),
                'onError': (error) => this.onPlayerError(error)
            }
        });
    }
    
    onPlayerReady() {
        this.isReady = true;
        this.player.setVolume(this.volume);
        console.log('YouTube Player Ready');
    }
    
    onPlayerStateChange(event) {
        const state = event.data;
        
        switch(state) {
            case YT.PlayerState.PLAYING:
                this.isPlaying = true;
                this.updateNowPlaying();
                break;
            case YT.PlayerState.PAUSED:
                this.isPlaying = false;
                break;
            case YT.PlayerState.ENDED:
                this.onSongEnd();
                break;
            case YT.PlayerState.BUFFERING:
                break;
        }
        
        this.onStateChangeCallbacks.forEach(callback => callback(state));
    }
    
    onPlayerError(error) {
        console.error('YouTube Player Error:', error);
        showToast('Gagal memutar lagu', 'error');
    }
    
    loadVideo(videoId, startTime = 0) {
        if(!this.isReady || !this.player) {
            setTimeout(() => this.loadVideo(videoId, startTime), 500);
            return;
        }
        
        this.currentVideoId = videoId;
        this.player.loadVideoById(videoId, startTime);
    }
    
    play() {
        if(this.player && this.isReady) {
            this.player.playVideo();
            this.isPlaying = true;
        }
    }
    
    pause() {
        if(this.player && this.isReady) {
            this.player.pauseVideo();
            this.isPlaying = false;
        }
    }
    
    togglePlay() {
        if(this.isPlaying) {
            this.pause();
        } else {
            this.play();
        }
    }
    
    seekTo(seconds) {
        if(this.player && this.isReady) {
            this.player.seekTo(seconds, true);
        }
    }
    
    setVolume(volume) {
        this.volume = Math.max(0, Math.min(100, volume));
        if(this.player && this.isReady) {
            this.player.setVolume(this.volume);
        }
    }
    
    getCurrentTime() {
        if(this.player && this.isReady && this.player.getCurrentTime) {
            return this.player.getCurrentTime();
        }
        return 0;
    }
    
    getDuration() {
        if(this.player && this.isReady && this.player.getDuration) {
            return this.player.getDuration();
        }
        return 0;
    }
    
    updateNowPlaying() {
        setInterval(() => {
            if(this.isPlaying) {
                const currentTime = this.getCurrentTime();
                const duration = this.getDuration();
                
                // Update progress bar
                const progressFill = document.getElementById('progressFill');
                const progressSlider = document.getElementById('progressSlider');
                const currentTimeSpan = document.getElementById('currentTime');
                const totalDurationSpan = document.getElementById('totalDuration');
                
                if(progressFill && progressSlider) {
                    const percent = (currentTime / duration) * 100;
                    progressFill.style.width = `${percent}%`;
                    progressSlider.value = currentTime;
                    progressSlider.max = duration;
                }
                
                if(currentTimeSpan) {
                    currentTimeSpan.textContent = this.formatTime(currentTime);
                }
                
                if(totalDurationSpan && duration) {
                    totalDurationSpan.textContent = this.formatTime(duration);
                }
            }
        }, 1000);
    }
    
    onSongEnd() {
        this.isPlaying = false;
        const playPauseBtn = document.getElementById('playPauseBtn');
        if(playPauseBtn) {
            playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
        }
        
        // Auto play next song if available
        if(window.currentPlaylist && window.currentPlaylistIndex !== undefined) {
            this.playNext();
        }
    }
    
    playNext() {
        if(window.currentPlaylist && window.currentPlaylistIndex + 1 < window.currentPlaylist.length) {
            window.currentPlaylistIndex++;
            const nextSong = window.currentPlaylist[window.currentPlaylistIndex];
            this.playSong(nextSong);
        }
    }
    
    playPrevious() {
        if(window.currentPlaylist && window.currentPlaylistIndex - 1 >= 0) {
            window.currentPlaylistIndex--;
            const prevSong = window.currentPlaylist[window.currentPlaylistIndex];
            this.playSong(prevSong);
        }
    }
    
    playSong(song) {
        if(!song.video_id && song.file_path && song.file_path.includes('youtube')) {
            // Extract video ID from YouTube URL
            const match = song.file_path.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/);
            if(match) {
                song.video_id = match[1];
            }
        }
        
        if(song.video_id) {
            this.loadVideo(song.video_id);
            this.play();
            
            // Update UI
            document.getElementById('nowPlayingTitle').textContent = song.title;
            document.getElementById('nowPlayingArtist').textContent = song.artist || song.artist_name || 'Unknown Artist';
            
            const coverSrc = song.cover_image || song.cover;
            const nowPlayingCover = document.getElementById('nowPlayingCover');
            if(coverSrc) {
                nowPlayingCover.src = coverSrc;
            } else {
                nowPlayingCover.src = 'https://via.placeholder.com/56x56/1db954/ffffff?text=🎵';
            }
            nowPlayingCover.onerror = () => {
                nowPlayingCover.src = 'https://via.placeholder.com/56x56/1db954/ffffff?text=🎵';
            };
            
            // Update play button
            const playPauseBtn = document.getElementById('playPauseBtn');
            if(playPauseBtn) {
                playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
            }
            
            // Update like button
            this.updateLikeButton(song.is_liked);
            
            // Save to history
            this.saveToHistory(song);
        } else {
            // Fallback to local file if no video ID
            if(window.localPlayer) {
                window.localPlayer.playSong(song);
            }
        }
    }
    
    updateLikeButton(isLiked) {
        const likeBtn = document.getElementById('likeNowPlayingBtn');
        if(likeBtn) {
            if(isLiked) {
                likeBtn.classList.add('liked');
                likeBtn.innerHTML = '<i class="fas fa-heart"></i>';
            } else {
                likeBtn.classList.remove('liked');
                likeBtn.innerHTML = '<i class="far fa-heart"></i>';
            }
        }
    }
    
    saveToHistory(song) {
        if(isLoggedIn && song.id) {
            fetch('../app/api/api/add_history.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    song_id: song.id,
                    duration_played: 0
                })
            });
        }
    }
    
    formatTime(seconds) {
        if(isNaN(seconds)) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }
}

// Initialize YouTube Player
let youtubePlayer;

document.addEventListener('DOMContentLoaded', () => {
    youtubePlayer = new YouTubePlayer();
    window.youtubePlayer = youtubePlayer;
});
