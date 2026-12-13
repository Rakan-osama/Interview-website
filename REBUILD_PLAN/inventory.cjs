const fs=require('fs'), cp=require('child_process')
const rules = [
 ['REWRITE','packages','api-client contracts to web routes'], ['KEEP','.git .gitignore REBUILD_PLAN','History, exclusions and execution protocol (00_START_HERE)'],
 ['EXTRACT','app tests enhancement docs','Review curriculum, mappings and fixtures against database/seeders'],
 ['EXTRACT','platform','api/database and web/src content, storage and behavior per START-HERE. Rewrite MVC and UI separately'],
 ['EXTRACT','xampp-api','schema.sql and progress.php profile contract for historical JSON'],
 ['EXTRACT','public vendor','favicon.svg and licensed shadcn CSS for asset and attribution review'],
 ['ARCHIVE','backups work apps','Repair snapshots, test profiles, SQLite or storage evidence. Private only'],
 ['ARCHIVE','.github scripts README.md START-HERE.md','Legacy build, setup and CI procedures tied to package.json and SPA'],
 ['ARCHIVE','.openai worker lib cloudflare-env.d.ts','hosting.json, connector bindings and vinext fetch handler'],
 ['ARCHIVE','examples db drizzle drizzle.config.ts','D1 example and unused schema per db/index.ts'],
 ['ARCHIVE','components components.json hooks','Next UI primitives and mobile hook referenced by React tree'],
 ['ARCHIVE','.env.example .env.docker.example docker compose.yaml Dockerfile .dockerignore','Legacy environment and container configuration per compose.yaml'],
 ['ARCHIVE','.npmrc package.json pnpm-lock.yaml pnpm-workspace.yaml next.config.ts postcss.config.mjs vite.config.ts eslint.config.mjs tsconfig.json','pnpm build inputs per root package scripts'],
 ['REMOVE','.sites-runtime node_modules next-env.d.ts tsconfig.tsbuildinfo','Generated store, installed JS or compiler state per .gitignore. Exclude from replacement only']
]
const tracked=cp.execSync('git ls-files -z').toString().split('\0').filter(Boolean)
let rows=['Root | Decision | Files | Links | Tracked | Responsibility and reference','---|---|---:|---:|---:|---'],stores=[]
for(const root of fs.readdirSync('.')){
 if(root==='backend-lab')continue
 const [action,,reason]=rules.find(r=>r[1].split(' ').includes(root))||[]
 if(!action)throw Error(root)
 let files=0,links=0
 function walk(p,stat=fs.lstatSync(p)){
 if(p.startsWith('backups/P00-'))return

 if(stat.isSymbolicLink())links++
 else if(stat.isDirectory())for(const child of fs.readdirSync(p,{withFileTypes:true}))walk(p+'/'+child.name,child)
 else {files++;if(/\.(sqlite3?|db|sql)$/i.test(p)&&!p.includes('node_modules'))stores.push(p)}
 }
 walk(root)
 rows.push([root,action,files,links,tracked.filter(t=>t===root||t.startsWith(root+'/')).length,reason].join(' | '))
}
console.log(rows.length-2,tracked.length,stores.length,stores.filter(p=>!p.includes('curriculum-browser')).slice(0,25))
fs.writeFileSync('REBUILD_PLAN/inventory.md','# Legacy snapshot before export\n\nFilesystem counts include ignored files. Links counted without traversal. Git and plan counts change with checkpoints. No deletion authorized by this table.\n\n'+rows.join('\n')+'\n')
