'use strict';
const $ = s => document.querySelector(s);
const paths = {
  logout:'M10 4H4v16h6 M9 12h12m-5-5 5 5-5 5',
  refresh:'M20 11a8 8 0 1 0-2 6 M20 4v7h-7',
  download:'M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5',
  inbox:'M3 13l3-9h12l3 9v7H3zM3 13h5l2 3h4l2-3h5',
  calendar:'M4 5h16v16H4z M8 3v4m8-4v4M4 10h16M8 14h1m3 0h1m3 0h.1M8 17h1m3 0h1',
  sun:'M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 1 1 9 0M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5',
  search:'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0m-2 5 6 6',
  layers:'M2 7l10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5',
  link:'M10 13a4 4 0 0 0 6 0l4-4a4 4 0 0 0-6-6l-2 2m2 6a4 4 0 0 0-6 0l-4 4a4 4 0 0 0 6 6l2-2',
  down:'M6 9l6 6 6-6',arrow:'M12 4v16m-6-6 6 6 6-6',next:'M9 6l6 6-6 6',prev:'M15 6l-6 6 6 6',
  close:'M6 6l12 12M6 18 18 6',copy:'M9 9h12v12H9zM15 5V3H3v12h2',
  mail:'M3 5h18v14H3zM3 6l9 7 9-7'
};
function icon(name){
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'+paths[name]+'"/></svg>';
}
document.querySelectorAll('[data-icon]').forEach(el=>el.innerHTML=icon(el.dataset.icon));
const token=$('meta[name=csrf]').content;
const dialog=$('dialog'),rows=$('#rows'),download=$('#export');
let idleTimeout;
let current=1,order='desc',choices={},timer,controller,notice,hasSummary=false,exporting=false;
const num=value=>value.toLocaleString('en-IN');
const esc=value=>String(value??'').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;');
const initials=name=>name.trim().split(/\s+/).slice(0,2).map(word=>Array.from(word)[0]).join('').toUpperCase();
const dateText=stamp=>new Date(stamp.replace(' ','T')+'+05:30').toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric',timeZone:'Asia/Kolkata'});
const timeText=stamp=>new Date(stamp.replace(' ','T')+'+05:30').toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit',timeZone:'Asia/Kolkata'});
function notify(message){
  clearTimeout(notice);
  $('#toast').textContent=message;
  $('#toast').hidden=false;
  notice=setTimeout(()=>$('#toast').hidden=true,3500);
}
function filters(){
  return {q:$('#query').value.trim(),service:$('#service').value,source:$('#source').value,days:$('#days').value};
}
async function request(action,signal,summary=false){
  const params={...filters(),order,size:$('#size').value,page:current,summary:summary?'1':'0',csrf:token,action};
  const res=await fetch('index.php',{method:'POST',body:new URLSearchParams(params),signal,cache:'no-store'});
  if(res.status===401||res.status===403){ location.replace('index.php'); throw new Error('Please sign in.'); }
  if(!res.ok || !res.headers.get('content-type')?.includes(action==='list'?'application/json':'text/csv')) throw new Error('Cannot load enquiries. Please refresh or check your connection.');
  clearTimeout(idleTimeout);
  idleTimeout=setTimeout(()=>$('#logout').click(),1800000);
  return action==='list'?res.json():res.blob();
}
function chart(data,index){
  if(data.length<2)data=[0,...data];
  const max=Math.max(...data,1),step=140/(data.length-1);
  const y=n=>44-n/max*38;
  let d='M2 '+y(data[0]);
  for(let j=1;j<data.length;j++){
    const x=2+j*step,mid=x-step/2;
    d+=' C'+mid+' '+y(data[j-1])+' '+mid+' '+y(data[j])+' '+x+' '+y(data[j]);
  }
  return '<svg aria-hidden="true" viewBox="0 0 148 55"><defs><linearGradient id="grad'+index+'" x2="0" y2="1"><stop stop-color="currentColor" stop-opacity=".24"/><stop offset="1" stop-color="currentColor" stop-opacity="0"/></linearGradient></defs><path d="'+d+' L142 55H2Z" fill="url(#grad'+index+')"/><path d="'+d+'" fill="none" stroke="currentColor" stroke-width="2.1"/><circle cx="142" cy="'+y(data.at(-1))+'" r="3.4" fill="currentColor"/></svg>';
}
function stats({all,daily,hours,choices:labels}){
  choices=labels;
  const data=[daily,daily.slice(-7),hours],counts=[all,data[1].reduce((a,b)=>a+b,0),daily.at(-1)];
  document.querySelectorAll('article').forEach((card,i)=>{
    card.querySelector('strong').textContent=num(counts[i]);
    card.querySelector('.graph').innerHTML=chart(data[i],i);
  });
  const select=$('#service'),selected=select.value;
  select.length=1;
  for(const [value,label] of Object.entries(choices))select.add(new Option(label,value));
  if(selected && !Object.hasOwn(choices,selected))select.add(new Option(selected,selected));
  select.value=selected;
  $('#updated').textContent='Updated '+new Date().toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit',timeZone:'Asia/Kolkata'})+' IST';
  hasSummary=true;
}
const tags={
  'dpdp-compliance-data-privacy-audits':['DPDP Compliance',0],
  'ai-governance-risk-assessment-audits':['AI Governance',1],
  'is-audit-regulatory-compliance':['IS Audit',3],
  'vapt-red-teaming':['VAPT & Red Teaming',2],
  'managed-soc-threat-intelligence':['Managed SOC',4],
  'digital-forensics-incident-response':['Digital Forensics',1],
  'cyber-crisis-drills-tabletop-exercises':['Cyber Crisis Drills',5],
  'fraud-risk-management-investigations':['Fraud Investigation',4],
  'digital-forensics-lab-setup':['Forensics Lab Setup',0]
};
function showDetail(row){
  const fields=[['Organisation',row.organisation],['Service',choices[row.service]||row.service],['Security domain',row.security_domain],['Received',dateText(row.created_at)+' · '+timeText(row.created_at)+' IST'],['Source',row.source_path||row.source]];
  $('.detail').innerHTML='<div class="identity"><span class="avatar tone0">'+esc(initials(row.name))+'</span><div><h3>'+esc(row.name)+'</h3><span>'+esc(row.email)+'</span></div></div><dl>'+
    fields.filter(f=>f[1]).map(([key,val])=>'<dt>'+key+'</dt><dd>'+esc(val)+'</dd>').join('')+'</dl><h4>Message</h4><p>'+esc(row.message)+'</p>';
  $('#reply').href='mailto:'+encodeURIComponent(row.email).replace('%40','@')+'?subject='+encodeURIComponent('Re: Algoritha enquiry #'+row.ref);
  $('#copy span').textContent='Copy email';
  $('#copy').onclick=async()=>{
    try{await navigator.clipboard.writeText(row.email);$('#copy span').textContent='Copied';}
    catch{ $('#copy span').textContent='Select email above'; }
  };
  dialog.showModal();
}
function populate({rows:items,page,total,summary}){
  if(summary)stats(summary);
  current=page;
  const size=Number($('#size').value),last=Math.max(1,Math.ceil(total/size));
  $('.matches').hidden=!Object.values(filters()).some(Boolean);
  $('.matches span').textContent=num(total)+' matching '+(total===1?'enquiry':'enquiries');
  rows.replaceChildren();
  if(!items.length)rows.innerHTML='<div class="empty">'+icon('inbox')+($('.matches').hidden?'No enquiries yet.':'No matching enquiries. Try a different search or filter.')+'</div>';
  for (const row of items){
    const full=Object.hasOwn(choices,row.service)?choices[row.service]:row.service;
    const [short,color]=Object.hasOwn(tags,row.service)?tags[row.service]:[full,3];
    const button=document.createElement('button');
    button.className='grid row';
    button.innerHTML='<span class="person"><span class="avatar tone'+(row.name.codePointAt(0)%6)+'">'+esc(initials(row.name))+'</span><span><b>'+esc(row.name)+'</b><small>'+esc(row.email)+'</small></span></span>'+
      '<span class="org">'+esc(row.organisation||'—')+'</span><span class="service"><span title="'+esc(full)+'" class="tag tone'+color+'">'+esc(short)+'</span></span>'+
      '<span class="source">'+esc(row.source)+'</span><span class="date">'+dateText(row.created_at)+'<small>'+timeText(row.created_at)+'</small></span>'+icon('next');
    button.onclick=()=>showDetail(row);
    rows.append(button);
  }
  $('#count').textContent=total?num((page-1)*size+1)+'–'+num((page-1)*size+items.length)+' of '+num(total):'0 enquiries';
  const nav=$('nav');
  nav.replaceChildren();
  function pageButton(i,label,content){
    const el=document.createElement('button');
    el.innerHTML=content;
    el.setAttribute('aria-label',label);
    if(i===page)el.setAttribute('aria-current','page');
    el.disabled=i<1||i>last;
    el.onclick=()=>{
      if(i===page)return;
      current=i;
      load();
      if($('.panel').getBoundingClientRect().top<0)$('.panel').scrollIntoView({block:'start'});
    };
    nav.append(el);
  }
  pageButton(page-1,'Previous page',icon('prev'));
  const start=Math.max(1,Math.min(page-1,last-2));
  for(let i=start;i<=Math.min(last,start+2);i++)pageButton(i,'Page '+i,String(i));
  pageButton(page+1,'Next page',icon('next'));
  download.disabled=!total||exporting;
  download.title='Download all '+num(total)+' matching enquiries';
  $('#sort').classList.toggle('asc',order==='asc');
  $('#sort').title=order==='asc'?'Show newest first':'Show oldest first';
}
async function load(refresh=false){
  clearTimeout(timer);
  controller?.abort();
  controller=new AbortController();
  const signal=controller.signal;
  download.disabled=true;
  $('#records').setAttribute('aria-busy','true');
  $('#refresh').classList.add('busy');
  try {
    const data=await request('list',signal,refresh||!hasSummary);
    if(!signal.aborted)populate(data);
  }catch(error){
    if(signal.aborted)return;
    rows.innerHTML='<div class="empty">Could not load enquiries. Use Refresh to try again.</div>';
    $('#count').textContent='Unavailable';
    $('#updated').textContent='Refresh failed';
    $('nav').replaceChildren();
    $('.matches').hidden=true;
    hasSummary=false;
  }finally{
    if(!signal.aborted){
      $('#records').removeAttribute('aria-busy');
      $('#refresh').classList.remove('busy');
    }
  }
}
$('#query').oninput=()=>{
  current=1;download.disabled=true;controller?.abort();clearTimeout(timer);timer=setTimeout(load,220);
};
for(const id of ['#days','#service','#source','#size'])$(id).onchange=()=>{current=1;load();};
$('#clear').onclick=()=>{
  for(const id of ['#days','#service','#source','#query'])$(id).value='';
  current=1; load();
};
$('#sort').onclick=()=>{order=order==='desc'?'asc':'desc';current=1;load();};
$('#refresh').onclick=()=>load(true);
$('#close').onclick=()=>dialog.close();
dialog.onclick=e=>{if(e.target===dialog&&e.clientX<dialog.getBoundingClientRect().left)dialog.close();};
window.addEventListener('keydown',e=>{
  if(e.key==='/'&&!dialog.open&&!e.ctrlKey&&!e.metaKey&&e.target.tagName!=='INPUT'){e.preventDefault();$('#query').focus();}
});
download.onclick=async()=>{
  exporting=true;download.disabled=true;
  try{
    const file=await request('export');
    const link=document.createElement('a');
    link.href=URL.createObjectURL(file);
    link.download='algoritha-enquiries-'+new Date().toLocaleDateString('sv-SE',{timeZone:'Asia/Kolkata'})+'.csv';
    link.click();
    setTimeout(()=>URL.revokeObjectURL(link.href),30000);
  }catch{notify('Export failed. Please try again.');}
  finally{exporting=false;download.disabled=!rows.querySelector('.row')||$('#records').hasAttribute('aria-busy');}
};
$('#logout').onclick=()=>{
  const form=document.createElement('form');
  form.action='index.php';form.method='post';
  for(const [name,value] of Object.entries({csrf:token,action:'logout'})){
    const el=document.createElement('input');el.type='hidden';el.name=name;el.value=value;form.append(el);
  }
  document.body.append(form);form.submit();
};
window.addEventListener('pageshow',e=>{if(e.persisted)location.reload();});
load(true);
