<x-app-layout>
    {{-- Commented out the library since we aren't using the recognition features --}}
    {{-- <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script> --}}

    <div class="max-w-7xl mx-auto py-10 px-4">
        {{-- Header --}}
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Time Clock</h2>
                <p class="text-gray-500 text-sm">Scan Barcode → Auto Capture</p>
            </div>
            <button type="button" id="testCameraBtn"
                class="px-4 py-2 bg-white text-gray-700 rounded-xl border border-gray-200 hover:bg-gray-200 transition font-bold text-xs uppercase tracking-wider">
                📷 Test Camera
            </button>
        </div>

        {{-- Toast Notification --}}
        <div id="toast" class="hidden mb-6 rounded-xl border p-4 text-sm font-bold transition-all shadow-sm"></div>

        <div class="bg-white rounded-2xl border shadow-sm p-6">
            {{-- ACTION TABS --}}
            <div class="flex flex-wrap gap-2 mb-6" id="actionTabs">
                <button data-action="TIME_IN"
                    class="tab-btn px-6 py-2 rounded-lg bg-indigo-600 text-white font-bold transition-all shadow-md">Time
                    In</button>
                <button data-action="BREAK_OUT"
                    class="tab-btn px-6 py-2 rounded-lg border bg-white text-gray-600 font-bold transition-all">Break
                    Out</button>
                <button data-action="BREAK_IN"
                    class="tab-btn px-6 py-2 rounded-lg border bg-white text-gray-600 font-bold transition-all">Break
                    In</button>
                <button data-action="TIME_OUT"
                    class="tab-btn px-6 py-2 rounded-lg border bg-white text-gray-600 font-bold transition-all">Time
                    Out</button>
            </div>

            {{-- Barcode Input --}}
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2 text-gray-700">Scan Barcode</label>
                <input id="employee_code"
                    class="w-full text-xl py-4 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                    placeholder="Focus here and scan..." autocomplete="off" autofocus>
            </div>
        </div>

        <div class="py-12  flex flex-col items-center justify-center text-center">
            <div class="flex items-baseline gap-2">
                <div id="clockDisplay"
                    class="text-8xl md:text-9xl font-black text-gray-900 tracking-tighter tabular-nums leading-none">
                    00:00:00
                </div>
                <div id="ampmDisplay" class="text-2xl md:text-3xl font-black uppercase text-gray-900 uppercase">
                    --
                </div>
            </div>
            <div id="dateDisplay" class="text-lg md:text-xl font-bold text-indigo-600 uppercase tracking-[0.2em] mt-4">
                MARCH 31, 2026
            </div>
        </div>
    </div>

    {{-- SCAN MODAL --}}
    <div id="faceModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-xl mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-black uppercase text-gray-800" id="modalTitle">Attendance Capture</h3>
                <span id="actionBadge"
                    class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded font-bold uppercase">TIME IN</span>
            </div>

            <div class="relative bg-black rounded-lg overflow-hidden aspect-video mb-4">
                <video id="video" class="w-full h-full object-cover scale-x-[-1]" autoplay muted
                    playsinline></video>

                <div id="countdownOverlay"
                    class="hidden absolute inset-0 flex items-center justify-center bg-black/40 z-10">
                    <span id="countdownText" class="text-white text-9xl font-black drop-shadow-2xl">3</span>
                </div>


                <div id="faceLoader"
                    class="absolute inset-0 flex items-center justify-center bg-gray-900 text-white text-sm">
                    <div class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Starting Camera...
                    </div>
                </div>
            </div>

            <p id="faceStatus" class="text-center text-sm font-bold text-indigo-600 mb-4 uppercase tracking-tighter">
                Prepare for capture...
            </p>

            <button id="cancelAuth"
                class="w-full py-2 text-gray-400 hover:text-red-500 font-bold text-xs uppercase tracking-widest border-t transition">
                Cancel
            </button>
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
            const faceModal = document.getElementById('faceModal');
            const video = document.getElementById('video');
            const faceStatus = document.getElementById('faceStatus');
            const faceLoader = document.getElementById('faceLoader');
            const actionBadge = document.getElementById('actionBadge');
            const countdownOverlay = document.getElementById('countdownOverlay');
            const countdownText = document.getElementById('countdownText');

            let selectedAction = 'TIME_IN';
            let stream = null;

            // Model Loading functionality commented out
            /*
            async function loadModels() {
                try {
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                        faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                        faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                    ]);
                } catch (e) {
                    showToast('error', "Models failed to load.");
                }
            }
            loadModels();
            */

            // Tab Controls
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.onclick = () => {
                    selectedAction = btn.dataset.action;
                    actionBadge.textContent = selectedAction.replace('_', ' ');
                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.className =
                            'tab-btn px-6 py-2 rounded-lg border bg-white text-gray-600 font-bold transition-all';
                    });
                    btn.className =
                        'tab-btn px-6 py-2 rounded-lg bg-indigo-600 text-white font-bold transition-all shadow-md';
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
                faceModal.classList.add('hidden');
                countdownOverlay.classList.add('hidden');
                input.value = '';
                input.disabled = false;
                input.focus();
            }

            document.getElementById('cancelAuth').onclick = stopCamera;
            document.getElementById('testCameraBtn').onclick = () => {
                faceModal.classList.remove('hidden');
                faceStatus.textContent = "Test Mode: Camera Check";
                startCamera();
            };

            // Main Barcode Event
            input.onkeydown = async (e) => {
                if (e.key !== 'Enter' || input.disabled) return;
                const code = input.value.trim();

                try {
                    const emp = await (await fetch(`/attendance/lookup?employee_code=${code}`)).json();
                    if (!emp.ok) throw new Error(emp.message);

                    input.disabled = true;
                    faceModal.classList.remove('hidden');
                    const cameraReady = await startCamera();

                    if (cameraReady) {
                        // Skip Analyze Face logic and go straight to countdown
                        runCaptureCountdown(code);
                    } else {
                        throw new Error("Camera not accessible.");
                    }

                } catch (err) {
                    showToast('error', err.message);
                    input.value = '';
                    input.disabled = false;
                    input.focus();
                }
            };

            function runCaptureCountdown(code) {
                let count = 3;
                countdownOverlay.classList.remove('hidden');
                countdownText.textContent = count;
                faceStatus.textContent = "STAY STILL...";

                const timer = setInterval(() => {
                    count--;
                    if (count > 0) {
                        countdownText.textContent = count;
                    } else {
                        clearInterval(timer);
                        countdownOverlay.classList.add('hidden');
                        processFinalCapture(code);
                    }
                }, 1000);
            }

            function processFinalCapture(code) {
                faceStatus.textContent = "Capturing...";

                const snapCanvas = document.createElement('canvas');
                const size = 500;
                snapCanvas.width = size;
                snapCanvas.height = size;
                const ctx = snapCanvas.getContext('2d');

                // Mirroring logic
                ctx.translate(size, 0);
                ctx.scale(-1, 1);

                const videoW = video.videoWidth;
                const videoH = video.videoHeight;

                // No-Distortion Center Crop
                const sourceSize = Math.min(videoW, videoH);
                const sourceX = (videoW - sourceSize) / 2;
                const sourceY = (videoH - sourceSize) / 2;

                ctx.drawImage(video, sourceX, sourceY, sourceSize, sourceSize, 0, 0, size, size);

                submitAttendance(code, snapCanvas.toDataURL('image/jpeg', 0.8));
            }

            async function submitAttendance(code, photo) {
                try {
                    const res = await fetch('/time/log', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            employee_code: code,
                            action: selectedAction,
                            verification_capture: photo
                        })
                    });

                    const data = await res.json();
                    stopCamera();

                    const isSuccess = (data.status === 'success' || data.ok === true);
                    showToast(isSuccess ? 'success' : 'error', data.message);

                } catch (err) {
                    stopCamera();
                    showToast('error', 'Network error. Please try again.');
                }
            }

            function showToast(type, msg) {
                toast.classList.remove('hidden', 'bg-green-50', 'text-green-800', 'border-green-200',
                    'bg-red-50', 'text-red-800', 'border-red-200', 'bg-yellow-50', 'text-yellow-800',
                    'border-yellow-200');

                toast.classList.add('mb-6', 'rounded-xl', 'border', 'p-4', 'text-sm', 'font-bold', 'block',
                    'transition-all', 'shadow-sm');

                if (type === 'success') {
                    toast.classList.add('bg-green-50', 'text-green-800', 'border-green-200');
                } else if (type === 'warning') {
                    toast.classList.add('bg-yellow-50', 'text-yellow-800', 'border-yellow-200');
                } else {
                    toast.classList.add('bg-red-50', 'text-red-800', 'border-red-200');
                }

                toast.textContent = msg;
                setTimeout(() => toast.classList.add('hidden'), 4000);
            }
        });
    </script>
</x-app-layout>
