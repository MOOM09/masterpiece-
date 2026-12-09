'use strict';
window.addEventListener('DOMContentLoaded', async () => {
  const $ = id => document.getElementById(id);
  const el = (tag, text, cls) => { const n = document.createElement(tag); if (text !== undefined) n.textContent = text; if (cls) n.className = cls; return n; };
  const label = key => key.replaceAll('_',' ').replaceAll('.',' / ').replace(/\b\w/g,c=>c.toUpperCase());
  const get = (obj,key) => key.split('.').reduce((v,k)=>v?.[k],obj);
  const display = v => v === null || v === undefined || v === '' ? '—' : typeof v === 'boolean' ? (v?'Yes':'No') : Array.isArray(v) ? v.map(display).join(', ') : typeof v === 'object' ? (v.en ?? v.ar ?? v.fr ?? JSON.stringify(v)) : String(v);
  const button = (text,fn,cls='secondary') => { const b=el('button',text,cls); b.type='button'; b.addEventListener('click',fn); return b; };
  const msg = (text,error=false,target=$('notice')) => { if(!target)return; target.textContent=text||'';target.className=text?'notice'+(error?' error':''):''; };
  const errorText = e => { const d=e.response?.data; return d?.errors ? Object.values(d.errors).flat().join('\n') : (d?.message || e.message || 'Request failed'); };
  const menu=$('menu-toggle'); menu?.addEventListener('click',()=>{const open=$('sidebar').classList.toggle('open');menu.setAttribute('aria-expanded',String(open));});
  if (!window.axios) {msg('Axios is not loaded. Check resources/js/bootstrap.js and run npm.cmd run build.',true);return;}
  const api=window.axios.create({baseURL:document.body.dataset.api,withCredentials:true,withXSRFToken:true,headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}});
  const section=document.body.dataset.section;
  function renderTable(target, columns, rows, actions) {
    target.replaceChildren(); const table=el('table'), head=el('thead'), h=el('tr');
    columns.forEach(k=>h.append(el('th',label(k))));if(actions)h.append(el('th','Actions'));head.append(h);table.append(head);
    const body=el('tbody'); if(!rows.length){const r=el('tr'),c=el('td','No records found.');c.colSpan=columns.length+(actions?1:0);r.append(c);body.append(r);}
    rows.forEach(row=>{const tr=el('tr');columns.forEach(key=>{const v=get(row,key),td=el('td');if(key.endsWith('status')||key.startsWith('is_')){const value=display(v);const good=['approved','paid','confirmed','completed','Yes'].includes(value), bad=['rejected','failed','cancelled','No'].includes(value), wait=value==='pending';td.append(el('span',value,'pill'+(good?' good':bad?' bad':wait?' wait':'')));}else td.textContent=display(v);tr.append(td);});if(actions){const td=el('td');td.append(actions(row));tr.append(td);}body.append(tr);});table.append(body);target.append(table);
  }
  if(section==='dashboard'){
    try{const {data}=await api.get('/dashboard');const root=$('dashboard-content');root.replaceChildren();const metrics=el('div',undefined,'metrics');Object.entries(data.statistics||{}).forEach(([k,v])=>{if(k==='revenue')return;const card=el('article',undefined,'metric');card.append(el('span',label(k)),el('strong',display(v)));metrics.append(card);});const revenue=el('article',undefined,'metric');revenue.append(el('span','Net recorded revenue'));const amounts=data.statistics?.revenue||[];revenue.append(el('strong',amounts.length?amounts.map(x=>`${x.currency} ${Number(x.total).toFixed(3)}`).join(' / '):'—'));metrics.append(revenue);root.append(metrics);
      [['Recent bookings',data.recent_bookings,['id','user.email','booking_type','status','total_amount','currency']],['Recent users',data.recent_users,['id','first_name','last_name','email','role']],['Recent owner requests',data.recent_owners,['id','business_name','user.email','approval_status']]].forEach(([title,rows,cols])=>{const panel=el('section',undefined,'panel'),wrap=el('div',undefined,'table-wrap');panel.append(el('h2',title),wrap);renderTable(wrap,cols,rows||[]);root.append(panel);});
    }catch(e){$('dashboard-content').replaceChildren();msg(errorText(e),true);}return;
  }
  let config;try{const res=await fetch(document.body.dataset.config);if(!res.ok)throw Error('Cannot load admin configuration');config=(await res.json())[section];if(!config)throw Error('Unknown section');}catch(e){msg(errorText(e),true);return;}
  let page=1,last=1,requestId=0;const filters={};const dialog=$('record-dialog'),dialogBody=$('dialog-body');
  $('close-dialog').addEventListener('click',()=>dialog.close());
  dialog.addEventListener('cancel',e=>{if(dialog.querySelector('form[data-saving="true"]'))e.preventDefault();});
  function select(options,value,placeholder){const n=el('select');if(placeholder!==undefined){const o=el('option',placeholder);o.value='';n.append(o);}options.forEach(([v,t])=>{const o=el('option',t);o.value=String(v);n.append(o);});if(value!==undefined&&value!==null)n.value=String(value);return n;}
  Object.entries(config.filters).forEach(([key,opts])=>{const l=el('label'),s=select(opts.map(v=>[v,v==='1'?'Yes':v==='0'?'No':label(v)]),'','All');l.append(el('span',label(key)),s);$('filter-fields').append(l);filters[key]=s;});
  const tableWrap=$('table-body').closest('.table-wrap');
  async function load(p=1){const current=++requestId;try{const params={page:p,per_page:10,search:$('search').value};Object.entries(filters).forEach(([k,n])=>{if(n.value!=='')params[k]=n.value;});const {data}=await api.get('/'+section,{params});if(current!==requestId)return;page=data.current_page;last=data.last_page;renderTable(tableWrap,config.columns,data.data||[],rowActions);$('page-info').textContent=`Page ${page} of ${last} · ${data.total} records`;$('previous').disabled=page<=1;$('next').disabled=page>=last;}catch(e){if(current===requestId)msg(errorText(e),true);}}
  function rowActions(row){const wrap=el('div',undefined,'actions');wrap.append(button('View',()=>viewRecord(row.id)));if(config.fields){wrap.append(button('Edit',()=>openForm(row.id)),button('Delete',()=>remove(row),'danger'));}if(config.action==='approval')wrap.append(button('Approval',()=>changeApproval(row)));if(config.action==='status'&&!(section==='users'&&row.role==='admin'))wrap.append(button(row.is_active?'Disable':'Enable',()=>changeStatus(row)));if(config.action==='booking'&&row.booking_source!=='external'&&['pending','confirmed'].includes(row.status))wrap.append(button('Status',()=>changeBooking(row)));return wrap;}
  function showDialog(title){$('dialog-title').textContent=title;dialogBody.replaceChildren();if(!dialog.open)dialog.showModal();}
  async function viewRecord(id){showDialog('Record #'+id);dialogBody.append(el('p','Loading…'));try{const {data}=await api.get('/'+section+'/'+id);const dl=el('dl',undefined,'detail-grid');Object.entries(data.data).forEach(([k,v])=>{dl.append(el('dt',label(k)),el('dd',typeof v==='object'&&v!==null?JSON.stringify(v,null,2):display(v)));});dialogBody.replaceChildren(dl);}catch(e){dialogBody.replaceChildren(el('p',errorText(e),'notice error'));}}
  async function remove(row){if(!window.confirm(`Delete record #${row.id}? This cannot be undone.`))return;try{await api.delete('/'+section+'/'+row.id);msg('Record deleted.');await load(page);}catch(e){msg(errorText(e),true);}}
  async function relationOptions(endpoint){let p=1,lastPage=1,rows=[];do{const {data}=await api.get('/'+endpoint,{params:{page:p,per_page:100}});rows.push(...data.data);lastPage=data.last_page;p++;}while(p<=lastPage);return rows.map(r=>[r.id,display(r.name||r.business_name||r.user?.email||[r.first_name,r.last_name].filter(Boolean).join(' ')||'#'+r.id)]);}
  function imageEditor(wrap, initial) {
    const maxCount=20, maxFile=2*1024*1024, maxBatch=6*1024*1024;
    const pending=[];
    wrap.classList.add('full');
    const drop=el('div',undefined,'image-drop');
    const picker=el('input');picker.type='file';picker.id='field-image-files';picker.accept='image/jpeg,image/png,image/webp';picker.multiple=true;picker.hidden=true;
    const choose=button('Upload Images',()=>picker.click(),'primary');
    drop.append(choose,picker,el('p','or drag and drop images here','image-drop-label'),el('small','JPG, PNG, WebP · 2 MB per image · 6 MB per upload · 20 images per record'));
    const message=el('p',undefined,'image-feedback');message.setAttribute('role','status');message.setAttribute('aria-live','polite');
    const paths=el('textarea');paths.id='field-images';paths.placeholder='/images/example.jpg or https://example.com/photo.jpg';paths.value=Array.isArray(initial)?initial.filter(v=>typeof v==='string').join('\n'):'';
    const details=el('details',undefined,'image-paths');const summary=el('summary','Image links / paths (optional)');const pathsLabel=el('label','One link or path per line');pathsLabel.htmlFor=paths.id;details.append(summary,pathsLabel,paths);
    const previews=el('div',undefined,'image-previews');
    const values=()=>paths.value.split(/\r?\n/).map(x=>x.trim()).filter(Boolean);
    function status(text,error=false){message.textContent=text;message.classList.toggle('image-feedback-error',error);}
    function previewUrl(path){
      if(/^https?:\/\//i.test(path)){try{const u=new URL(path);return ['http:','https:'].includes(u.protocol)?u.href:null;}catch{return null;}}
      const p=path.replace(/^\/+/,'').replace(/^public\//,'');
      return !p.includes('..')&&/^(images|storage|visit-jordan)\/[A-Za-z0-9_ ./%-]+$/.test(p)?'/'+p:null;
    }
    function render(){
      previews.replaceChildren();
      const existing=values();
      function tile(source,title,remove,cover){
        const card=el('div',undefined,'image-preview');
        if(source){const image=el('img');image.src=source;image.alt=title;image.loading='lazy';image.addEventListener('error',()=>{image.replaceWith(el('div','Preview unavailable','image-unavailable'));},{once:true});card.append(image);}
        else card.append(el('div','Preview unavailable','image-unavailable'));
        const meta=el('div',undefined,'image-preview-meta');
        if(cover)meta.append(el('small','Cover image','image-cover'));
        const name=el('span',title);name.title=title;meta.append(name,button('Remove',remove,'danger'));card.append(meta);previews.append(card);
      }
      existing.forEach((path,index)=>tile(previewUrl(path),path,()=>{const next=values();next.splice(index,1);paths.value=next.join('\n');render();},index===0));
      pending.forEach((item,index)=>tile(item.url,item.file.name,()=>{URL.revokeObjectURL(item.url);pending.splice(index,1);render();},!existing.length&&index===0));
      if(!existing.length&&!pending.length)previews.append(el('p','No images selected.','image-empty'));
    }
    function add(files){
      if(wrap.closest('form')?.dataset.saving==='true')return;
      const incoming=Array.from(files);
      if(!incoming.length)return;
      if(incoming.some(f=>!/\.(jpe?g|png|webp)$/i.test(f.name)||(f.type&&!['image/jpeg','image/png','image/webp'].includes(f.type))||f.size===0||f.size>maxFile)){
        status('Choose JPG, PNG or WebP files up to 2 MB each.',true);return;
      }
      if(values().length+pending.length+incoming.length>maxCount){status('A record can contain at most 20 images.',true);return;}
      const total=[...pending.map(x=>x.file),...incoming].reduce((sum,f)=>sum+f.size,0);
      if(total>maxBatch){status('Choose up to 6 MB of new images per save.',true);return;}
      incoming.forEach(file=>pending.push({file,url:URL.createObjectURL(file)}));
      status(pending.length+' new image(s) ready. Save changes to upload.');render();
    }
    picker.addEventListener('change',()=>{add(picker.files);picker.value='';});
    drop.addEventListener('dragover',e=>{e.preventDefault();drop.classList.add('drag-over');});
    drop.addEventListener('dragleave',()=>drop.classList.remove('drag-over'));
    drop.addEventListener('drop',e=>{e.preventDefault();drop.classList.remove('drag-over');add(e.dataTransfer.files);});
    paths.addEventListener('input',render);
    dialog.addEventListener('close',()=>pending.forEach(x=>URL.revokeObjectURL(x.url)),{once:true});
    wrap.append(drop,message,previews,details);render();
    return {read:()=>values(),files:()=>pending.map(x=>x.file),validate:()=>{
      if(values().length+pending.length>maxCount)throw Error('A record can contain at most 20 images.');
    }};
  }
  async function openForm(id){showDialog(id?'Edit record #'+id:'Add '+config.label);dialogBody.append(el('p','Loading form…'));try{const row=id?(await api.get('/'+section+'/'+id)).data.data:{};const form=el('form',undefined,'record-form');const readers={};let imageControl=null;const alert=el('div',undefined,'full');form.append(alert);for(const field of config.fields){const key=field.key, type=field.type;const wrap=el('div',undefined,'form-field');const v=row[key]??field.default??null;const title=el('span',label(key)+(field.required?' *':''));wrap.append(title);let control;
    if(type==='translation'||type==='translation-long'){wrap.classList.add('full');const grid=el('div',undefined,'translation-grid'),values={};for(const lang of ['en','ar','fr']){const l=el('label',lang.toUpperCase()),n=el(type==='translation-long'?'textarea':'input');n.value=v?.[lang]??'';n.required=field.required&&lang==='en';n.dir=lang==='ar'?'rtl':'ltr';l.append(n);grid.append(l);values[lang]=n;}wrap.append(grid);readers[key]=()=>{const out={};Object.entries(values).forEach(([lang,n])=>{if(n.value.trim()!=='')out[lang]=n.value.trim();});return Object.keys(out).length?out:null;};}
    else if(type==='relation'||type==='relations'){const multi=type==='relations';let selected=v;if(multi){const rel=key==='category_ids'?'categories':'places';selected=(row[rel]||[]).map(x=>String(x.id));}control=select(await relationOptions(field.endpoint),multi?null:v,multi?undefined:'Select…');control.multiple=multi;control.required=field.required;if(multi)Array.from(control.options).forEach(o=>o.selected=selected.includes(o.value));readers[key]=()=>multi?Array.from(control.selectedOptions,o=>Number(o.value)):(control.value?Number(control.value):null);}
    else if(type==='boolean'){control=select([['1','Yes'],['0','No']],v===true||v===1?'1':'0');readers[key]=()=>control.value==='1';}
    else if(type==='select'){control=select(field.options.map(x=>[x,label(x)]),v,'Select…');control.required=field.required;readers[key]=()=>control.value||null;}
    else if(key==='images'&&type==='list'){imageControl=imageEditor(wrap,v);readers[key]=imageControl.read;}
    else if(type==='list'){control=el('textarea');control.placeholder='One value per line';control.value=Array.isArray(v)?v.join('\n'):'';control.required=field.required;wrap.classList.add('full');readers[key]=()=>control.value.split(/\r?\n/).map(x=>x.trim()).filter(Boolean);}
    else{control=el('input');control.type=type;control.required=field.required;control.value=v===null?'':type==='date'?String(v).slice(0,10):type==='time'?String(v).slice(0,5):v;if(field.step)control.step=field.step;if(field.min!==undefined)control.min=field.min;if(field.max!==undefined)control.max=field.max;readers[key]=()=>control.value===''?null:type==='number'?Number(control.value):control.value.trim();}
    if(control){control.id='field-'+key;const l=el('label',title.textContent);l.htmlFor=control.id;wrap.replaceChildren(l,control);}form.append(wrap);
  }const footer=el('div',undefined,'form-footer full'),save=el('button','Save changes','primary');save.type='submit';footer.append(button('Cancel',()=>dialog.close()),save);form.append(footer);form.addEventListener('submit',async e=>{e.preventDefault();if(form.dataset.saving==='true')return;form.dataset.saving='true';save.disabled=true;const close=$('close-dialog');close.disabled=true;const cancel=footer.querySelector('button[type="button"]');cancel.disabled=true;msg('',false,alert);try{imageControl?.validate();const payload=Object.fromEntries(Object.entries(readers).map(([k,read])=>[k,read()]));const files=imageControl?.files()||[];if(files.length){const body=new FormData();body.append('record',JSON.stringify(payload));files.forEach(file=>body.append('image_files[]',file));if(id)body.append('_method','PUT');await api.post('/'+section+(id?'/'+id:''),body);}else if(id)await api.put('/'+section+'/'+id,payload);else await api.post('/'+section,payload);dialog.close();msg('Record saved successfully.');await load(id?page:1);}catch(e){msg(errorText(e),true,alert);alert.scrollIntoView({block:'nearest'});}finally{delete form.dataset.saving;save.disabled=false;close.disabled=false;cancel.disabled=false;}});dialogBody.replaceChildren(form);
  }catch(e){dialogBody.replaceChildren(el('p',errorText(e),'notice error'));}}
  function actionForm(title,options,current,submit,rejection=false){showDialog(title);const form=el('form',undefined,'record-form'),notice=el('div',undefined,'full'),field=el('label',undefined,'form-field full'),s=select(options.map(v=>[v,label(v)]),current,'Select…');s.required=true;field.append(el('span','New status'),s);form.append(notice,field);let reason;if(rejection){const l=el('label',undefined,'form-field full');reason=el('textarea');l.append(el('span','Rejection reason'),reason);form.append(l);const update=()=>{l.hidden=s.value!=='rejected';reason.required=s.value==='rejected';};s.addEventListener('change',update);update();}const foot=el('div',undefined,'form-footer full'),save=el('button','Save','primary');save.type='submit';foot.append(button('Cancel',()=>dialog.close()),save);form.append(foot);form.addEventListener('submit',async e=>{e.preventDefault();save.disabled=true;try{await submit(s.value,reason?.value);dialog.close();msg('Status updated.');await load(page);}catch(e){msg(errorText(e),true,notice);}finally{save.disabled=false;}});dialogBody.append(form);}
  function changeApproval(row){actionForm('Approval #'+row.id,['pending','approved','rejected'],row.approval_status,(status,reason)=>api.patch('/'+section+'/'+row.id+'/approval',{approval_status:status,...(section==='owners'?{rejection_reason:status==='rejected'?reason:null}:{})}),section==='owners');}
  async function changeStatus(row){if(!window.confirm(`${row.is_active?'Disable':'Enable'} record #${row.id}?`))return;try{await api.patch('/'+section+'/'+row.id+'/status',{is_active:!row.is_active});msg('Status updated.');await load(page);}catch(e){msg(errorText(e),true);}}
  function changeBooking(row){actionForm('Booking #'+row.id,row.status==='pending'?['cancelled','failed']:['completed','cancelled'],'',status=>api.patch('/bookings/'+row.id+'/status',{status}));}
  $('filters').addEventListener('submit',e=>{e.preventDefault();load(1);});$('reset').addEventListener('click',()=>{$('search').value='';Object.values(filters).forEach(n=>n.value='');load(1);});$('previous').addEventListener('click',()=>load(page-1));$('next').addEventListener('click',()=>load(page+1));if(config.fields){$('add-record').hidden=false;$('add-record').addEventListener('click',()=>openForm());}load();
});
