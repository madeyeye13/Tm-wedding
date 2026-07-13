<div>
<div>
    <div class="mb-8">
    <style>
        @media (max-width: 768px) {
            .admin-table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border: 1px solid var(--color-border);
            }
            .admin-table-wrapper table {
                min-width: 900px;
            }
            .admin-table-wrapper thead th {
                font-size: 0.8125rem !important;
                padding: 0.75rem !important;
            }
            .admin-table-wrapper tbody td {
                font-size: 0.8125rem !important;
                padding: 0.75rem !important;
            }
            .responsive-two-col {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Check-in Scanner
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Scan guest QR codes or enter tokens manually. PIN stays active until you logout.
        </p>
    </div>

    <div class="responsive-two-col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        {{-- LEFT COLUMN: PIN & Scanner --}}
        <div>
            @if (!$pinAuthenticated)
                {{-- PIN Entry --}}
                <div style="background: white; border: 1px solid var(--color-border); padding: 2rem;">
                    <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                        Enter Check-in PIN
                    </h2>

                    <form wire:submit.prevent="authenticatePin">
                        <div>
                            <label class="form-label">PIN</label>
                            <input
                                type="password"
                                wire:model="enteredPin"
                                placeholder="••••"
                                class="form-input"
                                style="font-size: 1.5rem; text-align: center; letter-spacing: 0.3em;"
                                autofocus
                            >
                            @if ($pinError)
                                <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $pinError }}</p>
                            @endif
                        </div>

                        <button type="submit" class="btn-gold w-full" style="min-height: 2.75rem; margin-top: 1rem;">
                            Authenticate
                        </button>
                    </form>

                    <div style="background: #fef3c7; border: 1px solid #fcd34d; padding: 1rem; margin-top: 1.5rem;">
                        <p style="color: #92400e; font-size: 0.875rem; margin: 0;">
                            Ask your administrator for the check-in PIN.
                        </p>
                    </div>
                </div>
            @else
                {{-- Scanner Active --}}
                <div x-data="qrScanner()" x-init="init()" @resumeScanning.window="resumeScanning()">
                    {{-- PIN Status --}}
                    <div style="background: #f0fdf4; border: 1px solid #86efac; padding: 1rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                        <p style="color: #166534; font-size: 0.875rem; margin: 0;">
                            ✓ PIN authenticated - Scanner ready
                        </p>
                        <button wire:click="logout" style="background: none; border: none; color: #166534; cursor: pointer; text-decoration: underline; font-size: 0.875rem; font-weight: 600;">
                            Logout
                        </button>
                    </div>

                    {{-- Start button --}}
                    <div x-show="!cameraActive" class="admin-card" style="background: white; border: 1px solid var(--color-border); padding: 2rem; text-align: center; margin-bottom: 1.5rem;">
                        <p style="font-size: 2.5rem; margin: 0 0 1rem;">📱</p>
                        <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
                            Ready to Scan
                        </h3>
                        <p style="color: var(--color-muted); font-size: 0.875rem; margin-bottom: 1.5rem;">
                            Guest details appear as a popup — no page navigation needed.
                        </p>
                        <button @click="startCamera()" class="btn-gold" style="min-width: 160px; padding: 0.75rem 1.5rem;">
                            Start Camera
                        </button>
                        <p x-show="errorMsg" x-cloak x-text="errorMsg"
                           style="color: #ef4444; font-size: 12px; margin-top: 12px; line-height: 1.6;"></p>
                    </div>

                    {{-- Camera view --}}
                    <div x-show="cameraActive" x-cloak style="margin-bottom: 1.5rem;">
                        <div style="position: relative; background: #000; overflow: hidden; border: 1px solid var(--color-border);">
                            <video x-ref="video" autoplay playsinline muted
                                   style="width: 100%; display: block; max-height: 350px; object-fit: cover;"></video>
                            <canvas x-ref="canvas" style="display: none;"></canvas>

                            {{-- Aim frame --}}
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                                <div style="width: 200px; height: 200px; position: relative;">
                                    <div style="position: absolute; top: 0; left: 0; width: 28px; height: 28px; border-top: 3px solid #C9A84C; border-left: 3px solid #C9A84C;"></div>
                                    <div style="position: absolute; top: 0; right: 0; width: 28px; height: 28px; border-top: 3px solid #C9A84C; border-right: 3px solid #C9A84C;"></div>
                                    <div style="position: absolute; bottom: 0; left: 0; width: 28px; height: 28px; border-bottom: 3px solid #C9A84C; border-left: 3px solid #C9A84C;"></div>
                                    <div style="position: absolute; bottom: 0; right: 0; width: 28px; height: 28px; border-bottom: 3px solid #C9A84C; border-right: 3px solid #C9A84C;"></div>
                                    <div style="position: absolute; left: 0; right: 0; height: 2px; background: linear-gradient(to right, transparent, #C9A84C, transparent); animation: scanline 2s ease-in-out infinite;"></div>
                                </div>
                            </div>

                            {{-- Green flash on detect --}}
                            <div x-show="flashGreen" x-cloak
                                 style="position: absolute; inset: 0; background: rgba(201, 168, 76, 0.2); display: flex; align-items: center; justify-content: center;">
                                <div style="background: var(--color-gold); border-radius: 50%; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center;">
                                    <svg style="width: 28px; height: 28px; color: #fff;" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                                    </svg>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div style="position: absolute; bottom: 8px; left: 0; right: 0; text-align: center;">
                                <span style="background: rgba(0, 0, 0, 0.6); color: #fff; font-size: 11px; padding: 3px 12px; letter-spacing: 0.08em;">
                                    POINT AT GUEST QR CODE
                                </span>
                            </div>
                        </div>

                        <div style="display: flex; gap: 8px; margin-top: 8px;">
                            <button @click="switchCamera()"
                                    style="flex: 1; padding: 9px; border: 1px solid var(--color-border); background: #fff; font-size: 12px; cursor: pointer; font-weight: 500;">
                                🔄 Flip Camera
                            </button>
                            <button @click="stopCamera()"
                                    style="flex: 1; padding: 9px; border: 1px solid #fca5a5; background: #fff5f5; color: #dc2626; font-size: 12px; cursor: pointer; font-weight: 500;">
                                Stop
                            </button>
                        </div>
                    </div>

                    {{-- Manual Entry --}}
                    <div style="background: white; border: 1px solid var(--color-border); padding: 1.5rem;">
                        <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; margin: 0 0 1rem; font-weight: 600;">Manual Entry</p>
                        
                        <form wire:submit.prevent="searchByToken">
                            <input
                                type="text"
                                wire:model="manualToken"
                                id="qr-manual-token"
                                placeholder="Paste token or QR data"
                                class="form-input"
                                style="font-family: monospace; font-size: 0.875rem; margin-bottom: 0.75rem;"
                            >
                            <button type="submit" class="btn-outline-gold w-full" style="padding: 0.75rem;">
                                Search
                            </button>
                        </form>
                    </div>

                    @if ($scanError)
                        <div style="background: #fee2e2; border: 1px solid #fca5a5; padding: 1rem; margin-top: 1.5rem;">
                            <p style="color: #991b1b; font-size: 0.875rem; margin: 0;">⚠ {{ $scanError }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- RIGHT COLUMN: Guest Info --}}
        <div>
            @if ($pinAuthenticated && !$scannedRsvp)
                {{-- Waiting for Scan --}}
                <div style="background: var(--color-ivory); border: 2px dashed var(--color-border); padding: 3rem; text-align: center; min-height: 500px; display: flex; flex-direction: column; justify-content: center;">
                    <p style="font-size: 2.5rem; margin: 0 0 1rem;">📱</p>
                    <p style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin: 0 0 0.75rem;">
                        Ready to scan
                    </p>
                    <p style="color: var(--color-muted); font-size: 0.9375rem; margin: 0;">
                        Point camera at guest QR code or enter token manually
                    </p>
                </div>
            @elseif ($scannedRsvp)
                {{-- Guest Info --}}
                <div style="background: white; border: 1px solid var(--color-border); padding: 2rem;">
                    @if ($scannedRsvp->isCheckedIn())
                        <div style="background: var(--color-gold); color: white; padding: 0.75rem; margin-bottom: 1.5rem; text-align: center; font-size: 0.875rem; font-weight: 600; letter-spacing: 0.05em;">
                            ✓ CHECKED IN — {{ $scannedRsvp->checked_in_at->format('g:i A') }}
                        </div>
                    @endif

                    <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-obsidian); margin: 0 0 1.5rem;">
                        {{ $scannedRsvp->full_name }}
                    </h2>

                    <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                            <span style="color: #6b6b6b;">Relationship</span>
                            <span style="font-weight: 500;">{{ ucfirst($scannedRsvp->relationship) }}</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border); margin-top: 0.75rem;">
                            <span style="color: #6b6b6b;">Party Size</span>
                            <span style="font-weight: 500; color: var(--color-gold);">
                                {{ $scannedRsvp->getTotalPartySize() }} {{ $scannedRsvp->getTotalPartySize() === 1 ? 'person' : 'people' }}
                            </span>
                        </div>

                        @if ($scannedRsvp->additional_guest_names && count($scannedRsvp->additional_guest_names) > 0)
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--color-border);">
                                <p style="color: #6b6b6b; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.5rem;">Guests Accompanying</p>
                                <ul style="list-style: none; padding: 0; margin: 0;">
                                    @foreach ($scannedRsvp->additional_guest_names as $name)
                                        <li style="padding: 0.25rem 0; color: #333;">• {{ $name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    {{-- Action Buttons --}}
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        @if (!$scannedRsvp->isCheckedIn())
                            <button
                                wire:click="confirmCheckIn"
                                wire:loading.attr="disabled"
                                class="btn-gold"
                                style="padding: 1rem;"
                            >
                                <span wire:loading.remove>✓ Check In</span>
                                <span wire:loading>Processing...</span>
                            </button>
                        @else
                            <button disabled class="btn-gold" style="padding: 1rem; opacity: 0.5;">
                                Already Checked In
                            </button>
                        @endif

                        <button wire:click="clearSelection" class="btn-outline-gold" style="padding: 1rem;" onclick="Alpine.dispatch(window, 'resumeScanning')">
                            Next Guest
                        </button>
                    </div>
                </div>
            @elseif (!$pinAuthenticated)
                {{-- PIN Required --}}
                <div style="background: var(--color-ivory); border: 2px dashed var(--color-border); padding: 3rem; text-align: center; min-height: 500px; display: flex; flex-direction: column; justify-content: center;">
                    <p style="font-size: 2.5rem; margin: 0 0 1rem;">🔐</p>
                    <p style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin: 0 0 0.75rem;">
                        Enter PIN to begin
                    </p>
                    <p style="color: var(--color-muted); font-size: 0.9375rem; margin: 0;">
                        PIN keeps your scanner session secure
                    </p>
                </div>
            @endif
        </div>
    </div>

    <style>
        @keyframes scanline {
            0%   { top: 0; }
            50%  { top: calc(100% - 2px); }
            100% { top: 0; }
        }
    </style>

    {{-- jsQR library as fallback --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsqr/1.4.0/jsQR.min.js" crossorigin="anonymous"></script>
    <script>
        function qrScanner() {
            return {
                cameraActive: false,
                stream: null,
                scanning: false,
                scanInterval: null,
                facingMode: 'environment',
                errorMsg: '',
                flashGreen: false,

                init() {
                    console.log('[Scanner] Component initialized');
                },

                async startCamera() {
                    this.errorMsg = '';
                    console.log('[Scanner] Requesting camera access...');
                    
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: { ideal: this.facingMode }, width: { ideal: 1280 }, height: { ideal: 720 } },
                            audio: false,
                        });
                    } catch(e) {
                        try {
                            this.stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                        } catch(e2) {
                            this.errorMsg = e.name === 'NotAllowedError'
                                ? 'Camera permission denied. Please allow camera access and reload.'
                                : 'Camera error: ' + e.message;
                            console.error('[Scanner] Camera error:', e);
                            return;
                        }
                    }

                    const video = this.$refs.video;
                    video.srcObject = this.stream;
                    video.onloadedmetadata = () => {
                        video.play().then(() => {
                            this.cameraActive = true;
                            this.scanning = true;
                            console.log('[Scanner] Camera started, beginning scan...');
                            setTimeout(() => this.beginScan(), 800);
                        });
                    };
                },

                beginScan() {
                    if (!this.scanning) return;
                    if ('BarcodeDetector' in window) {
                        this.scanNative();
                    } else {
                        this.scanJsQR();
                    }
                },

                async scanNative() {
                    let detector;
                    try {
                        detector = new BarcodeDetector({ formats: ['qr_code'] });
                    } catch(e) {
                        console.log('[Scanner] Native API not available, using jsQR');
                        this.scanJsQR();
                        return;
                    }

                    const video = this.$refs.video;
                    const loop = async () => {
                        if (!this.scanning || !this.cameraActive) return;
                        try {
                            const codes = await detector.detect(video);
                            if (codes.length > 0) {
                                this.onDetected(codes[0].rawValue);
                                return;
                            }
                        } catch(e) {}
                        requestAnimationFrame(loop);
                    };
                    requestAnimationFrame(loop);
                },

                scanJsQR() {
                    const video = this.$refs.video;
                    const canvas = this.$refs.canvas;
                    if (typeof jsQR === 'undefined') {
                        this.errorMsg = 'Scanner library failed to load. Please refresh.';
                        return;
                    }
                    
                    if (this.scanInterval) clearInterval(this.scanInterval);
                    
                    this.scanInterval = setInterval(() => {
                        if (!this.scanning || !video || video.readyState < 2 || video.videoWidth === 0) return;
                        
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(video, 0, 0);
                        
                        try {
                            const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            const code = jsQR(imgData.data, imgData.width, imgData.height, { inversionAttempts: 'attemptBoth' });
                            if (code && code.data) this.onDetected(code.data);
                        } catch(e) {}
                    }, 150);
                },

                onDetected(data) {
                    console.log('[Scanner] QR Detected:', data);
                    this.scanning = false;
                    if (this.scanInterval) { clearInterval(this.scanInterval); this.scanInterval = null; }

                    this.flashGreen = true;
                    setTimeout(() => { this.flashGreen = false; }, 600);

                    // Call Livewire method
                    this.$wire.searchByQrData(data.trim());
                },

                resumeScanning() {
                    console.log('[Scanner] Resuming scan...');
                    this.scanning = true;
                    this.beginScan();
                },

                stopCamera() {
                    this.scanning = false;
                    if (this.stream) { this.stream.getTracks().forEach(t => t.stop()); this.stream = null; }
                    if (this.scanInterval) { clearInterval(this.scanInterval); this.scanInterval = null; }
                    this.cameraActive = false;
                    this.flashGreen = false;
                    console.log('[Scanner] Camera stopped');
                },

                async switchCamera() {
                    this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
                    console.log('[Scanner] Switching to:', this.facingMode);
                    this.stopCamera();
                    await new Promise(r => setTimeout(r, 300));
                    this.startCamera();
                },
            }
        }
    </script>
</div>