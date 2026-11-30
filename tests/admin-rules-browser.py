#!/usr/bin/env python3
"""Real rendered COD rules + native dialog behavior in isolated headless Chrome."""
from pathlib import Path
import subprocess,tempfile,re,json,html
root=Path(__file__).resolve().parents[1]
subprocess.run(['php','tests/admin-rules.php','--preview'],cwd=root,check=True)
out=root/'docs/cod-admin-previews'
styles='\n'.join((root/p).read_text() for p in ['views/css/portfolio-admin.css','views/css/manual-guide.css','views/css/cod-rules.css'])
base='*{box-sizing:border-box}body{margin:0;padding:24px;background:#f3f5f8;font:14px Arial,sans-serif;color:#23384a}.panel{background:#fff;border:1px solid #dbe1e8;border-radius:8px;padding:20px;margin:0 0 16px}.btn{font:inherit;text-decoration:none;padding:8px 12px;border:1px solid #c7d0da;border-radius:5px;background:#fff;color:#294159;cursor:pointer}.btn-primary{background:#246289;color:#fff;border-color:#246289}.btn-danger{background:#b93e4a;color:#fff;border-color:#b93e4a}.form-control{padding:9px;border:1px solid #c8d1da;border-radius:4px;min-height:38px}.sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)}'
js=(root/'views/js/cod-rules.js').read_text()
manual_js=(root/'views/js/manual-guide.js').read_text()
checks=r'''
window.addEventListener('load',async function(){try{
let n=0;const check=(ok,text)=>{n++;if(!ok)throw Error(text);};
if(MODE==='ajax'){document.getElementById('test-content').innerHTML=MARKUP;}
initManual();
const r=document.querySelector('[data-cod-rules]');check(!!r,'Module rules mounted');
check(document.querySelectorAll('[data-documentation-panel]:not([hidden])').length===1,'Only current settings tab is visible');
check(document.documentElement.scrollWidth<=innerWidth+2,'No page-wide horizontal overflow');
if(VIEW==='list'){
check(r.querySelectorAll('tbody tr').length===3,'All saved rules appear');
check(!r.querySelector('.jooim-cod-editor'),'No edit form in list');
const buttons=r.querySelectorAll('[data-cod-delete]'),d=r.querySelector('[data-cod-dialog]');
const initial=location.href;buttons[0].click();check(d.open,'Delete opens real native modal');
check(location.href===initial,'Modal trigger does not navigate');
check(d.querySelector('[name=rule_id]').value==='0','First row selected');
check(document.activeElement===d.querySelector('[data-cod-cancel]'),'Cancel receives focus');
let submitted=0;
d.querySelector('form').addEventListener('submit',e=>{e.preventDefault();submitted++;const values=new FormData(e.target,e.submitter);check(values.get('deleteJooimCod')==='1'&&values.get('confirm_delete')==='1','Only explicit confirmation submits delete');check(values.get('settings_shop_id')==='1'&&values.get('jooim_portfolio_shop')==='1','Delete bound to current shop');check(/^[a-f0-9]{64}$/.test(values.get('rules_revision')),'Delete includes list revision');});
d.querySelector('[data-cod-cancel]').click();await new Promise(resolve=>setTimeout(resolve,50));
check(!d.open&&submitted===0,'Cancel closes without submitting');check(document.activeElement===buttons[0],'Focus returns to triggering row');
buttons[1].click();check(d.querySelector('[name=rule_id]').value==='1','Second row selected independently');
check(d.querySelector('[data-cod-delete-label]').textContent===buttons[1].dataset.codLabel,'Readable selected rule label');
d.querySelector('button[name=deleteJooimCod]').click();check(submitted===1,'One click produces one confirmation submission');
check(!d.querySelector(':invalid'),'Confirmation has no unrelated required editor fields');
if(typeof d.requestClose==='function'){d.requestClose();await new Promise(resolve=>setTimeout(resolve,50));check(!d.open,'Native cancel/Escape close request is allowed');}else{d.close();}
if(MODE==='modal')buttons[0].click();
}else{
check(!r.querySelector('table'),'Editor hides table');
const f=r.querySelector('.jooim-cod-editor');check(!!f,'Standalone editor present');
check(!f.querySelector('[name=deleteJooimCod]'),'No accidental deletion action in editor');
check(f.querySelector('[name=rule_id]').value===(VIEW==='add'?'-1':'0'),'Correct create/edit identity');
check(f.querySelectorAll('[name=saveJooimCod]').length===1,'Single save action');
check(!!r.querySelector('a[href*="configure=jooim_cash_on_delivery"]'),'Return link available');
}
document.body.setAttribute('data-test-result',JSON.stringify({pass:true,checks:n,view:VIEW,mode:MODE}));
}catch(e){document.body.setAttribute('data-test-result',JSON.stringify({pass:false,error:String(e),stack:e.stack}));}});
'''
for view,width,mode in [('list',1440,'early'),('list',390,'ajax'),('add',1440,'early'),('add',390,'ajax'),('edit',1440,'early'),('edit',390,'ajax'),('list',1440,'modal')]:
 markup=(out/(view+'.html')).read_text()
 markup=re.sub(r'<script\b[^>]*>.*?</script>','',markup,flags=re.S)
 markup=re.sub(r'<link\b[^>]*>','',markup)
 markup=markup.replace('src="/modules/jooim_cash_on_delivery/','src="'+root.as_uri()+'/')
 constants='const VIEW='+json.dumps(view)+',MODE='+json.dumps(mode)+',MARKUP='+json.dumps(markup).replace('</','<\\/')+';'
 page='<!doctype html><html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'+base+styles+'</style><script>'+js+'</script></head><body><div id="test-content">'+('' if mode=='ajax' else markup)+'</div><script>'+js+'</script><script>function initManual(){'+manual_js+'}</script><script>'+constants+checks+'</script></body></html>'
 path=out/f'browser-{view}-{width}-{mode}.html';path.write_text(page)
 with tempfile.TemporaryDirectory(prefix='cod-browser-') as profile:
  result=subprocess.run(['/Applications/Google Chrome.app/Contents/MacOS/Google Chrome','--headless','--disable-gpu','--no-sandbox','--no-first-run','--disable-background-networking','--disable-background-timer-throttling','--disable-renderer-backgrounding','--user-data-dir='+profile,'--window-size='+str(width)+',1300','--virtual-time-budget=2000','--screenshot='+str(out/f'{view}-{width}-{mode}.png'),'--dump-dom',path.as_uri()],capture_output=True,text=True,timeout=45)
 match=re.search(r'data-test-result="([^"]+)"',result.stdout)
 assert match,(view,width,mode,'No browser result',result.stderr[-400:])
 report=json.loads(html.unescape(match[1]));print(width,report)
 assert report['pass'],report
print('PASS desktop/mobile real-DOM table/editor/modal, confirmation/cancel/focus, dynamic mounting and duplicate scripts.')
