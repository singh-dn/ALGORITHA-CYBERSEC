// Private Algoritha sync. Run installAlgoritha once in a new standalone Apps Script project.
// Keep the project private. No web app deployment is required.
const ALG_TICKET = '__PAIR__';
const ALG_TARGET = '__TARGET__';
const ALG_COLUMNS = ['Enquiry ID','Received (IST)','Name','Email','Organisation','Service','Security domain','Source page','Message'];

function installAlgoritha() {
  const lock = LockService.getScriptLock();
  lock.waitLock(15000);
  try {
    const store = PropertiesService.getUserProperties();
    let config = store.getProperties();
    if (config.ticket !== ALG_TICKET) {
      const book = ALG_TARGET ? SpreadsheetApp.openById(ALG_TARGET) : SpreadsheetApp.create('Algoritha Enquiries');
      const tab = ALG_TARGET ? book.insertSheet() : book.getSheets()[0];
      const title = book.getSheetByName('Algoritha Enquiries') ? 'Algoritha Enquiries ' + tab.getSheetId() : 'Algoritha Enquiries';
      tab.setName(title);
      tab.getRange(1,1,1,ALG_COLUMNS.length).setValues([ALG_COLUMNS])
        .setBackground('#133978').setFontColor('#ffffff').setFontWeight('bold');
      tab.setFrozenRows(1);
      tab.setRowHeight(1,34);
      [115,175,180,235,210,300,180,270,420].forEach((width,i)=>tab.setColumnWidth(i+1,width));
      SpreadsheetApp.flush();
      config = {
        sheet:book.getId(), tab:String(tab.getSheetId()), ticket:ALG_TICKET,
        key:(Utilities.getUuid()+Utilities.getUuid()).replace(/-/g,'').toLowerCase()
      };
      store.setProperties(config);
    }
    algRequest_(config,'pair',{ticket:ALG_TICKET});
    if (!ScriptApp.getProjectTriggers().some(t=>t.getHandlerFunction()==='syncAlgoritha')) {
      ScriptApp.newTrigger('syncAlgoritha').timeBased().everyMinutes(1).create();
    }
    console.log('Spreadsheet ready at https://docs.google.com/spreadsheets/d/'+config.sheet+'/edit#gid='+config.tab);
  } finally {
    lock.releaseLock();
  }
  syncAlgoritha();
}

function syncAlgoritha() {
  const lock=LockService.getScriptLock();
  if (!lock.tryLock(1000)) return;
  try {
    const config=PropertiesService.getUserProperties().getProperties();
    if (!config.key) throw new Error('Run installAlgoritha first.');
    const rows=algRequest_(config,'pull',{}).rows;
    if (!rows.length) return;
    const tab=SpreadsheetApp.openById(config.sheet).getSheets().find(s=>String(s.getSheetId())===config.tab);
    if (!tab || tab.getRange(1,1,1,ALG_COLUMNS.length).getDisplayValues()[0].join('|')!==ALG_COLUMNS.join('|')) {
      throw new Error('Restore the original enquiry tab and headers before resuming.');
    }
    // A previous write can succeed even when its acknowledgement times out.
    const last=tab.getLastRow();
    const seen=new Set(last>1 ? tab.getRange(2,1,last-1,1).getDisplayValues().flat() : []);
    const extra=rows.filter(row=>!seen.has(String(row[0]))).map(row=>row.map(algLiteral_));
    if (extra.length) {
      const missing=last+extra.length-tab.getMaxRows();
      if (missing>0) tab.insertRowsAfter(tab.getMaxRows(),Math.max(missing,500));
      tab.getRange(last+1,1,extra.length,ALG_COLUMNS.length)
        .setNumberFormat('@').setValues(extra).setVerticalAlignment('top').setWrap(true);
      SpreadsheetApp.flush();
    }
    algRequest_(config,'ack',{through:String(rows[rows.length-1][0])});
  } finally {
    lock.releaseLock();
  }
}

function algLiteral_(value) {
  const text=String(value==null?'':value);
  return /^[\s\u0000-\u001f]*[=+@'＝＋＠－-]/.test(text) ? "'"+text : text;
}

function algRequest_(config,action,params) {
  const response=UrlFetchApp.fetch('https://algoritha.in/algoritha-admin/sheets-sync',{
    method:'post', followRedirects:false, muteHttpExceptions:true,
    payload:Object.assign({action:action,key:config.key,sheet:config.sheet},params)
  });
  const status=response.getResponseCode();
  if (status===403 && action!=='pair') {
    ScriptApp.getProjectTriggers().filter(t=>t.getHandlerFunction()==='syncAlgoritha')
      .forEach(t=>ScriptApp.deleteTrigger(t));
    throw new Error('Sync disconnected. Reconnect from the Algoritha dashboard.');
  }
  if (status!==200) throw new Error('Algoritha sync returned '+status+'. Check the connection in the dashboard.');
  return JSON.parse(response.getContentText());
}
