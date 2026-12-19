// Bundle with the pinned single-version loader. This runs only in the opaque frame's worker.
import { PHP, loadPHPRuntime } from '@php-wasm/universal';
import * as loader from './node_modules/@php-wasm/web-8-5/asyncify/php_8_5.js';

self.onmessage = async ({data: {source, binary}}) => {
    try {
        const runtime = await loadPHPRuntime(loader, { wasmBinary: binary });
        const php = new PHP(runtime);
        php.writeFile('/internal/shared/php.ini', [
            'memory_limit=32M',
            'display_errors=1',
            'html_errors=0',
            'log_errors=0',
            'allow_url_fopen=0',
            'allow_url_include=0',
            'disable_functions=ini_set,ini_alter,dl,exec,system,shell_exec,passthru,popen,proc_open,putenv,fsockopen,pfsockopen,stream_socket_client,stream_socket_server,curl_exec,curl_multi_exec,post_message_to_js',
        ].join('\n'));
        const result = await php.run({code:source});
        if (result.bytes.length > 131072 || result.errors.length > 131072) {
            throw Error('Output exceeded 128 KiB.');
        }
        self.postMessage({output:result.text, error:result.errors, failed:!!result.exitCode});
    } catch (error) {
        self.postMessage({failed:true,error:String(error.message || error).slice(0,2048)});
    }
};
