`three.js` is [three.js](https://threejs.org) 0.188.0 (MIT, see LICENSE),
bundled with only the parts `shop.js` and `main.js` use. To rebuild it after
using a new `THREE.` name, in an empty folder outside the site:

    npm install three@0.188.0 esbuild
    names=$(grep -oh 'THREE\.[A-Za-z0-9]*' path/to/demo/{shop,main}.js | sort -u | cut -d. -f2 | paste -sd,)
    echo "export { $names } from 'three';" > entry.js
    npx esbuild entry.js --bundle --minify --format=esm --outfile=path/to/demo/vendor/three.js
