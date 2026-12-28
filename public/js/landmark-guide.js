(() => {
    const button = document.getElementById('landmark-speak');
    if (!button || !window.guideVoice || !button.dataset.token) return;
    button.hidden = false;
    button.addEventListener('click', () => window.guideVoice.speak(button.dataset.token, document.getElementById('landmark-answer')));
})();
(() => {
    const photo = document.getElementById('landmark-photo');
    if (!photo) return;
    const camera = document.getElementById('landmark-camera');
    const video = document.getElementById('landmark-video');
    const capture = document.getElementById('landmark-capture');
    const preview = document.getElementById('landmark-preview');
    const error = document.getElementById('landmark-camera-error');
    let stream, url;
    const stop = () => { stream?.getTracks().forEach(track => track.stop()); stream = null; video.srcObject = null; video.hidden = capture.hidden = true; };
    const show = () => { if (url) URL.revokeObjectURL(url); const file = photo.files[0]; preview.hidden = !file; if (file) preview.src = url = URL.createObjectURL(file); };
    photo.addEventListener('change', () => { stop(); show(); });
    if (navigator.mediaDevices?.getUserMedia && typeof DataTransfer !== 'undefined') {
        camera.hidden = false;
        camera.addEventListener('click', async () => {
            stop(); error.textContent = ''; camera.disabled = true;
            try { stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}},audio:false}); video.srcObject = stream; video.hidden = capture.hidden = false; }
            catch { error.textContent = ({ar:'تعذر فتح الكاميرا. اختر صورة.',fr:'Caméra indisponible. Choisissez une photo.'})[(document.querySelector('.landmark-guide')?.lang || document.documentElement.lang).slice(0,2)] || 'Camera unavailable. Choose a photo.'; }
            finally { camera.disabled = false; }
        });
        capture.addEventListener('click', () => {
            if (!video.videoWidth) return;
            const canvas = document.createElement('canvas'); const scale = Math.min(1, 1600 / Math.max(video.videoWidth,video.videoHeight));
            canvas.width = Math.round(video.videoWidth*scale); canvas.height = Math.round(video.videoHeight*scale);
            canvas.getContext('2d').drawImage(video,0,0,canvas.width,canvas.height);
            canvas.toBlob(blob => { if (!blob) return; const transfer = new DataTransfer(); transfer.items.add(new File([blob],'landmark.jpg',{type:'image/jpeg'})); photo.files = transfer.files; stop(); show(); },'image/jpeg',.85);
        });
    }
    photo.form.addEventListener('submit', () => { stop(); photo.form.querySelector('[type=submit]').disabled = true; });
    window.addEventListener('pagehide', stop);
    const form = document.getElementById('landmark-question');
    if (!form) return;
    const answer = document.getElementById('landmark-answer');
    const input = document.getElementById('landmark-question-input');
    const send = form.querySelector('[type=submit]');
    const lang = document.querySelector('.landmark-guide')?.lang || document.documentElement.lang || 'en';
    const fallback = ({ar:'تعذر الحصول على إجابة. حاول مجدداً.',fr:'Réponse indisponible. Réessayez.'})[lang.slice(0,2)] || 'Unable to answer. Try again.';
    const history = [];
    let sending = false;
    form.addEventListener('submit', async event => {
        event.preventDefault(); if (sending) return; sending = true; send.disabled = true; answer.textContent = '…'; window.guideVoice?.stopAudio();
        try {
            const body = new FormData(form);
            history.forEach((turn,i) => { body.append('history['+i+'][question]',turn.question); body.append('history['+i+'][answer]',turn.answer); });
            const response = await fetch(form.action,{method:'POST',body,headers:{Accept:'application/json'}});
            const data = await response.json();
            if (!response.ok) throw new Error();
            answer.textContent = data.answer;
            history.push({question:input.value,answer:data.answer}); if (history.length>4) history.shift();
            input.value = ''; window.guideVoice?.speak(data.speech_token,answer);
        }
        catch { answer.textContent = fallback; } finally { sending = false; send.disabled = false; }
    });
    const mic = document.getElementById('landmark-mic');
    window.guideVoice?.bindMic(mic, answer, question => { input.value = question; form.requestSubmit(); }, busy => { send.disabled = busy || sending; }, () => !sending);
})();
