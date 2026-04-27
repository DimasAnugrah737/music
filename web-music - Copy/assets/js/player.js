// js/player.js - Add YouTube support
class MusicPlayer {
    constructor() {
        this.useYouTube = true; // Set to true to use YouTube player
        this.youtubePlayer = window.youtubePlayer;
        this.localPlayer = null;
        
        this.init();
    }
    
    init() {
        // Wait for YouTube player to be ready
        if(this.useYouTube) {
            const checkYouTube = setInterval(() => {
                if(window.youtubePlayer && window.youtubePlayer.isReady) {
                    clearInterval(checkYouTube);
                    this.setupYouTubePlayer();
                }
            }, 500);
        } else {
            this.setupLocalPlayer();
        }
    }
    
    setupYouTubePlayer() {
        this.player = this.youtubePlayer;
        
        // Override play/pause methods
        this.play = () => this.player.play();
        this.pause = () => this.player.pause();
        this.togglePlay = () => this.player.togglePlay();
        this.seekTo = (time) => this.player.seekTo(time);
        this.setVolume = (vol) => this.player.setVolume(vol);
        
        console.log('YouTube Player Ready');
    }
    
    playSong(song) {
        // Check if song has YouTube video ID
        if(song.youtube_video_id || song.video_id) {
            const videoId = song.youtube_video_id || song.video_id;
            this.player.playSong({
                ...song,
                video_id: videoId
            });
        } else if(song.file_path && !this.useYouTube) {
            this.localPlayer.playSong(song);
        } else {
            // Search YouTube for the song
            this.searchYouTubeAndPlay(song);
        }
    }
    
    searchYouTubeAndPlay(song) {
        const artistQuery = song.artist || song.artist_name || '';
        fetch(`../app/api/api/youtube_api.php?action=search&title=${encodeURIComponent(song.title)}&artist=${encodeURIComponent(artistQuery)}`)
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    this.player.playSong({
                        ...song,
                        video_id: data.video_id,
                        cover_image: data.thumbnail
                    });
                } else {
                    showToast('Tidak dapat memutar lagu ini', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Gagal memutar lagu', 'error');
            });
    }
}
