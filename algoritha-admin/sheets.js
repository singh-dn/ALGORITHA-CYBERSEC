(() => {
  const el=id=>document.getElementById(id);
  const modal=el('sheetsDialog');
  const format=stamp=>new Date(stamp*1000).toLocaleString('en-IN',{timeZone:'Asia/Kolkata'})+' IST';
  let busy=false;
  async function run(action) {
    if (busy) return;
    busy=true;
    el('sheetError').hidden=true;
    const buttons=modal.querySelectorAll('button:not(#sheetClose)');
    buttons.forEach(b=>b.disabled=true);
    try{
      const body=new URLSearchParams({action:'sheets-'+action,csrf:document.querySelector('meta[name=csrf]').content});
      if(action==='setup')body.set('target',el('sheetTarget').value.trim());
      const response=await fetch('index.php',{method:'POST',body,cache:'no-store'});
      if([401,403].includes(response.status)){location.replace('index.php');return;}
      if(!response.ok)throw new Error([400,409].includes(response.status)?await response.text():'Cannot check sync right now. Try again.');
      const state=await response.json();
      if(state.script)el('sheetCode').value=state.script;
      if(!state.pending&&!state.script)el('sheetCode').value='';
      const paired=Boolean(state.sheet),preparing=Boolean(state.script||state.pending);
      const code=Boolean(el('sheetCode').value);
      el('sheetSetup').hidden=paired||code;
      el('sheetSteps').hidden=!code;
      el('sheetLive').hidden=!paired;
      el('stopSheet').hidden=!paired&&!preparing;
      el('stopSheet').textContent=paired?'Disconnect':'Cancel setup';
      el('sheetState').textContent=paired?'Connected':preparing?'Waiting for Google':'Not connected';
      el('prepareSheet').textContent=preparing?'Regenerate setup script':'Prepare setup script';
      if(paired){
        el('openSheet').href='https://docs.google.com/spreadsheets/d/'+encodeURIComponent(state.sheet)+'/edit';
        el('sheetState').textContent=!state.lastCheck?'Waiting for first check':Date.now()/1000-state.lastCheck>300?'Sync delayed':state.waiting?'Writing enquiries…':'Connected';
        el('sheetInfo').textContent=state.count+' enquiries synced.'+(state.lastCheck?' Last checked '+format(state.lastCheck)+'.':'')+(state.lastWrite?' Last added '+format(state.lastWrite)+'.':'');
      }
    }catch(e){
      el('sheetError').textContent=e.message;
      el('sheetError').hidden=false;
    }finally{buttons.forEach(b=>b.disabled=false);busy=false;}
  }
  el('googleSheets').onclick=()=>{modal.showModal();run('status');};
  el('sheetClose').onclick=()=>modal.close();
  el('prepareSheet').onclick=()=>run('setup');
  el('checkSheet').onclick=()=>run('status');
  el('stopSheet').onclick=()=>{
    if(confirm('Stop syncing new enquiries? Existing rows will stay in Google Sheets.'))run('stop');
  };
  el('copyScript').onclick=async()=>{
    const area=el('sheetCode');
    try{
      await navigator.clipboard.writeText(area.value);
      el('copyScript').textContent='Copied';
      setTimeout(()=>el('copyScript').textContent='Copy setup script',2500);
    }catch{ area.focus();area.select();el('copyScript').textContent='Selected · Copy with Ctrl+C or ⌘C'; }
  };
})();
