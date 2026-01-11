# Face API Models

Untuk menggunakan fitur pengenalan wajah, Anda perlu mendownload model Face API dan meletakkannya di folder ini.

## Download Models

1. Buka https://github.com/justadudewhohacks/face-api.js/tree/master/weights
2. Download file-file berikut dan letakkan di folder `public/models/`:
   - `tiny_face_detector_model-weights_manifest.json`
   - `tiny_face_detector_model-shard1`
   - `face_landmark_68_model-weights_manifest.json`
   - `face_landmark_68_model-shard1`
   - `face_recognition_model-weights_manifest.json`
   - `face_recognition_model-shard1`
   - `face_recognition_model-shard2`

## Struktur Folder

Setelah download, struktur folder harus seperti ini:

```
public/models/
├── tiny_face_detector_model-weights_manifest.json
├── tiny_face_detector_model-shard1
├── face_landmark_68_model-weights_manifest.json
├── face_landmark_68_model-shard1
├── face_recognition_model-weights_manifest.json
├── face_recognition_model-shard1
├── face_recognition_model-shard2
└── README.md
```

## Catatan

- Model ini diperlukan untuk fitur pengenalan wajah otomatis
- Tanpa model ini, sistem tetap bisa digunakan dengan pemilihan siswa manual
- Total ukuran model sekitar 6-8 MB