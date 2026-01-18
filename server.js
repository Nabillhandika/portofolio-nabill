import express from 'express';
import cors from 'cors';

const app = express();

app.use(cors());
app.use(express.json());

// Jalur tes API untuk Login
app.post('/api/login', (req, res) => {
    const { username, password } = req.body;
    
    console.log("Ada percobaan login:", username);

    if (username === 'admin' && password === '12345') {
        res.json({ success: true, message: 'Login Berhasil!' });
    } else {
        res.status(401).json({ success: false, message: 'Password salah!' });
    }
});

const PORT = 5000;
app.listen(PORT, () => console.log(`Server Back-End jalan di http://localhost:${PORT}`));