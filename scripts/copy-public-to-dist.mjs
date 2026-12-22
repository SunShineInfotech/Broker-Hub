import { cpSync, existsSync, mkdirSync, readFileSync, readdirSync, rmSync, statSync, writeFileSync } from "node:fs";
import { resolve } from "node:path";

const projectRoot = process.cwd();
const publicOutput = resolve(projectRoot, ".output", "public");
const distOutput = resolve(projectRoot, "dist");

if (!existsSync(publicOutput)) {
  throw new Error(`Build output is missing: ${publicOutput}. Run vite build first.`);
}

rmSync(distOutput, { recursive: true, force: true });
mkdirSync(distOutput, { recursive: true });
cpSync(publicOutput, distOutput, { recursive: true });

// Keep static assets and lazy-loaded route chunks under the deployment folder.
// Vite prerenders the SPA shell at `/`; Apache serves this copy from a subpath.
const productionEnvPath = resolve(projectRoot, ".env.production");
const productionEnv = existsSync(productionEnvPath)
  ? readFileSync(productionEnvPath, "utf8")
  : "";
const configuredBasePath = productionEnv.match(/^VITE_BASE_PATH=(.*)$/m)?.[1]?.trim();
const basePath = (configuredBasePath || "/").replace(/\/+$/, "");

function prefixAssetPaths(directory) {
  for (const name of readdirSync(directory)) {
    const filePath = resolve(directory, name);
    if (statSync(filePath).isDirectory()) {
      prefixAssetPaths(filePath);
      continue;
    }

    if (!/\.(?:html|js|css|json)$/i.test(name)) continue;
    const source = readFileSync(filePath, "utf8");
    const prefixedAssetPath = `${basePath}/assets/`;
    const protectedPath = "__BROKER_HUB_ASSET_PREFIX__";
    const updated = basePath
      ? source
          .split(prefixedAssetPath).join(protectedPath)
          .replaceAll("/assets/", prefixedAssetPath)
          .split(protectedPath).join(prefixedAssetPath)
      : source;
    if (updated !== source) writeFileSync(filePath, updated);
  }
}

if (basePath) prefixAssetPaths(distOutput);
console.log(`Copied static app files to ${distOutput}`);
