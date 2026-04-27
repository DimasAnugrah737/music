const express = require('express');
const cors = require('cors');
const bodyParser = require('body-parser');
const mysql = require('mysql2');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const dotenv = require('dotenv');

dotenv.config();

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));

// Database Connection
const db = mysql.createConnection({
    host: process.env.DB_HOST || 'localhost',
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASSWORD || '',
    database: process.env.DB_NAME || 'spotify_clone'
});

db.connect((err) => {
    if (err) {
        console.error('Database connection failed:', err);
        return;
    }
    console.log('Connected to database');
});

// JWT Secret
const JWT_SECRET = process.env.JWT_SECRET || 'your-secret-key';

// ========== ROUTES ==========

// ===== AUTH ROUTES =====
app.post('/api/auth/register', async (req, res) => {
    try {
        const { name, email, password } = req.body;
        
        // Cek email sudah terdaftar
        db.query('SELECT * FROM users WHERE email = ?', [email], async (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            
            if (results.length > 0) {
                return res.status(400).json({ error: 'Email already registered' });
            }
            
            // Hash password
            const hashedPassword = await bcrypt.hash(password, 10);
            
            // Insert user
            db.query(
                'INSERT INTO users (name, email, password, avatar, created_at) VALUES (?, ?, ?, ?, NOW())',
                [name, email, hashedPassword, name.charAt(0).toUpperCase()],
                (err, result) => {
                    if (err) {
                        return res.status(500).json({ error: err.message });
                    }
                    
                    const token = jwt.sign({ id: result.insertId, email }, JWT_SECRET);
                    
                    res.status(201).json({
                        message: 'User registered successfully',
                        token,
                        user: {
                            id: result.insertId,
                            name,
                            email,
                            avatar: name.charAt(0).toUpperCase()
                        }
                    });
                }
            );
        });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
});

app.post('/api/auth/login', (req, res) => {
    try {
        const { email, password } = req.body;
        
        db.query('SELECT * FROM users WHERE email = ?', [email], async (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            
            if (results.length === 0) {
                return res.status(401).json({ error: 'Invalid email or password' });
            }
            
            const user = results[0];
            const validPassword = await bcrypt.compare(password, user.password);
            
            if (!validPassword) {
                return res.status(401).json({ error: 'Invalid email or password' });
            }
            
            const token = jwt.sign({ id: user.id, email: user.email }, JWT_SECRET);
            
            res.json({
                message: 'Login successful',
                token,
                user: {
                    id: user.id,
                    name: user.name,
                    email: user.email,
                    avatar: user.avatar
                }
            });
        });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
});

// ===== SONGS ROUTES =====
app.get('/api/songs/trending', (req, res) => {
    db.query(
        'SELECT * FROM songs WHERE is_trending = 1 ORDER BY views DESC LIMIT 12',
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.get('/api/songs/new-releases', (req, res) => {
    db.query(
        'SELECT * FROM songs WHERE is_new_release = 1 ORDER BY created_at DESC LIMIT 12',
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.get('/api/songs/search', (req, res) => {
    const { q } = req.query;
    
    db.query(
        'SELECT * FROM songs WHERE title LIKE ? OR artist LIKE ? LIMIT 20',
        [`%${q}%`, `%${q}%`],
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.get('/api/songs/genre/:genre', (req, res) => {
    const { genre } = req.params;
    
    db.query(
        'SELECT * FROM songs WHERE genre = ? LIMIT 20',
        [genre],
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.post('/api/songs', (req, res) => {
    const { video_id, title, artist, thumbnail, views, genre, is_trending, is_new_release } = req.body;
    
    db.query(
        'INSERT INTO songs (video_id, title, artist, thumbnail, views, genre, is_trending, is_new_release, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())',
        [video_id, title, artist, thumbnail, views, genre, is_trending || 0, is_new_release || 0],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.status(201).json({ id: result.insertId, ...req.body });
        }
    );
});

app.put('/api/songs/:id', (req, res) => {
    const { id } = req.params;
    const { video_id, title, artist, thumbnail, views, genre, is_trending, is_new_release } = req.body;
    
    db.query(
        'UPDATE songs SET video_id = ?, title = ?, artist = ?, thumbnail = ?, views = ?, genre = ?, is_trending = ?, is_new_release = ? WHERE id = ?',
        [video_id, title, artist, thumbnail, views, genre, is_trending, is_new_release, id],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json({ message: 'Song updated successfully' });
        }
    );
});

app.delete('/api/songs/:id', (req, res) => {
    const { id } = req.params;
    
    db.query('DELETE FROM songs WHERE id = ?', [id], (err, result) => {
        if (err) {
            return res.status(500).json({ error: err.message });
        }
        res.json({ message: 'Song deleted successfully' });
    });
});

// ===== USERS ROUTES =====
app.get('/api/users/:id/favorites', (req, res) => {
    const { id } = req.params;
    
    db.query(
        'SELECT s.* FROM favorites f JOIN songs s ON f.song_id = s.id WHERE f.user_id = ?',
        [id],
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.post('/api/users/:id/favorites', (req, res) => {
    const { id } = req.params;
    const { song_id } = req.body;
    
    db.query(
        'INSERT INTO favorites (user_id, song_id, created_at) VALUES (?, ?, NOW())',
        [id, song_id],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.status(201).json({ message: 'Added to favorites' });
        }
    );
});

app.delete('/api/users/:id/favorites/:songId', (req, res) => {
    const { id, songId } = req.params;
    
    db.query(
        'DELETE FROM favorites WHERE user_id = ? AND song_id = ?',
        [id, songId],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json({ message: 'Removed from favorites' });
        }
    );
});

app.get('/api/users/:id/history', (req, res) => {
    const { id } = req.params;
    
    db.query(
        'SELECT s.* FROM history h JOIN songs s ON h.song_id = s.id WHERE h.user_id = ? ORDER BY h.played_at DESC LIMIT 20',
        [id],
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.post('/api/users/:id/history', (req, res) => {
    const { id } = req.params;
    const { song_id } = req.body;
    
    db.query(
        'INSERT INTO history (user_id, song_id, played_at) VALUES (?, ?, NOW())',
        [id, song_id],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.status(201).json({ message: 'History added' });
        }
    );
});

// ===== PLAYLISTS ROUTES =====
app.get('/api/playlists/user/:userId', (req, res) => {
    const { userId } = req.params;
    
    db.query(
        'SELECT * FROM playlists WHERE user_id = ? ORDER BY created_at DESC',
        [userId],
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.post('/api/playlists', (req, res) => {
    const { name, description, user_id, is_collaborative } = req.body;
    
    db.query(
        'INSERT INTO playlists (name, description, user_id, is_collaborative, created_at) VALUES (?, ?, ?, ?, NOW())',
        [name, description, user_id, is_collaborative || 0],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.status(201).json({ id: result.insertId, name, description, user_id });
        }
    );
});

app.get('/api/playlists/:id/songs', (req, res) => {
    const { id } = req.params;
    
    db.query(
        'SELECT s.* FROM playlist_songs ps JOIN songs s ON ps.song_id = s.id WHERE ps.playlist_id = ? ORDER BY ps.added_at',
        [id],
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.post('/api/playlists/:id/songs', (req, res) => {
    const { id } = req.params;
    const { song_id } = req.body;
    
    db.query(
        'INSERT INTO playlist_songs (playlist_id, song_id, added_at) VALUES (?, ?, NOW())',
        [id, song_id],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.status(201).json({ message: 'Song added to playlist' });
        }
    );
});

app.delete('/api/playlists/:id/songs/:songId', (req, res) => {
    const { id, songId } = req.params;
    
    db.query(
        'DELETE FROM playlist_songs WHERE playlist_id = ? AND song_id = ?',
        [id, songId],
        (err, result) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json({ message: 'Song removed from playlist' });
        }
    );
});

// ===== STATS ROUTES =====
app.get('/api/stats/overview', (req, res) => {
    const queries = {
        totalUsers: 'SELECT COUNT(*) as count FROM users',
        totalSongs: 'SELECT COUNT(*) as count FROM songs',
        totalPlaylists: 'SELECT COUNT(*) as count FROM playlists',
        totalFavorites: 'SELECT COUNT(*) as count FROM favorites'
    };
    
    db.query(queries.totalUsers, (err, usersResult) => {
        if (err) return res.status(500).json({ error: err.message });
        
        db.query(queries.totalSongs, (err, songsResult) => {
            if (err) return res.status(500).json({ error: err.message });
            
            db.query(queries.totalPlaylists, (err, playlistsResult) => {
                if (err) return res.status(500).json({ error: err.message });
                
                db.query(queries.totalFavorites, (err, favoritesResult) => {
                    if (err) return res.status(500).json({ error: err.message });
                    
                    res.json({
                        totalUsers: usersResult[0].count,
                        totalSongs: songsResult[0].count,
                        totalPlaylists: playlistsResult[0].count,
                        totalFavorites: favoritesResult[0].count
                    });
                });
            });
        });
    });
});

app.get('/api/stats/songs-by-genre', (req, res) => {
    db.query(
        'SELECT genre, COUNT(*) as count FROM songs GROUP BY genre ORDER BY count DESC',
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.get('/api/stats/top-songs', (req, res) => {
    db.query(
        'SELECT * FROM songs ORDER BY views DESC LIMIT 10',
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.get('/api/stats/recent-users', (req, res) => {
    db.query(
        'SELECT id, name, email, created_at FROM users ORDER BY created_at DESC LIMIT 10',
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

// ===== ADMIN ROUTES =====
app.get('/api/admin/users', (req, res) => {
    db.query(
        'SELECT id, name, email, avatar, created_at FROM users ORDER BY created_at DESC',
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.delete('/api/admin/users/:id', (req, res) => {
    const { id } = req.params;
    
    db.query('DELETE FROM users WHERE id = ?', [id], (err, result) => {
        if (err) {
            return res.status(500).json({ error: err.message });
        }
        res.json({ message: 'User deleted successfully' });
    });
});

app.get('/api/admin/playlists', (req, res) => {
    db.query(
        'SELECT p.*, u.name as user_name FROM playlists p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC',
        (err, results) => {
            if (err) {
                return res.status(500).json({ error: err.message });
            }
            res.json(results);
        }
    );
});

app.delete('/api/admin/playlists/:id', (req, res) => {
    const { id } = req.params;
    
    db.query('DELETE FROM playlists WHERE id = ?', [id], (err, result) => {
        if (err) {
            return res.status(500).json({ error: err.message });
        }
        res.json({ message: 'Playlist deleted successfully' });
    });
});

// Start server
app.listen(PORT, () => {
    console.log(`Server running on port ${PORT}`);
});