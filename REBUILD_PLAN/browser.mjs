// Audit-only tooling. Run with Node 22 and XAMPP from repository root.
import {spawn,execFileSync} from 'node:child_process'
import fs from 'node:fs'
import {resolve} from 'node:path'
import {randomUUID} from 'node:crypto'
import {setTimeout as sleep} from 'node:timers/promises'

const dir=resolve('backups/P00-20261213','navigation-'+randomUUID())
fs.mkdirSync(dir)
console.log(dir)
const origin='http://127.0.0.1:8181'
const email=randomUUID()+'@example.invalid', password=randomUUID()
function php(code){
 return execFileSync('C:/xampp/php/php.exe',[],{cwd:'backend-lab',windowsHide:true,
  input:`<?php require 'vendor/autoload.php'; $app=require 'bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
  if(DB::connection()->getDatabaseName()!=='backend_lab')exit(1);
  `+code,encoding:'utf8'}).trim()
}
let socket, seq=0
const pending=new Map()
function send(method,params={}){
 return new Promise((ok,fail)=>{
  const id=++seq
  const timer=setTimeout(()=>fail(Error(method)),15000)
  pending.set(id,msg=>{clearTimeout(timer);msg.error?fail(Error(msg.error.message)):ok(msg.result)})
  socket.send(JSON.stringify({method,id,params}))
 })
}
async function evaluate(expression){
 const result=await send('Runtime.evaluate',{expression,returnByValue:true})
 if(result.exceptionDetails)throw Error(result.exceptionDetails.text)
 return result.result.value
}
async function until(fn){
 for(let i=0;i<100;i++){if(await fn())return; await sleep(150)}
 throw Error('Timeout '+fn)
}
async function key(key){
 for(const type of ['keyDown','keyUp'])await send('Input.dispatchKeyEvent',{type,key,code:key,text:key==='Enter'&&type==='keyDown'?'\r':'',windowsVirtualKeyCode:{Tab:9,Escape:27,Enter:13}[key]})
}
const id=php(`echo DB::table('users')->insertGetId(['email'=>'${email}','name'=>'Layout Review','password'=>Hash::make('${password}')]);`)
if(!/^\d+$/.test(id))throw Error('Synthetic ID')
try {
 spawn('C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
 ['--headless=new','--disable-gpu','--no-first-run','--disable-background-networking','--disable-extensions','--remote-debugging-port=0','--user-data-dir='+dir+'/edge','about:blank'],{windowsHide:true,stdio:'ignore'}).unref()
 await until(()=>fs.existsSync(dir+'/edge/DevToolsActivePort'))
 const port=Number(fs.readFileSync(dir+'/edge/DevToolsActivePort','utf8').split('\n')[0])
 const tabs=await (await fetch('http://127.0.0.1:'+port+'/json/list')).json()
 socket=new WebSocket(tabs.find(t=>t.type==='page').webSocketDebuggerUrl)
 await new Promise(ok=>socket.onopen=ok)
 socket.onmessage=e=>{const m=JSON.parse(e.data);pending.get(m.id)?.(m);pending.delete(m.id)}
 await send('Page.enable')
 await send('Page.navigate',{url:origin+'/login'})
 await until(()=>evaluate("document.readyState==='complete' && !!document.querySelector('#email')"))
 await evaluate(`document.querySelector('#email').value='${email}';document.querySelector('#password').value='${password}';document.querySelector('form').requestSubmit()`)
 await until(()=>evaluate("!!document.querySelector('#workspace')"))
 for(const width of [1440,1024,768,390]){
  await send('Emulation.setDeviceMetricsOverride',{width,height:900,deviceScaleFactor:1,mobile:false})
  for(const path of ['/','/tracks','/notes','/tasks','/books']){
   await send('Page.navigate',{url:origin+path})
   await until(()=>evaluate(`location.pathname==='${path}' && document.readyState==='complete' && !!document.querySelector('#workspace')`))
   await sleep(180)
   const state=await evaluate(`[document.documentElement.scrollWidth,document.querySelectorAll('nav[aria-label=Primary] a').length,document.querySelectorAll('nav[aria-label=Primary] a[aria-current]').length,getComputedStyle(document.querySelector('h1')).fontSize]`)
   console.log(width,path,state)
   if(state[0]>await evaluate('document.documentElement.clientWidth') || state.slice(1).join(',')!=='5,1,24px')throw Error('Layout mismatch')
   const shot=await send('Page.captureScreenshot')
   fs.writeFileSync(dir+'/'+width+'-'+(path.slice(1)||'dashboard')+'.png',Buffer.from(shot.data,'base64'))
   if(path==='/'){
    await key('Tab')
    if(!await evaluate("document.activeElement.matches('.skip:focus-visible')"))throw Error('Skip link')
    await key('Tab')
    if(width<992){
     console.log(await evaluate("[document.activeElement.outerHTML.slice(0,180),typeof bootstrap]"))
     await key('Enter')
     await until(()=>evaluate("document.querySelector('#navigation').classList.contains('show')"))
     await sleep(400)
     await key('Escape')
     await sleep(450)
     if(!await evaluate("document.activeElement.matches('[aria-controls=navigation]')"))throw Error('Focus return')
    }else if(!await evaluate("document.activeElement.matches('nav a:focus-visible')"))throw Error('Navigation focus')
   }
  }
 }
 await send('Page.navigate',{url:origin+'/tracks'})
 await until(()=>evaluate("!!document.querySelector('.track-card a')"))
 await evaluate("document.querySelector('.track-card a').click()")
 await until(()=>evaluate("!!document.querySelector('ol.list-group a')"))
 await evaluate("document.querySelector('ol.list-group a').click()")
 await until(()=>evaluate("!!document.querySelector('.reader')"))
 for(const value of [1,0]){
  await until(()=>evaluate("document.readyState==='complete' && document.querySelector('[name=completed]')?.value==='"+value+"'"))
  await evaluate("document.querySelector('[name=completed]').form.requestSubmit()")
  await until(()=>evaluate("document.querySelector('[name=completed]')?.value==='"+(1-value)+"'"))
  await send('Page.reload',{ignoreCache:true})
  await sleep(650)
  await until(()=>evaluate("document.readyState==='complete' && document.querySelector('[name=completed]')?.value==='"+(1-value)+"'"))
 }
 if(await evaluate('document.documentElement.scrollWidth>document.documentElement.clientWidth'))throw Error('Lesson overflow')
 console.log('Lesson complete and undo after reload passed')
} finally {
 php(`DB::transaction(function(){DB::table('lesson_progress')->where('user_id',${id})->delete(); DB::table('sessions')->where('user_id',${id})->delete(); DB::table('users')->where('id',${id})->where('email','${email}')->whereNull('source_key')->delete();});`)
 if(socket?.readyState===1){socket.send(JSON.stringify({id:++seq,method:'Browser.close'}));socket.close()}
}
