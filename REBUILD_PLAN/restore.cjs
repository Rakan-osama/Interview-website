const fs=require('fs'),{spawnSync}=require('child_process')
const dir='backups/P00-20261213/'
function run(cmd,args,input=0,output=1){
 const r=spawnSync('C:/xampp/mysql/bin/'+cmd+'.exe',['-h127.0.0.1','-P3306','-uroot',...args],{stdio:[input,output,2],windowsHide:true})
 if(r.status!==0)throw r.error||Error(cmd+' '+r.status)
}
for(const source of ['interview_platform','interview_website']){
 const target='p00_20261213_'+source
 const file=dir+source+'.sql'
 const out=fs.openSync(file,'wx')
 run('mysqldump',['--single-transaction','--quick','--hex-blob','--routines','--events','--triggers','--default-character-set=utf8mb4',source],0,out)
 fs.closeSync(out)
 run('mysql',['-e','CREATE DATABASE '+target+' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'])
 const input=fs.openSync(file,'r')
 run('mysql',['--default-character-set=utf8mb4',target],input)
 fs.closeSync(input)
 console.log(target,fs.statSync(file).size)
}
