const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')

const root = fs.mkdtempSync(path.resolve('backups/P00-20261213/git-lesson-'))
function git(args, expected = 0) {
    const result = spawnSync('git', args, {cwd: root, encoding: 'utf8'})
    assert.ifError(result.error)
    assert.equal(result.status, expected, args.join(' ')+'\n'+result.stdout+result.stderr)
    return result.stdout.trim()
}
function write(file, content) {
    fs.writeFileSync(path.join(root, file), content+'\n')
}
function read(file) {
    return fs.readFileSync(path.join(root, file), 'utf8').trim()
}
function commit(text) {
    git(['add', '--all'])
    git(['commit', '-m', text])
    return git(['rev-parse', 'HEAD'])
}

git(['init', '--initial-branch=main'])
git(['config', 'user.name', 'Curriculum fixture'])
git(['config', 'user.email', 'curriculum@example.test'])
git(['config', 'commit.gpgSign', 'false'])
write('fee.txt', '10')
commit('Initial fee')
write('fee.txt', '20')
const wrongFee = commit('Change fee')
write('notice.txt', 'Keep this notice')
const notice = commit('Add notice')
git(['revert', '--no-edit', wrongFee])
assert.equal(read('fee.txt'), '10')
assert.equal(read('notice.txt'), 'Keep this notice')
git(['merge-base', '--is-ancestor', wrongFee, 'HEAD'])
git(['merge-base', '--is-ancestor', notice, 'HEAD'])
console.log('PASS revert retains published ancestry and later valid changes')

write('price.php', '<?php function fee(int $quantity): int { return $quantity * (int) round(2.4); }')
commit('Add pricing function')
git(['switch', '-c', 'published-validation'])
write('price.php', '<?php function fee(int $quantity): int { if ($quantity < 1) throw new InvalidArgumentException(); return $quantity * (int) round(2.4); }')
const validation = commit('Validate quantity')
git(['switch', 'main'])
write('price.php', '<?php function fee(int $quantity): int { return (int) round($quantity * 2.4); }')
const rounding = commit('Round the total once')
git(['merge', 'published-validation'], 1)
assert.equal(git(['diff', '--name-only', '--diff-filter=U']), 'price.php')
write('price.php', '<?php function fee(int $quantity): int { if ($quantity < 1) throw new InvalidArgumentException(); return (int) round($quantity * 2.4); }')
commit('Resolve pricing merge preserving both behaviors')
git(['merge-base', '--is-ancestor', validation, 'HEAD'])
git(['merge-base', '--is-ancestor', rounding, 'HEAD'])
const php = spawnSync('php', ['-n'], {
    cwd: root,
    input: "<?php require 'price.php'; try { fee(0); echo 'accepted'; } catch (InvalidArgumentException) { echo 'rejected'; } echo '/', fee(3);",
    encoding: 'utf8',
})
assert.ifError(php.error)
assert.equal(php.status, 0, php.stderr)
assert.equal(php.stdout, 'rejected/7')
assert.equal(git(['status', '--porcelain']), '')
console.log('PASS merge preserves validation, rounding and both parent histories')
