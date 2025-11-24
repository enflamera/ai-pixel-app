import express from 'express';
import multer from 'multer';
import fs from 'fs';
import axios from 'axios';
import cors from 'cors';
import path from 'path';
import dotenv from 'dotenv';

dotenv.config();

const app = express();
const upload = multer({ dest: 'uploads/' });

app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Serve public folder
app.use('/public', express.static(path.join(process.cwd(), 'public')));

app.post('/generate-image', upload.single('reference'), async (req, res) => {
    try {
        let prompt = req.body.prompt || "A cute pixel art character, transparent background";
        const referenceFile = req.file ? req.file.path : null;

        console.log("Prompt:", prompt);
        if (referenceFile) console.log("Reference image:", referenceFile);

        // Optional: attach reference image as base64 if ada
        if (referenceFile) {
            const imgData = fs.readFileSync(referenceFile, { encoding: 'base64' });
            prompt += ` Reference image (base64): data:image/png;base64,${imgData}`;
        }

        // ModelsLab API request
        const mlResponse = await axios.post(
            'https://modelslab.com/api/v6/images/text2img',
            {
                model_id: "pixel-art-diffusion-xl",
                prompt: prompt,
                width: 512,
                height: 512,
                steps: 25
            },
            {
                headers: {
                    "Authorization": "Bearer 4S8OPuVsDtVeGzZMAmYJDpCRzKY3kJSs64VEtjLLST3Fl7wwsUIuBLctElTC",
                    "Content-Type": "application/json"
                },
                responseType: 'arraybuffer' // supaya data image bisa langsung di buffer
            }
        );

        // Simpan hasil image
        const imgBuffer = Buffer.from(mlResponse.data, 'binary');
        const filename = `generated_${Date.now()}.png`;
        const savePath = path.join('public', filename);
        fs.writeFileSync(savePath, imgBuffer);

        // Hapus file reference (opsional)
        if (referenceFile) fs.unlinkSync(referenceFile);

        res.json({ url: `http://localhost:5000/public/${filename}` });

    } catch (err) {
        console.error("Error generating image:", err.message);
        res.status(500).json({ error: 'Failed to generate image' });
    }
});

app.listen(5000, () => console.log('AI backend running on port 5000'));