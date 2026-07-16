<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BFAR Biometric System</title>
    <link rel="shortcut icon" href="{{ asset('images/bfar-logo.png') }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
</head>

<body class="bg-gray-50 font-sans antialiased">

    <nav class="bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="/" class="flex items-center gap-3">
                        <img src="{{ asset('images/bfar-logo.png') }}" class="h-10 w-10 object-contain" alt="Logo">
                        <div class="leading-tight">
                            <div class="text-sm font-extrabold text-gray-900 uppercase">Bureau of Fisheries</div>
                            <div class="text-xs font-semibold text-indigo-700 uppercase">And Aquatic Resources XI</div>
                        </div>
                    </a>
                </div>

                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center text-sm font-medium text-gray-600 hover:text-gray-800 transition">
                            <div>{{ Auth::check() ? Auth::user()->name : 'GUEST' }}</div>
                            <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                <path
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white border rounded shadow-lg z-50 py-1">
                            <a href="/client" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Login as
                                Client</a>
                            <a href="/login" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Login as
                                Admin</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-10 px-4">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Biometric Time Clock</h1>
                <p class="text-gray-600 mt-2 font-medium">Scan your employee barcode to begin facial verification.</p>
            </div>

            <button type="button" id="testCameraBtn"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition text-sm font-bold shadow-sm text-gray-700">
                📷 Test Camera System
            </button>
        </div>

        {{-- RESULT MODAL --}}
        <div id="resultModal"
            class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-black/50 backdrop-blur-md">
            <div id="modalContainer"
                class="bg-white rounded-3xl shadow-2xl p-8 w-full max-w-md mx-4 text-center border-t-8 transition-all scale-95 opacity-0">
                <div id="modalIcon" class="mb-4 flex justify-center"></div>
                <h3 id="resultTitle" class="text-2xl font-black uppercase mb-2"></h3>
                <p id="resultMessage" class="text-gray-600 font-bold mb-8"></p>
                <button id="closeResultBtn"
                    class="w-full py-4 bg-gray-100 hover:bg-gray-200 text-gray-800 font-black rounded-2xl transition uppercase tracking-widest text-sm">
                    Close (<span id="resultTimer">5</span>s)
                </button>
            </div>
        </div>

        <div id="toast" class="hidden mb-6 rounded-2xl border p-5 text-sm font-bold shadow-sm transition-all"></div>

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <label class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-4 block">Select Attendance
                    Action</label>
                <div class="flex flex-wrap gap-3">
                    <button data-action="TIME_IN"
                        class="tab-btn px-8 py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-100">Time
                        In</button>
                    <button data-action="BREAK_OUT"
                        class="tab-btn px-8 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-bold hover:bg-gray-50 transition">Break
                        Out</button>
                    <button data-action="BREAK_IN"
                        class="tab-btn px-8 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-bold hover:bg-gray-50 transition">Break
                        In</button>
                    <button data-action="TIME_OUT"
                        class="tab-btn px-8 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-bold hover:bg-gray-50 transition">Time
                        Out</button>
                </div>
            </div>

            <div class="p-10">
                <div class="w-full">
                    <div class="flex items-center justify-between mb-3">
                        <label for="employee_code"
                            class="text-sm font-bold text-gray-700 uppercase tracking-wide">Barcode Input</label>
                        <span class="flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-[10px] font-black text-emerald-600 uppercase">System Ready</span>
                        </span>
                    </div>

                    <div class="relative">
                        <input id="employee_code" type="text"
                            class="block w-full text-4xl font-mono font-bold py-8 px-8 rounded-2xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none placeholder:text-gray-200"
                            placeholder="PLEASE SCAN BARCODE..." autocomplete="off" autofocus>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-8 pointer-events-none">
                            <svg class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                        <p class="text-xs text-indigo-700 font-bold flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Note: The scanner will automatically process your ID. Ensure the text box is focused.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-12  flex flex-col items-center justify-center text-center">
            <div class="flex items-baseline gap-2">
                <div id="clockDisplay"
                    class="text-8xl md:text-9xl font-black text-gray-900 tracking-tighter tabular-nums leading-none">
                    00:00:00
                </div>
                <div id="ampmDisplay" class="text-2xl md:text-3xl font-black text-gray-900 uppercase">
                    --
                </div>
            </div>
            <div id="dateDisplay"
                class="text-lg md:text-xl font-bold text-indigo-600 uppercase tracking-[0.2em] mt-4">
                MARCH 31, 2026
            </div>
        </div>
    </div>



    <div id="faceModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-xl mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-black uppercase text-gray-800">Biometric Scan</h3>
                <span id="actionBadge"
                    class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded font-bold uppercase">TIME IN</span>
            </div>
            <div class="relative bg-black rounded-xl overflow-hidden aspect-video mb-4">
                <video id="video" class="w-full h-full object-cover scale-x-[-1]" autoplay muted
                    playsinline></video>
                <div id="countdownOverlay"
                    class="hidden absolute inset-0 flex items-center justify-center bg-black/30 z-10">
                    <span id="countdownText"
                        class="text-white text-9xl font-black animate-bounce drop-shadow-lg">3</span>
                </div>
                <div id="faceLoader"
                    class="absolute inset-0 flex items-center justify-center bg-gray-900 text-white text-sm">
                    <div class="flex items-center gap-2 italic animate-pulse">Loading Camera...</div>
                </div>
            </div>
            <p id="faceStatus" class="text-center text-sm font-bold text-indigo-600 mb-4 uppercase tracking-widest">
                Looking for face...</p>
            <button id="cancelAuth"
                class="w-full py-2 text-gray-400 hover:text-red-500 font-bold text-xs uppercase border-t transition">Close</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const clockDisplay = document.getElementById('clockDisplay');
            const dateDisplay = document.getElementById('dateDisplay');
            const ampmDisplay = document.getElementById('ampmDisplay');

            function updateClock() {
                const now = new Date();

                let hours = now.getHours();
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                const ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12;
                hours = hours ? hours : 12;
                const hoursStr = String(hours).padStart(2, '0');

                clockDisplay.textContent = `${hoursStr}:${minutes}:${seconds}`;
                ampmDisplay.textContent = ampm;

                const options = {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                dateDisplay.textContent = now.toLocaleDateString('en-US', options).toUpperCase();
            }

            setInterval(updateClock, 1000);
            updateClock();

            // const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/';
            const input = document.getElementById('employee_code');
            const toast = document.getElementById('toast');

            const resultModal = document.getElementById('resultModal');
            const modalContainer = document.getElementById('modalContainer');
            const modalIcon = document.getElementById('modalIcon');
            const resultTitle = document.getElementById('resultTitle');
            const resultMessage = document.getElementById('resultMessage');
            const resultTimer = document.getElementById('resultTimer');
            const closeResultBtn = document.getElementById('closeResultBtn');

            const faceModal = document.getElementById('faceModal');
            const video = document.getElementById('video');
            const faceStatus = document.getElementById('faceStatus');
            const faceLoader = document.getElementById('faceLoader');
            const actionBadge = document.getElementById('actionBadge');
            const countdownOverlay = document.getElementById('countdownOverlay');
            const countdownText = document.getElementById('countdownText');

            let selectedAction = 'TIME_IN';
            let stream = null;
            let isTestMode = false;
            let resultTimerInterval = null;

            // Face Recognition Models Disabled (Restored reference)
            /*
            async function loadModels() {
                try {
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                        faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                        faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                    ]);
                } catch (e) { showToast('error', "Models failed to load."); }
            }
            loadModels();
            */

            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.onclick = () => {
                    selectedAction = btn.dataset.action;
                    actionBadge.textContent = selectedAction.replace('_', ' ');
                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.className =
                            'tab-btn px-8 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-bold hover:bg-gray-50 transition';
                    });
                    btn.className =
                        'tab-btn px-8 py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-100';
                    input.focus();
                };
            });

            async function startCamera() {
                if (stream) return true;
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: 640,
                            height: 480
                        }
                    });
                    video.srcObject = stream;
                    faceLoader.classList.add('hidden');
                    return true;
                } catch (err) {
                    return false;
                }
            }

            function stopCamera() {
                if (stream) stream.getTracks().forEach(t => t.stop());
                stream = null;
                isTestMode = false;
                faceModal.classList.add('hidden');
                countdownOverlay.classList.add('hidden');
                input.value = '';
                input.disabled = false;
                input.focus();
            }

            // Test Camera Button Logic
            document.getElementById('testCameraBtn').onclick = async () => {
                isTestMode = true;
                faceModal.classList.remove('hidden');
                faceStatus.textContent = "TEST MODE: CAMERA ACTIVE";
                actionBadge.textContent = "TEST";
                await startCamera();
            };

            document.getElementById('cancelAuth').onclick = stopCamera;

            input.onkeydown = async (e) => {
                if (e.key !== 'Enter' || input.disabled) return;
                const code = input.value.trim();

                try {
                    const response = await fetch(`/attendance/lookup?employee_code=${code}`);
                    if (!response.ok) {
                        const errData = await response.json().catch(() => ({}));
                        throw new Error(errData.message || "Employee not found.");
                    }

                    const emp = await response.json();
                    if (!emp.ok) throw new Error(emp.message);

                    input.disabled = true;
                    faceModal.classList.remove('hidden');

                    const cameraReady = await startCamera();
                    if (!cameraReady) throw new Error("Could not access camera.");

                    let timeLeft = 3;
                    countdownOverlay.classList.remove('hidden');
                    countdownText.textContent = timeLeft;
                    faceStatus.textContent = "READY...";

                    const countdownInterval = setInterval(() => {
                        timeLeft -= 1;
                        if (timeLeft > 0) {
                            countdownText.textContent = timeLeft;
                        } else {
                            clearInterval(countdownInterval);
                            countdownOverlay.classList.add('hidden');
                            if (!isTestMode) captureAndSubmit(code);
                        }
                    }, 1000);

                } catch (err) {
                    showToast('error', err.message);
                    input.value = '';
                    input.disabled = false;
                    input.focus();
                }
            };

            function captureAndSubmit(code) {
                if (!stream || isTestMode) return;

                const snapCanvas = document.createElement('canvas');
                snapCanvas.width = 500;
                snapCanvas.height = 500;
                const ctx = snapCanvas.getContext('2d');
                ctx.translate(500, 0);
                ctx.scale(-1, 1);

                const vW = video.videoWidth;
                const vH = video.videoHeight;
                const sSize = Math.min(vW, vH);
                const sX = (vW - sSize) / 2;
                const sY = (vH - sSize) / 2;

                ctx.drawImage(video, sX, sY, sSize, sSize, 0, 0, 500, 500);
                faceStatus.textContent = "Processing Attendance...";
                submitAttendance(code, snapCanvas.toDataURL('image/jpeg', 0.8));
            }

            // Face Recognition logic preserved
            /*
            const interval = setInterval(async () => {
                if (!stream) { clearInterval(interval); return; }
                const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptor();
                if (detection) {
                    const match = matcher.findBestMatch(detection.descriptor);
                }
            }, 400);
            */

            async function submitAttendance(code, photo) {
                try {
                    const res = await fetch('/time/log', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            employee_code: code,
                            action: selectedAction,
                            verification_capture: photo
                        })
                    });
                    if (res.redirected) {
                        location.reload();
                        return;
                    }
                    const data = await res.json();
                    stopCamera();
                    let type = data.ok ? (data.duplicate ? 'warning' : 'success') : 'error';
                    showToast(type, data.message);
                } catch (err) {
                    stopCamera();
                    showToast('error', "Server error. Please try again.");
                }
            }

            closeResultBtn.onclick = () => {
                resultModal.classList.add('hidden');
                modalContainer.classList.remove('scale-100', 'opacity-100');
                modalContainer.classList.add('scale-95', 'opacity-0');
                if (resultTimerInterval) clearInterval(resultTimerInterval);
                input.focus();
            };

            function showToast(type, msg) {
                if (resultTimerInterval) clearInterval(resultTimerInterval);

                // Styling based on type
                let borderColor = 'border-red-500';
                let titleText = 'Error Occurred';
                let titleColor = 'text-red-600';
                let icon =
                    `<div class="bg-red-100 p-4 rounded-full"><svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg></div>`;

                if (type === 'success') {
                    borderColor = 'border-green-500';
                    titleText = 'Log Successful';
                    titleColor = 'text-green-600';
                    icon =
                        `<div class="bg-green-100 p-4 rounded-full"><svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>`;
                } else if (type === 'warning') {
                    borderColor = 'border-yellow-500';
                    titleText = 'Notice';
                    titleColor = 'text-yellow-600';
                    icon =
                        `<div class="bg-yellow-100 p-4 rounded-full"><svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></div>`;
                }

                // Apply styles to Modal
                modalContainer.className =
                    `bg-white rounded-3xl shadow-2xl p-8 w-full max-w-md mx-4 text-center border-t-8 transition-all scale-100 opacity-100 ${borderColor}`;
                resultTitle.className = `text-2xl font-black uppercase mb-2 ${titleColor}`;
                resultTitle.textContent = titleText;
                resultMessage.textContent = msg;
                modalIcon.innerHTML = icon;

                resultModal.classList.remove('hidden');

                // Start 5s countdown
                let timeLeft = 5;
                resultTimer.textContent = timeLeft;

                resultTimerInterval = setInterval(() => {
                    timeLeft--;
                    resultTimer.textContent = timeLeft;
                    if (timeLeft <= 0) {
                        closeResultBtn.click();
                    }
                }, 1000);
            }
        });
    </script>
</body>

</html>
