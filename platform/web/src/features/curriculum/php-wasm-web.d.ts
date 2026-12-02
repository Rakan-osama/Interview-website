declare module "@php-wasm/web-8-3" {
  export function getPHPLoaderModule(): Promise<Parameters<typeof import("@php-wasm/universal").loadPHPRuntime>[0]>;
}
