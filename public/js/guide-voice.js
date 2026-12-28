(() => {
    const root = document.querySelector('.landmark-guide');
    if (!root) return;
    const locale = root.lang || 'en';
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const words = {
        ar: ['جارٍ التسجيل... احكِ الآن', 'جارٍ فهم السؤال...', 'تعذر تشغيل الصوت. تحقق من الصوت المختار والرصيد أو اضغط استماع.', 'تعذر تسجيل أو فهم السؤال. جرّب المايك مرة ثانية.', 'توقف عن التسجيل'],
        fr: ['Enregistrement… parlez', 'Transcription…', 'Audio indisponible. Vérifiez la voix et le quota, ou réessayez.', 'Enregistrement ou transcription impossible.', 'Arrêter'],
        en: ['Recording… speak now', 'Transcribing…', 'Audio unavailable. Check the selected voice and quota, or retry.', 'Recording or transcription failed. Try the microphone again.', 'Stop recording']
    }[locale] || [];
    let audio, audioUrl, playback, recorder, micStream, context, meter, timeout, cancelRecord;
    const stopAudio = () => {
        playback?.abort(); playback = null;
        audio?.pause(); audio = null;
        if (audioUrl) URL.revokeObjectURL(audioUrl);
        audioUrl = null;
    };
    const request = async (url, body, signal) => {
        const response = await fetch(url, {method: 'POST', body, signal, headers: {Accept:'application/json','X-CSRF-TOKEN':csrf}});
        if (!response.ok) throw new Error('Voice unavailable');
        return response;
    };
    const speak = async (token, status) => {
        if (!token) return;
        stopAudio();
        const controller = new AbortController();
        playback = controller;
        try {
            const data = new FormData(); data.append('token', token);
            const response = await request(root.dataset.speak, data, controller.signal);
            const blob = await response.blob();
            if (controller.signal.aborted) return;
            audioUrl = URL.createObjectURL(blob);
            audio = new Audio(audioUrl);
            audio.onended = () => { if (playback === controller) stopAudio(); };
            await audio.play();
        } catch {
            if (!controller.signal.aborted && status) status.textContent = words[2];
        }
    };
    const cleanup = () => {
        clearInterval(meter); clearTimeout(timeout);
        micStream?.getTracks().forEach(track => track.stop());
        micStream = null;
        context?.close().catch(() => {}); context = null;
    };
    const cancel = () => {
        cancelRecord?.(); cancelRecord = null;
        stopAudio();
    };
    function bindMic(button, status, onQuestion, onBusy = () => {}, canStart = () => true) {
        if (!button || !navigator.mediaDevices?.getUserMedia || !window.MediaRecorder) return;
        button.hidden = false;
        const original = button.textContent;
        let local = null;
        button.addEventListener('click', async () => {
            if (local) { if (recorder?.state === 'recording') recorder.stop(); return; }
            if (cancelRecord || !canStart()) return;
            stopAudio(); onBusy(true);
            const controller = new AbortController(); local = controller;
            const done = () => {
                if (local !== controller) return;
                cleanup(); recorder = null; local = null; cancelRecord = null;
                button.textContent = original; button.setAttribute('aria-pressed', 'false'); onBusy(false);
            };
            cancelRecord = () => {
                controller.abort();
                if (recorder?.state === 'recording') recorder.stop();
                done();
            };
            try {
                const stream = await navigator.mediaDevices.getUserMedia({audio:{echoCancellation:true,noiseSuppression:true}});
                if (controller.signal.aborted) { stream.getTracks().forEach(t => t.stop()); return; }
                micStream = stream;
                const mime = ['audio/webm;codecs=opus','audio/mp4','audio/ogg;codecs=opus'].find(t => MediaRecorder.isTypeSupported(t));
                recorder = mime ? new MediaRecorder(stream,{mimeType:mime}) : new MediaRecorder(stream);
                const chunks = [];
                recorder.ondataavailable = event => { if (event.data.size) chunks.push(event.data); };
                recorder.onstop = async () => {
                    if (controller.signal.aborted) return;
                    cleanup();
                    const type = recorder.mimeType || chunks[0]?.type || 'audio/webm';
                    const ext = type.includes('mp4') ? 'm4a' : type.includes('ogg') ? 'ogg' : 'webm';
                    const blob = new Blob(chunks,{type});
                    status.textContent = words[1];
                    try {
                        const data = new FormData(); data.append('audio',blob,'question.'+ext); data.append('guide_locale',locale);
                        const response = await request(root.dataset.transcribe,data,controller.signal);
                        const result = await response.json();
                        if (controller.signal.aborted) return;
                        done(); status.textContent = ''; if (typeof result.question === 'string' && result.question.trim()) onQuestion(result.question.trim());
                    } catch { if (!controller.signal.aborted) { done(); status.textContent = words[3]; } }
                };
                recorder.start();
                button.setAttribute('aria-pressed', 'true');
                button.textContent = words[4]; status.textContent = words[0];
                timeout = setTimeout(() => { if (recorder?.state === 'recording') recorder.stop(); }, 15000);
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (AudioContext) {
                    context = new AudioContext();
                    const analyser = context.createAnalyser();
                    analyser.fftSize = 1024;
                    context.createMediaStreamSource(stream).connect(analyser);
                    const samples = new Float32Array(analyser.fftSize);
                    let lastVoice = 0, voiced = 0;
                    const started = Date.now();
                    context.resume().catch(() => {});
                    meter = setInterval(() => {
                        analyser.getFloatTimeDomainData(samples);
                        const rms = Math.sqrt(samples.reduce((total, v) => total + v*v, 0)/samples.length);
                        if (rms > .012) { lastVoice = Date.now(); voiced++; }
                        if (!lastVoice && Date.now()-started > 7000 && recorder?.state === 'recording') { cancelRecord?.(); status.textContent = words[3]; return; }
                        if (voiced >= 3 && Date.now()-lastVoice > 1800 && recorder?.state === 'recording') recorder.stop();
                    },100);
                }
            } catch { if (!controller.signal.aborted) { if (recorder?.state === 'recording') { controller.abort(); recorder.stop(); } done(); status.textContent = words[3]; } }
        });
    }
    window.guideVoice = {speak, stopAudio, cancel, bindMic};
    window.addEventListener('pagehide', cancel);
    document.addEventListener('visibilitychange', () => { if (document.hidden) cancel(); });
})();
