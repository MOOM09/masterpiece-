(() => {
    'use strict';
    const root = document.getElementById('vj-chat');
    if (!root) return;
    const $ = id => document.getElementById(id);
    const labels = JSON.parse(root.dataset.labels);
    const statLabels = JSON.parse(root.dataset.statLabels || '{}');
    const statLabel = key => Object.hasOwn(statLabels, key) ? statLabels[key] : key.replaceAll('_', ' ');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const historyUrl = root.dataset.history;
    const form = $('vj-chat-form'), input = $('vj-chat-message'), log = $('vj-chat-log');
    const list = $('vj-history-list'), welcome = $('vj-chat-welcome'), status = $('vj-chat-status');
    let active = null, busy = false, dialogAction = null, statsLoaded = false;
    const threadUrl = id => historyUrl + '/' + encodeURIComponent(id);
    const validId = id => typeof id === 'string' && /^[a-f0-9-]{36}$/i.test(id);
    const report = error => { status.textContent = error?.message || labels.error; };
    const scroll = () => { $('vj-chat-scroll').scrollTop = $('vj-chat-scroll').scrollHeight; };
    const request = async (url, method = 'GET', body) => {
        const response = await fetch(url, {method, credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf},body:body === undefined ? undefined : JSON.stringify(body)});
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(data.message || labels.error);
        return data;
    };
    const setBusy = value => {
        busy = value;
        root.querySelectorAll('#vj-chat-send,#vj-chat-new,#vj-history-list button,[data-question]').forEach(el => { el.disabled = value; });
        input.readOnly = value;
    };
    const closeHistory = () => {
        root.classList.remove('show-history');
        $('vj-history-toggle').setAttribute('aria-expanded','false');
    };
    $('vj-history-toggle').addEventListener('click', () => {
        const open = root.classList.toggle('show-history');
        $('vj-history-toggle').setAttribute('aria-expanded',String(open));
    });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeHistory(); });
    const add = (parent, tag, value, className) => {
        const el = document.createElement(tag);
        if (value !== undefined) el.textContent = value;
        if (className) el.className = className;
        parent.append(el);
        return el;
    };
    // Render a small Markdown subset using text nodes only; never interpret model HTML.
    const richText = (parent, value) => {
        const lines = String(value || '').split(/\r?\n/);
        let listEl = null;
        const inline = (el, text) => {
            const parts = text.split(/(\*\*[^*]+\*\*)/g);
            parts.forEach(part => {
                if (part.startsWith('**') && part.endsWith('**') && part.length > 4) add(el,'strong',part.slice(2,-2));
                else el.append(document.createTextNode(part));
            });
        };
        lines.forEach(line => {
            const match = line.match(/^\s*(?:([-*])\s+|(\d+)\.\s+)(.+)$/);
            if (match) {
                const type = match[2] ? 'ol' : 'ul';
                if (!listEl || listEl.tagName.toLowerCase() !== type) listEl = add(parent,type);
                inline(add(listEl,'li'),match[3]);
            } else {
                listEl = null;
                if (line.trim()) inline(add(parent,'p'),line.replace(/^#{1,4}\s+/, ''));
            }
        });
    };
    const addTurn = (role, text, result = null) => {
        welcome.hidden = true;
        const article = add(log,'article',undefined,'vj-chat-turn ' + (role === 'user' ? 'vj-user' : 'vj-assistant'));
        article.dir = 'auto';
        add(article,'strong',role === 'user' ? labels.you : labels.assistant);
        if (role === 'user') add(article,'p',text);
        else richText(article,text);
        if (result && Array.isArray(result.costs) && result.costs.length) {
            const costs = add(article,'div',undefined,'vj-chat-costs');
            result.costs.forEach(cost => add(costs,'p',String(cost.label) + ': ' + cost.amount_jod + ' JOD'));
            add(costs,'strong',labels.total + ': ' + result.estimated_total_jod + ' JOD');
            if (result.remaining_jod !== null && result.remaining_jod !== undefined) add(costs,'p',labels.remaining + ': ' + result.remaining_jod + ' JOD');
        }
        if (result?.map_url) {
            try {
                const url = new URL(result.map_url);
                if (url.protocol === 'https:' && url.hostname === 'www.google.com' && url.pathname.startsWith('/maps/dir/') && !url.username && !url.password) {
                    const link = add(article,'a',labels.map);
                    link.href = url.href; link.target = '_blank'; link.rel = 'noopener noreferrer';
                }
            } catch {}
        }
        return article;
    };
    const reset = () => { active = null; log.replaceChildren(); welcome.hidden = false; input.value = ''; status.textContent = ''; };
    const renderThread = thread => {
        active = thread.id;
        log.replaceChildren();
        welcome.hidden = !!thread.turns?.length;
        (thread.turns || []).forEach(turn => { addTurn('user',turn.user); addTurn('assistant',turn.result?.reply,turn.result); });
        list.querySelectorAll('.vj-thread').forEach(row => {
            row.classList.toggle('is-active', row.dataset.id === active);
            row.querySelector('.vj-thread-open').setAttribute('aria-current', String(row.dataset.id === active));
        });
        scroll();
    };
    const dialog = $('vj-chat-dialog');
    const openDialog = (thread, action) => {
        dialogAction = {id:thread.id, action};
        dialog.dataset.action = action;
        $('vj-dialog-title').textContent = labels[action];
        $('vj-dialog-copy').textContent = action === 'delete' ? labels.deleteConfirm : '';
        $('vj-dialog-label').hidden = $('vj-dialog-input').hidden = action === 'delete';
        $('vj-dialog-input').value = action === 'rename' ? thread.title : '';
        $('vj-dialog-input').required = action === 'rename';
        $('vj-dialog-submit').textContent = action === 'delete' ? labels.delete : labels.save;
        dialog.showModal();
        if(action === 'rename') $('vj-dialog-input').select();
    };
    $('vj-dialog-cancel').addEventListener('click', () => dialog.close());
    $('vj-dialog-form').addEventListener('submit', async event => {
        event.preventDefault();
        if (!dialogAction || busy) return;
        const {id,action} = dialogAction;
        const title = $('vj-dialog-input').value.trim();
        if(action === 'rename' && !title) return;
        dialog.close();
        setBusy(true);
        try {
            await request(threadUrl(id),action === 'rename' ? 'PATCH' : 'DELETE',action === 'rename' ? {title} : undefined);
            if(action === 'delete' && active === id) reset();
            await refresh();
        } catch(error) { report(error); }
        finally { setBusy(false); }
    });
    const refresh = async () => {
        const data = await request(historyUrl);
        list.replaceChildren();
        const threads = (data.conversations || []).filter(thread => validId(thread.id));
        for(const thread of threads) {
            const row = add(list,'div',undefined,'vj-thread');
            row.dataset.id = thread.id; row.classList.toggle('is-active',thread.id === active);
            const open = add(row,'button',thread.title,'vj-thread-open');
            open.setAttribute('aria-current',String(thread.id === active));
            open.type = 'button'; open.dir = 'auto'; open.title = thread.title; open.disabled = busy;
            open.addEventListener('click',async () => {
                if(busy) return;
                setBusy(true); status.textContent = '';
                try { renderThread(await request(threadUrl(thread.id))); input.value=''; closeHistory(); }
                catch(error){report(error);}
                finally{setBusy(false);}
            });
            const actions = add(row,'div',undefined,'vj-thread-actions');
            for(const action of ['rename','delete']) {
                const btn = add(actions,'button',action === 'rename' ? '✎' : '×');
                btn.type='button'; btn.title=labels[action];btn.setAttribute('aria-label',labels[action] + ': ' + thread.title);btn.disabled=busy;
                btn.addEventListener('click',()=>{if(!busy)openDialog(thread,action);});
            }
        }
        return threads;
    };
    $('vj-chat-new').addEventListener('click',()=>{if(busy)return;reset();list.querySelectorAll('.vj-thread').forEach(row=>{row.classList.remove('is-active');row.querySelector('.vj-thread-open').setAttribute('aria-current','false');});closeHistory();input.focus();});
    form.addEventListener('submit',async event=>{
        event.preventDefault();
        const data = Object.fromEntries(new FormData(form));
        const message = String(data.message || '').trim();
        if(!message || busy) return;
        data.message = message;
        setBusy(true); status.textContent=labels.working;
        let pending;
        try {
            if(!active) {
                const thread = await request(historyUrl,'POST');
                if(!validId(thread.id)) throw new Error(labels.error);
                active=thread.id;
            }
            data.conversation_id=active;
            pending=addTurn('user',message); scroll();
            const result=await request(root.dataset.send,'POST',data);
            addTurn('assistant',result.reply,result); input.value=''; status.textContent=''; scroll();
            try { await refresh(); } catch(error) { report(error); }
        } catch(error) {
            pending?.remove(); welcome.hidden=log.children.length>0;
            try { await refresh(); } catch {}
            report(error);
        } finally {setBusy(false);input.focus();}
    });
    input.addEventListener('keydown',event=>{if(event.key==='Enter'&&!event.shiftKey&&!event.isComposing){event.preventDefault();form.requestSubmit();}});
    root.querySelectorAll('[data-question]').forEach(btn=>btn.addEventListener('click',()=>{if(!busy){input.value=btn.dataset.question;form.requestSubmit();}}));
    if(root.dataset.statistics) {
        const details=$('vj-chat-statistics'), out=$('vj-statistics-output');
        const loadStats=async()=>{
            $('vj-refresh-statistics').disabled=true;
            try {
                const data=await request(root.dataset.statistics);
                out.replaceChildren();
                const render=(parent,value,prefix='')=>{
                    if(value && typeof value==='object'){
                        Object.entries(value).forEach(([key,val])=>render(parent,val,prefix ? prefix+' · '+statLabel(key) : statLabel(key)));
                    } else add(parent,'p',prefix+': '+String(value??'—'));
                };
                for(const [key,value] of Object.entries(data)){
                    if(!value || typeof value!=='object')continue;
                    const section=add(out,'section');add(section,'strong',statLabel(key));render(section,value);
                }
                statsLoaded=true;
            } catch(error){out.textContent=error.message;}
            finally{$('vj-refresh-statistics').disabled=false;}
        };
        details.addEventListener('toggle',()=>{if(details.open&&!statsLoaded)loadStats();});
        $('vj-refresh-statistics').addEventListener('click',loadStats);
    }
    (async()=>{setBusy(true);try{const threads=await refresh();if(threads.length)renderThread(await request(threadUrl(threads[0].id)));}catch(error){report(error);}finally{setBusy(false);}})();
})();
