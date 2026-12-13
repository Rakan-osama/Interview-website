const fs=require('fs'), crypto=require('crypto'), cp=require('child_process')
const dir='backups/P00-20261213/assets/'
const paths=cp.execSync('git ls-files -z -- app platform/api/database platform/web/src platform/web/public platform/api/public public vendor tests enhancement docs').toString().split('\0').filter(Boolean)
const manifest={}
function copy(p){
 const out=dir+p
 fs.mkdirSync(require('path').dirname(out),{recursive:true})
 fs.copyFileSync(p,out,fs.constants.COPYFILE_EXCL)
 const hash=f=>crypto.createHash('sha256').update(fs.readFileSync(f)).digest('hex')
 if(hash(p)!==hash(out))throw Error(p)
 manifest[p]=hash(out)
}
paths.forEach(copy)
function walk(p){for(const entry of fs.readdirSync(p,{withFileTypes:true})){
 const path=p+'/'+entry.name
 if(entry.isDirectory())walk(path)
 else if(entry.isFile())copy(path)
}}
walk('platform/api/public/spa')
fs.writeFileSync(dir+'../assets.json',JSON.stringify(manifest,null,2))
console.log(paths.length,Object.keys(manifest).length)
