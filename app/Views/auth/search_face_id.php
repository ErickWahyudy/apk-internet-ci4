<?= $this->include('partials/main') ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <?= view('partials/title-meta', ['title' => 'Search Face ID']); ?>
    <?= $this->include('partials/head-css') ?>
    <link href="/assets/css/loginfrm.css" rel="stylesheet" type="text/css">
    <script src="/assets/libs/@mediapipe/face_mesh/face_mesh.js"></script>
    <script src="/assets/libs/@mediapipe/camera_utils/camera_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    .face-search-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 28px 16px;
        background: linear-gradient(135deg, #edf4ff, #f8fafc 55%, #e8f0ff)
    }

    .face-search-card {
        width: 100%;
        max-width: 1050px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        overflow: hidden;
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 22px 65px rgba(15, 23, 42, .14)
    }

    .face-search-brand {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 42px 34px;
        text-align: center;
        color: #fff;
        background: linear-gradient(145deg, #073b8c, #0879d1)
    }

    .face-search-brand:before,
    .face-search-brand:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .12)
    }

    .face-search-brand:before {
        width: 300px;
        height: 300px;
        top: -120px;
        right: -110px
    }

    .face-search-brand:after {
        width: 240px;
        height: 240px;
        bottom: -100px;
        left: -80px
    }

    .face-search-brand>* {
        position: relative;
        z-index: 1
    }

    .face-search-logo {
        width: 150px;
        max-width: 65%;
        height: auto;
        object-fit: contain;
        margin-bottom: 28px
    }

    .face-search-brand h1 {
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 14px
    }

    .face-search-brand p {
        max-width: 360px;
        margin: 0;
        color: rgba(255, 255, 255, .84);
        font-size: 14px;
        line-height: 1.8
    }

    .face-search-main {
        padding: clamp(25px, 4vw, 48px);
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0
    }

    .face-search-heading {
        text-align: center;
        margin-bottom: 26px
    }

    .face-search-icon {
        width: 76px;
        height: 76px;
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 24px;
        background: #eaf2ff;
        color: #0d6efd;
        font-size: 38px
    }

    .face-search-heading h2 {
        font-size: 25px;
        font-weight: 800;
        color: #172b4d;
        margin: 0 0 9px
    }

    .face-search-heading p {
        font-size: 14px;
        color: #64748b;
        line-height: 1.7;
        margin: 0
    }

    .face-search-preview {
        position: relative;
        width: 100%;
        max-width: 390px;
        margin: 0 auto 18px;
        overflow: hidden;
        aspect-ratio: 4/3;
        background: #0f172a;
        border-radius: 20px;
        border: 3px solid #dbeafe;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .1)
    }

    .face-search-preview video {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transform: scaleX(-1)
    }

    .face-search-guide {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none
    }

    .face-search-guide:before {
        content: "";
        width: 43%;
        height: 72%;
        border: 2px solid rgba(255, 255, 255, .8);
        border-radius: 48% 48% 44% 44%;
        box-shadow: 0 0 0 999px rgba(15, 23, 42, .08)
    }

    .face-search-camera-label {
        position: absolute;
        bottom: 12px;
        left: 12px;
        right: 12px;
        text-align: center;
        color: #fff;
        font-size: 12px;
        background: rgba(15, 23, 42, .65);
        padding: 7px 10px;
        border-radius: 9px
    }

    .face-search-status {
        max-width: 460px;
        width: 100%;
        margin: 0 auto 18px;
        padding: 14px 16px;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        color: #1e40af;
        border-radius: 13px;
        font-size: 13px;
        line-height: 1.7;
        text-align: center;
        overflow-wrap: anywhere
    }

    .face-search-status[data-state="success"] {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46
    }

    .face-search-status[data-state="error"] {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b
    }

    .face-search-status[data-state="working"] {
        background: #f5f3ff;
        border-color: #ddd6fe;
        color: #5b21b6
    }

    .face-search-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 390px;
        width: 100%;
        margin: 0 auto
    }

    .face-search-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 48px;
        border: 0;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 14px;
        font-weight: 750;
        cursor: pointer;
        transition: transform .18s, box-shadow .18s, background .18s
    }

    .face-search-button:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, .2)
    }

    .face-search-button:disabled {
        opacity: .55;
        cursor: not-allowed
    }

    .face-search-button-primary {
        background: linear-gradient(135deg, #0d6efd, #0755c9);
        color: #fff
    }

    .face-search-button-secondary {
        background: #f1f5f9;
        color: #334155
    }

    .face-search-result {
        display: none;
        max-width: 460px;
        width: 100%;
        margin: 18px auto 0;
        padding: 18px;
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        border-radius: 16px
    }

    .face-search-result.is-visible {
        display: block
    }

    .face-search-result h3 {
        font-size: 16px;
        font-weight: 800;
        color: #166534;
        margin: 0 0 14px
    }

    .face-search-result-row {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 9px 0;
        border-bottom: 1px solid #dcfce7;
        font-size: 13px
    }

    .face-search-result-row:last-child {
        border-bottom: 0
    }

    .face-search-result-label {
        color: #64748b;
        flex-shrink: 0
    }

    .face-search-result-value {
        font-weight: 700;
        color: #14532d;
        text-align: right;
        overflow-wrap: anywhere
    }

    .face-search-similarity {
        height: 8px;
        background: #dcfce7;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 7px
    }

    .face-search-similarity-fill {
        height: 100%;
        width: 0;
        background: #16a34a;
        border-radius: 20px;
        transition: width .4s
    }

    .face-search-note {
        font-size: 12px;
        line-height: 1.7;
        color: #64748b;
        text-align: center;
        margin: 18px auto 0;
        max-width: 390px
    }

    .face-search-footer {
        text-align: center;
        color: #64748b;
        font-size: 12px;
        margin-top: 22px
    }

    .face-search-footer a {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 600
    }

    @media(max-width:767.98px) {
        .face-search-page {
            padding: 14px 10px;
            align-items: flex-start
        }

        .face-search-card {
            grid-template-columns: 1fr;
            border-radius: 19px
        }

        .face-search-brand {
            padding: 24px 20px
        }

        .face-search-logo {
            width: 90px;
            margin-bottom: 12px
        }

        .face-search-brand h1 {
            font-size: 22px;
            margin-bottom: 7px
        }

        .face-search-brand p {
            font-size: 12px;
            line-height: 1.6
        }

        .face-search-main {
            padding: 25px 17px 22px
        }

        .face-search-heading {
            margin-bottom: 20px
        }

        .face-search-icon {
            width: 62px;
            height: 62px;
            border-radius: 19px;
            font-size: 31px;
            margin-bottom: 12px
        }

        .face-search-heading h2 {
            font-size: 22px
        }

        .face-search-preview {
            border-radius: 16px
        }

        .face-search-status {
            font-size: 12px;
            padding: 12px
        }

        .face-search-footer {
            margin-top: 18px
        }
    }

    @media(prefers-reduced-motion:reduce) {

        .face-search-button,
        .face-search-similarity-fill {
            transition: none
        }
    }
    </style>
</head>

<body>
    <main class="face-search-page">
        <section class="face-search-card">
            <div class="face-search-brand">
                <img src="/assets/images/sso-logo.png" alt="UMPO" class="face-search-logo">
                <h1>Search Face ID</h1>
                <p>Pencarian identitas wajah untuk layanan Universitas Muhammadiyah Ponorogo. Arahkan wajah ke kamera
                    untuk menemukan kecocokan dengan data Face ID yang terdaftar.</p>
            </div>
            <div class="face-search-main">
                <div class="face-search-heading">
                    <div class="face-search-icon"><i class="ri-scan-2-line"></i></div>
                    <h2>Pencarian Wajah</h2>
                </div>
                <div class="face-search-preview">
                    <video id="searchFaceVideo" autoplay playsinline muted></video>
                    <div class="face-search-guide"></div>
                    <div class="face-search-camera-label" id="searchFaceCameraLabel">Kamera belum diaktifkan</div>
                </div>
                <div id="searchFaceStatus" class="face-search-status" data-state="info">Tekan tombol mulai untuk
                    mengaktifkan kamera dan memulai verifikasi wajah.</div>
                <div class="face-search-actions">
                    <button type="button" id="btnStartFaceSearch"
                        class="face-search-button face-search-button-primary"><i class="ri-scan-line"></i> Mulai Search
                        Face ID</button>
                    <button type="button" id="btnStopFaceSearch" class="face-search-button face-search-button-secondary"
                        disabled><i class="ri-stop-circle-line"></i> Hentikan Kamera</button>
                    <a href="<?= base_url('/') ?>" class="face-search-button face-search-button-secondary"
                        style="text-decoration:none">Kembali ke Login</a>
                </div>
                <div id="searchFaceResult" class="face-search-result">
                    <h3><i class="ri-checkbox-circle-fill"></i> Kandidat Wajah Ditemukan</h3>
                    <div class="face-search-result-row"><span class="face-search-result-label">Nama</span><span
                            class="face-search-result-value" id="searchFaceName">-</span></div>
                    <div class="face-search-result-row"><span class="face-search-result-label">Jenis akun</span><span
                            class="face-search-result-value" id="searchFaceType">-</span></div>
                    <div class="face-search-result-row"><span class="face-search-result-label">ID akun</span><span
                            class="face-search-result-value" id="searchFaceIdentifier">-</span></div>
                    <div class="face-search-result-row"><span class="face-search-result-label">Kemiripan</span><span
                            class="face-search-result-value" id="searchFaceScore">-</span></div>
                    <div class="face-search-similarity">
                        <div class="face-search-similarity-fill" id="searchFaceScoreFill"></div>
                    </div>
                </div>
                <p class="face-search-note">Hasil pencarian merupakan kandidat berdasarkan kemiripan embedding, bukan
                    bukti autentikasi atau izin masuk ke akun. Pastikan verifikasi keamanan dilakukan sebelum login.</p>
                <div class="face-search-footer">© <?= date('Y') ?> | <a href="https://lpsi.umpo.ac.id" target="_blank"
                        rel="noopener noreferrer">LPSI - Universitas Muhammadiyah Ponorogo</a></div>
            </div>
        </section>
    </main>
    <?= $this->include('partials/translate') ?>
    <?= $this->include('partials/vendor-scripts') ?>
    <script>
    (function() {
        'use strict';
        const video = document.getElementById('searchFaceVideo');
        const statusEl = document.getElementById('searchFaceStatus');
        const cameraLabel = document.getElementById('searchFaceCameraLabel');
        const startBtn = document.getElementById('btnStartFaceSearch');
        const stopBtn = document.getElementById('btnStopFaceSearch');
        const resultBox = document.getElementById('searchFaceResult');
        const livenessUrl = '<?= base_url('auth/face-check') ?>';
        const searchUrl = '<?= base_url('auth/search-face-id') ?>';
        let stream = null;
        let camera = null;
        let faceMesh = null;
        let lastMesh = [];
        let processing = false;
        let running = false;
        let faceDetected = false;
        let blinkState = 'calibrating';
        let openSamples = [];
        let openBaseline = 0;
        let closedFrames = 0;
        let reopenedFrames = 0;
        let blinkVerified = false;
        let challengeStarted = 0;
        const BLINK_TIMEOUT = 15000;
        const CALIBRATION_FRAMES = 8;
        const REQUIRED_CLOSED_FRAMES = 2;
        const REQUIRED_OPEN_FRAMES = 2;

        function setStatus(message, state = 'info') {
            statusEl.textContent = message;
            statusEl.dataset.state = state;
        }

        function resetChallenge() {
            blinkState = 'calibrating';
            openSamples = [];
            openBaseline = 0;
            closedFrames = 0;
            reopenedFrames = 0;
            blinkVerified = false;
            challengeStarted = Date.now();
        }

        function distance(a, b) {
            const dx = a.x - b.x;
            const dy = a.y - b.y;
            return Math.sqrt(dx * dx + dy * dy);
        }

        function eyeRatio(points, indexes) {
            const p = indexes.map(i => points[i]);
            if (p.some(x => !x)) return 0;
            const horizontal = distance(p[0], p[3]);
            if (!horizontal) return 0;
            return (distance(p[1], p[5]) + distance(p[2], p[4])) / (2 * horizontal);
        }

        function updateBlink(points) {
            if (!running || blinkVerified || !points || points.length < 468) return;
            if (Date.now() - challengeStarted > BLINK_TIMEOUT) {
                setStatus('Waktu verifikasi kedipan habis. Silakan mulai kembali.', 'error');
                return;
            }
            const left = eyeRatio(points, [33, 160, 158, 133, 153, 144]);
            const right = eyeRatio(points, [362, 385, 387, 263, 373, 380]);
            if (!Number.isFinite(left) || !Number.isFinite(right) || left <= 0 || right <= 0) return;
            const ratio = (left + right) / 2;
            if (blinkState === 'calibrating') {
                openSamples.push(ratio);
                setStatus('Wajah terdeteksi. Buka mata dan arahkan wajah ke kamera...');
                if (openSamples.length >= CALIBRATION_FRAMES) {
                    const sorted = [...openSamples].sort((a, b) => b - a);
                    openBaseline = sorted.slice(0, 5).reduce((a, b) => a + b, 0) / 5;
                    openSamples = [];
                    if (openBaseline < 0.08) {
                        resetChallenge();
                        setStatus('Wajah belum terbaca jelas. Perbaiki pencahayaan dan posisi wajah.', 'error');
                        return;
                    }
                    blinkState = 'waiting_close';
                    setStatus('Silakan kedipkan mata satu kali.', 'working');
                }
                return;
            }
            if (blinkState === 'waiting_close') {
                if (ratio < openBaseline * 0.72) {
                    closedFrames++;
                    if (closedFrames >= REQUIRED_CLOSED_FRAMES) {
                        blinkState = 'waiting_open';
                        reopenedFrames = 0;
                        setStatus('Kedipan terdeteksi. Buka mata kembali.', 'working');
                    }
                } else {
                    closedFrames = 0;
                }
                return;
            }
            if (blinkState === 'waiting_open') {
                if (ratio >= openBaseline * 0.88) {
                    reopenedFrames++;
                    if (reopenedFrames >= REQUIRED_OPEN_FRAMES) {
                        blinkVerified = true;
                        setStatus('Kedipan terverifikasi. Memeriksa keaslian wajah...', 'success');
                    }
                } else {
                    reopenedFrames = 0;
                }
            }
        }

        function initMesh() {
            if (faceMesh) return;
            if (typeof FaceMesh === 'undefined' || typeof Camera === 'undefined') {
                throw new Error('Library deteksi wajah tidak tersedia.');
            }
            faceMesh = new FaceMesh({
                locateFile: file => '/assets/libs/@mediapipe/face_mesh/' + file
            });
            faceMesh.setOptions({
                maxNumFaces: 1,
                refineLandmarks: true,
                minDetectionConfidence: 0.7,
                minTrackingConfidence: 0.7,
                selfieMode: true
            });
            faceMesh.onResults(results => {
                const faces = results && results.multiFaceLandmarks;
                if (faces && faces.length) {
                    lastMesh = faces[0].map(p => [p.x, p.y, p.z]);
                    faceDetected = true;
                    cameraLabel.textContent = 'Wajah terdeteksi';
                    updateBlink(faces[0]);
                } else {
                    lastMesh = [];
                    faceDetected = false;
                    cameraLabel.textContent = 'Posisikan wajah di dalam bingkai';
                }
            });
        }

        async function startCamera() {
            if (!window.isSecureContext && location.protocol !== 'https:') {
                throw new Error('Kamera memerlukan HTTPS atau localhost.');
            }
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error('Browser ini tidak mendukung akses kamera.');
            }
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: {
                        ideal: 'user'
                    },
                    width: {
                        ideal: 640
                    },
                    height: {
                        ideal: 480
                    },
                    frameRate: {
                        ideal: 30
                    }
                },
                audio: false
            });
            video.srcObject = stream;
            await video.play();
            camera = new Camera(video, {
                onFrame: async () => {
                    if (faceMesh && running) {
                        try {
                            await faceMesh.send({
                                image: video
                            });
                        } catch (e) {}
                    }
                },
                width: 640,
                height: 480
            });
            camera.start();
            running = true;
            cameraLabel.textContent = 'Kamera aktif';
            stopBtn.disabled = false;
        }

        function stopCamera() {
            running = false;
            processing = false;
            if (camera) {
                try {
                    camera.stop();
                } catch (e) {}
                camera = null;
            }
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            video.pause();
            video.srcObject = null;
            lastMesh = [];
            faceDetected = false;
            resetChallenge();
            cameraLabel.textContent = 'Kamera belum diaktifkan';
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }

        function getLiveScore(data) {
            const values = [
                data && data.livenessScore,
                data && data.score,
                data && data.confidence,
                data && data.prob,
                data && data.liveness && data.liveness.score,
                data && data.data && data.data.livenessScore,
                data && data.data && data.data.score
            ];
            for (const value of values) {
                if (value !== undefined && value !== null && Number.isFinite(Number(value))) return Number(value);
            }
            return null;
        }

        async function captureImage() {
            const canvas = document.createElement('canvas');
            canvas.width = 160;
            canvas.height = 160;
            const ctx = canvas.getContext('2d');
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            return canvas.toDataURL('image/jpeg', 0.85);
        }

        async function postJson(url, payload) {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                cache: 'no-store',
                body: JSON.stringify(payload)
            });
            const data = await response.json().catch(() => null);
            if (!response.ok || !data) {
                throw new Error(data && data.message ? data.message :
                    'Server tidak dapat memproses permintaan.');
            }
            return data;
        }

        function showMatch(match) {
            document.getElementById('searchFaceName').textContent = match.name || '-';
            document.getElementById('searchFaceType').textContent = match.account_type === 'mahasiswa' ?
                'Mahasiswa' : 'Pegawai';
            document.getElementById('searchFaceIdentifier').textContent = match.id || '-';
            const score = Number(match.similarity);
            const percent = Number.isFinite(score) ? Math.max(0, Math.min(100, score * 100)) : 0;
            document.getElementById('searchFaceScore').textContent = percent.toFixed(2) + '%';
            document.getElementById('searchFaceScoreFill').style.width = percent + '%';
            resultBox.classList.add('is-visible');
        }

        async function runSearch() {
            if (processing) return;
            processing = true;
            startBtn.disabled = true;
            resultBox.classList.remove('is-visible');
            try {
                setStatus('Mengaktifkan kamera...', 'working');
                initMesh();
                await startCamera();
                resetChallenge();
                setStatus('Arahkan wajah ke kamera dan tunggu hingga terdeteksi.');
                const faceDeadline = Date.now() + 10000;
                while (Date.now() < faceDeadline && !faceDetected && running) {
                    await new Promise(resolve => setTimeout(resolve, 100));
                }
                if (!faceDetected) throw new Error(
                    'Wajah belum terdeteksi. Periksa posisi wajah dan pencahayaan.');

                setStatus('Silakan kedipkan mata satu kali untuk verifikasi.', 'working');
                const blinkDeadline = Date.now() + BLINK_TIMEOUT;
                while (Date.now() < blinkDeadline && !blinkVerified && running) {
                    if (blinkState === 'calibrating' && Date.now() - challengeStarted > BLINK_TIMEOUT) break;
                    await new Promise(resolve => setTimeout(resolve, 100));
                }
                if (!running) throw new Error('Pencarian dihentikan.');
                if (!blinkVerified) throw new Error('Verifikasi kedipan belum berhasil. Silakan coba kembali.');

                const meshSnapshot = lastMesh.map(point => [...point]);
                const image = await captureImage();
                setStatus('Memeriksa keaslian wajah...', 'working');
                const live = await postJson(livenessUrl, {
                    image: image,
                    mesh3d: meshSnapshot
                });
                if (!live.success || !Array.isArray(live.embedding)) {
                    throw new Error(live.message || 'Pemeriksaan wajah gagal.');
                }
                const liveScore = getLiveScore(live);
                if (liveScore !== null && liveScore < 0.7) {
                    throw new Error(
                        'Verifikasi keaslian wajah tidak memenuhi batas keamanan. Silakan coba kembali.');
                }

                setStatus('Mencari kecocokan wajah pada data pegawai dan mahasiswa...', 'working');
                const search = await postJson(searchUrl, {
                    embedding: live.embedding
                });
                if (search.status === 'success' && search.match) {
                    showMatch(search.match);
                    setStatus('Kandidat wajah ditemukan. Hasil ini belum merupakan autentikasi login.',
                        'success');
                    await Swal.fire({
                        icon: 'success',
                        title: 'Kandidat Ditemukan',
                        text: 'Wajah memiliki kandidat yang cocok pada database.',
                        confirmButtonText: 'OK'
                    });
                } else {
                    throw new Error(search.message || 'Tidak ditemukan kecocokan wajah.');
                }
            } catch (error) {
                setStatus(error && error.message ? error.message : 'Terjadi kesalahan saat mencari wajah.',
                    'error');
                await Swal.fire({
                    icon: 'error',
                    title: 'Search Face ID Gagal',
                    text: error && error.message ? error.message :
                        'Terjadi kesalahan saat mencari wajah.',
                    confirmButtonText: 'Coba Lagi'
                });
            } finally {
                stopCamera();
            }
        }

        startBtn.addEventListener('click', runSearch);
        stopBtn.addEventListener('click', () => {
            stopCamera();
            setStatus('Kamera dihentikan. Tekan mulai untuk melakukan pencarian lagi.');
        });
        window.addEventListener('beforeunload', stopCamera);
    })();
    </script>
</body>

</html>