(() => {
    const root = document.getElementById('live-guide');
    if (!root) return;
    const el = id => document.getElementById('live-' + id);
    const video = el('video'), status = el('status'), form = el('question');
    const lang = document.querySelector('.landmark-guide')?.lang || document.documentElement.lang || 'en';
    const messages = {en:['Camera unavailable. Use HTTPS or localhost and allow camera access.','Analyzing…','No confident match. Try a clearer photo of a Jordanian landmark.','Guide unavailable. Try again.','Camera ready','Session ended','Automatic scan limit reached. Use Analyze photo.'],ar:['تعذر فتح الكاميرا. استخدم HTTPS واسمح بالوصول.','جارٍ التحليل…','لم يتم تحديد المعلم بثقة. جرّب صورة أوضح لمعْلم في الأردن.','المرشد غير متاح. حاول مجدداً.','الكاميرا جاهزة','انتهت الجلسة','انتهى حد التحليل التلقائي. استخدم تحليل الصورة.'],fr:['Caméra indisponible. Utilisez HTTPS et autorisez la caméra.','Analyse…','Monument non identifié. Essayez une photo plus claire.','Guide indisponible. Réessayez.','Caméra prête','Session terminée','Limite automatique atteinte. Analysez manuellement.']}[lang.slice(0,2)] || [];
    let stream, timer, controller, active = false, busy = false, muted = false, facing = 'environment', generation = 0, site = null, previous = null, lastScan = 0, scans = 0, automatic = 0;
    const spoken = new Set();
    let recording = false, voicePending = false, pendingMic = false; const history = [];
    const say = token => { if (!muted) window.guideVoice?.speak(token,status); };
    const controls = running => { el('mic').hidden = false; el('start').hidden = running; for (const id of ['scan','flip','mute','stop']) el(id).hidden = !running; video.hidden = !running; };
    const stop = () => { active = false; voicePending = false; pendingMic = false; generation++; clearInterval(timer); controller?.abort(); window.guideVoice?.cancel(); recording = false; history.length = 0; stream?.getTracks().forEach(t => t.stop()); stream = null; video.srcObject = null; window.guideVoice?.stopAudio(); busy = false; form.querySelector('[type=submit]').disabled = false; site = null; previous = null; el('result').hidden = true; el('answer').textContent = ''; controls(false); status.textContent = messages[5]; };
    const post = async (url, data, signal) => { data.set('guide_locale', lang.slice(0,2)); data.set('_token', form.querySelector('[name=_token]').value); const response = await fetch(url,{method:'POST',body:data,headers:{Accept:'application/json'},signal}); if (!response.ok) throw new Error('request'); return response.json(); };
    const scan = async (manual = false) => {
        if (!active || busy || recording || !video.videoWidth || (!manual && Date.now()-lastScan < 15000) || scans >= 12) { if (manual) status.textContent = scans >= 12 ? messages[6] : messages[1]; return; }
        if (!manual && automatic >= 6) return;
        const canvas = document.createElement('canvas'); canvas.width = 32; canvas.height = 24;
        const ctx = canvas.getContext('2d'); ctx.drawImage(video,0,0,32,24); const pixels = ctx.getImageData(0,0,32,24).data;
        if (!manual && previous) { let delta = 0; for(let i=0;i<pixels.length;i+=4) delta += Math.abs(pixels[i]-previous[i])+Math.abs(pixels[i+1]-previous[i+1])+Math.abs(pixels[i+2]-previous[i+2]); if(delta/(32*24*3)<22) return; }
        previous = pixels; busy = true; lastScan = Date.now(); scans++; if(!manual) automatic++; const token = generation; controller = new AbortController(); status.textContent = messages[1];
        try {
            const scale = Math.min(1,1024/Math.max(video.videoWidth,video.videoHeight)); canvas.width = Math.round(video.videoWidth*scale); canvas.height = Math.round(video.videoHeight*scale); canvas.getContext('2d').drawImage(video,0,0,canvas.width,canvas.height);
            const blob = await new Promise(resolve => canvas.toBlob(resolve,'image/jpeg',.8)); if (!blob || token !== generation) return;
            const data = new FormData(); data.append('photo',blob,'live.jpg'); const result = await post(root.dataset.recognize,data,controller.signal); if(token !== generation) return;
            if (site?.name !== result.site?.name) history.length = 0;
            site = result.site; el('result').hidden = !site; el('answer').textContent = '';
            if (!site) { window.guideVoice?.stopAudio(); status.textContent = messages[2]; return; }
            el('name').textContent = site.name; el('description').textContent = site.description; el('details').hidden = !site.url; if(site.url) el('details').href = site.url; else el('details').removeAttribute('href'); status.textContent = site.name;
            if (voicePending) { voicePending = false; spoken.add(site.name); } else if (manual || !spoken.has(site.name)) { spoken.add(site.name); say(site.speech_token); }
            if (automatic >= 6) status.textContent += ' — ' + messages[6];
        } catch { if(token === generation) { status.textContent = messages[3]; previous = null; } } finally { if(token === generation) { busy = false; if (site && !spoken.has(site.name)) spoken.add(site.name); if (site && !recording && pendingMic) { pendingMic = false; el('mic').click(); } } }
    };
    const start = async () => { stop(); el('preview').hidden = true; const token = generation; active = true; controls(true); try { const next = await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:facing}},audio:false}); if(token !== generation) {next.getTracks().forEach(t=>t.stop());return;} stream = next; video.srcObject = stream; await video.play(); if(token !== generation) return; status.textContent = messages[4]; timer = setInterval(()=>scan(),2000); scan(); } catch { if(token === generation) {stop();status.textContent = messages[0];} } };
    el('start').addEventListener('click',()=>{ scans=automatic=lastScan=0; spoken.clear(); start(); });
    el('stop').addEventListener('click',stop); el('flip').addEventListener('click',()=>{facing=facing==='environment'?'user':'environment';start();}); el('scan').addEventListener('click',()=>{if(scans>=12){status.textContent=messages[6];return;} if(recording) window.guideVoice?.cancel(); scan(true);});
    el('listen')?.addEventListener('click',()=>{if(site){muted=false;el('mute').setAttribute('aria-pressed','false');say(site.speech_token);}});
    el('mute').addEventListener('click',()=>{muted=!muted;el('mute').setAttribute('aria-pressed',String(muted));if(muted)window.guideVoice?.stopAudio();});
    form.addEventListener('submit',async event=>{event.preventDefault();if(busy||recording){status.textContent=site ? messages[1] : messages[2];return;}busy=true;form.querySelector('[type=submit]').disabled=true;const token=generation;controller=new AbortController();window.guideVoice?.stopAudio();const data=new FormData();if(site?.slug) data.append('slug',site.slug); if(site?.name) data.append('landmark',site.name);data.append('question',el('input').value);history.forEach((turn,i)=>{data.append('history['+i+'][question]',turn.question);data.append('history['+i+'][answer]',turn.answer);});el('answer').textContent='…';try{const result=await post(root.dataset.ask,data,controller.signal);if(token===generation){el('answer').textContent=result.answer;history.push({question:el('input').value,answer:result.answer});if(history.length>4)history.shift();el('input').value='';say(result.speech_token);}}catch{if(token===generation)el('answer').textContent=messages[3];}finally{if(token===generation){busy=false;form.querySelector('[type=submit]').disabled=false;}}});
    window.guideVoice?.bindMic(el('mic'), status, question => { el('input').value = question; form.requestSubmit(); }, value => { recording = value; form.querySelector('[type=submit]').disabled = value || busy; }, () => !busy);
    el('photo').addEventListener('change', async () => {
        const file = el('photo').files[0]; el('photo').value = '';
        if (!file || busy || recording) return;
        if (file.size > 5*1024*1024) { status.textContent = messages[3]; return; }
        stop(); busy = true; const token = generation; controller = new AbortController();
        status.textContent = messages[1];
        const preview = el('preview'); const url = URL.createObjectURL(file);
        preview.onload = preview.onerror = () => URL.revokeObjectURL(url); preview.src = url; preview.hidden = false;
        try {
            const data = new FormData(); data.append('photo', file);
            const result = await post(root.dataset.recognize, data, controller.signal);
            if (token !== generation) return;
            site = result.site; el('result').hidden = !site;
            if (!site) { status.textContent = messages[2]; return; }
            el('name').textContent = site.name; el('description').textContent = site.description;
            el('details').hidden = !site.url; if (site.url) el('details').href = site.url; else el('details').removeAttribute('href');
            status.textContent = site.name; say(site.speech_token);
        } catch { if (token === generation) status.textContent = messages[3]; }
        finally { if (token === generation) busy = false; }
    });
    controls(false);
    document.getElementById('landmark-camera')?.addEventListener('click',stop);
    el('start').addEventListener('click',()=>document.getElementById('landmark-video')?.srcObject?.getTracks().forEach(t=>t.stop()));
    window.addEventListener('pagehide',stop);document.addEventListener('visibilitychange',()=>{if(document.hidden&&active)stop();});
})();
